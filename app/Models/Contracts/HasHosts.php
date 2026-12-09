<?php

namespace App\Models\Contracts;

/**
 * A model with a 'host' field in config/forms.php: the machines it runs on.
 * ObjectForm reads and writes them as form keys ("server:5"), see ADDomainHost.
 */
interface HasHosts
{
    /**
     * Form keys of the machines in one role.
     *
     * @return array<int, string>
     */
    public function hostKeys(string $role): array;

    /**
     * Replace the machines of one role; only machines of the same customer.
     *
     * @param  array<int, string>  $keys
     */
    public function syncHosts(string $role, array $keys): void;
}
