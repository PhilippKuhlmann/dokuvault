<?php

namespace App\Support;

/**
 * A ready-to-run agent script: the file from resources/agents/ with target
 * URL and token filled in.
 *
 * Shared by the download after creating a token (AgentTokenController) and
 * the Windows service, which fetches the current script before every run
 * (Agent\InstallationController::script). One place, so both always hand out the same.
 */
class AgentScript
{
    /**
     * @param  array{skript: string}  $variante  One entry of config('custom.agenten.*.varianten')
     */
    public static function rendern(array $variante, string $endpunkt, string $token): string
    {
        $inhalt = file_get_contents(resource_path('agents/'.$variante['skript']));

        // The target URL comes from the agent, not the variant: the PowerShell
        // and the bash version report to the same endpoint.
        return str_replace(
            ['__API_URL__', '__AGENT_TOKEN__'],
            [url('/api/agent/'.$endpunkt), $token],
            $inhalt
        );
    }

    /**
     * Agents an installed agent may run unattended: no credentials of a
     * foreign system needed at call time (UniFi, vCenter, Graph want
     * parameters an agent has no way to supply), and a variant for its shell
     * - PowerShell for the Windows service, bash for the Proxmox agent.
     *
     * @param  'powershell'|'bash'  $shell
     * @return array<string, array> key => variant
     */
    public static function forService(string $shell = 'powershell'): array
    {
        $endung = $shell === 'bash' ? '.sh' : '.ps1';

        return collect(config('custom.agenten', []))
            ->reject(fn ($agent) => $agent['zugangsdaten'] ?? false)
            ->map(fn ($agent) => collect($agent['varianten'])->first(fn ($v) => str_ends_with($v['skript'], $endung)))
            ->filter()
            ->all();
    }

    /**
     * An installer from resources/agents/install/ with the DokuVault address,
     * the token and the kind of agent (proxmox, linux) filled in. Handed out right after
     * creating a token (AgentTokenController::linuxInstaller) and fetched by the
     * installed agent itself (API\Agent\InstallationController).
     */
    public static function rendernInstaller(string $datei, string $token, string $art = 'proxmox'): string
    {
        return str_replace(
            ['__BASE_URL__', '__AGENT_TOKEN__', '__AGENT_VERSION__', '__AGENT_KIND__'],
            [rtrim(url('/'), '/'), $token, self::installerVersion($datei), $art],
            file_get_contents(resource_path('agents/install/'.$datei))
        );
    }

    /**
     * Version of an installer: derived from its content, so any change to the
     * template is an update for installed agents - nobody has to remember to
     * bump a number.
     */
    public static function installerVersion(string $datei): string
    {
        return substr(sha1_file(resource_path('agents/install/'.$datei)), 0, 12);
    }

    /** Version of the Windows agent exe, written by scripts/build-windows-agent.sh. */
    public static function exeVersion(): ?string
    {
        $datei = public_path('downloads/dokuvault-agent.version');

        return is_file($datei) ? trim(file_get_contents($datei)) : null;
    }
}
