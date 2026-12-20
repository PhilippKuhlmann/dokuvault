<div align="center">

[Deutsch](README.de.md) · **English**

# 📘 DokuVault

### Open-source IT documentation for managed service providers

Central, multi-tenant documentation of a customer's **entire IT** — from sites through servers,
network and Active Directory to licences and credentials. With a guided initial survey,
PDF export, global search across every customer, and devices that
**document themselves** through an agent.

[![Tests](https://github.com/PhilippKuhlmann/dokuvault/actions/workflows/tests.yml/badge.svg)](https://github.com/PhilippKuhlmann/dokuvault/actions/workflows/tests.yml)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4-FB70A9)
![Tests](https://img.shields.io/badge/Tests-1900%2B%20passing-3fb950)
![License](https://img.shields.io/badge/License-AGPL--3.0-blue)

**[▶ Try the live demo](https://doku.dokuvault.de)**

Sign in as `admin`, `techniker`, `kunde-rw` or `kunde-r` — the password is `password` for all four
<br><sub>Each role sees something different. Change anything you like; the demo resets every hour.</sub>

<br>

<img src="docs/screenshots/en/dashboard.png" alt="Customer dashboard" width="900">

</div>

---

## ✨ Why DokuVault?

MSPs lose time to scattered spreadsheets, stale wikis and “where did we write that down?”.
**DokuVault** keeps it all in one place — structured, searchable, encrypted and current.

|  |  |
| --- | --- |
| 🏢 **Multi-tenant** | Every customer with their own sites, devices and credentials, cleanly separated |
| 🧭 **Initial survey wizard** | 16 steps through a new customer — ask, save the answer, next |
| 🔌 **Patch panels** | Outlet number, room and target switch per port — “where does outlet A.12 go?” |
| 🔎 **Global search** | Find a server, IP, serial number or MAC across **all** customers in seconds |
| 🤖 **Auto-documentation** | **Installed agents** for Windows, Proxmox and Linux report on their own — roles, interval and “report now” are set in DokuVault. The Windows agent’s **network scan** finds printers, UPS units, switches, access points, NAS and cameras. Plus scripts for Hyper-V, VMware, UniFi and Microsoft 365 |
| 💾 **Backup monitoring** | Veeam, Windows Server Backup and Proxmox jobs report every run — the last runs at a glance, failures on the dashboard |
| 📊 **Statistics** | API load, data growth, agent health, usage and system resources — to see when the server needs more power |
| 🌐 **IPAM** | Used, free and reserved IP addresses per VLAN at a glance, DHCP and gateway detection |
| 🔐 **Encrypted** | Every password stored encrypted, role-based access, audit log |
| 📄 **PDF export** | Complete customer documentation as a PDF at the push of a button |
| 🌙 **Light & dark** | Modern, responsive UI — on the phone too |
| 🌍 **German & English** | Switchable per user, or following the browser |
| ⏰ **Expiry warnings** | Licences, certificates and domains never expire unnoticed |
| ♻️ **Recycle bin** | Deleted by accident? Restore instead of re-entering |

---

## 📸 Screenshots

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/dashboard.png" alt="Dashboard"><br><sub><b>Customer dashboard</b> – inventory, expiring licences & certificates at a glance</sub></td>
    <td width="50%"><img src="docs/screenshots/en/search.png" alt="Global search"><br><sub><b>Global search</b> – across every device type and customer</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/computers.png" alt="Device list"><br><sub><b>Devices</b> – tidy cards, copy IP or serial number with one click</sub></td>
    <td width="50%"><img src="docs/screenshots/en/ipam.png" alt="IPAM"><br><sub><b>IPAM</b> – used, free and reserved addresses per VLAN, each range in its own colour</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/autodoc.png" alt="Auto-documentation"><br><sub><b>Auto-documentation</b> – one token per agent: create, install, done</sub></td>
    <td width="50%"><img src="docs/screenshots/en/certificates.png" alt="Certificates"><br><sub><b>SSL/TLS certificates</b> – with an expiry warning on the dashboard</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/wizard.png" alt="Initial survey wizard"><br><sub><b>Initial survey wizard</b> – one question per step, existing entries stay visible</sub></td>
    <td width="50%"><img src="docs/screenshots/en/rack.png" alt="Rack editor"><br><sub><b>Racks</b> – mount the front and the rear, with the drawn view beside it</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/patchpanel.png" alt="Edit patch panel ports"><br><sub><b>Patch panel ports</b> – outlet number, room and target switch per port</sub></td>
    <td width="50%"><img src="docs/screenshots/en/patchpanel-liste.png" alt="Patch panel list"><br><sub><b>Outlet overview</b> – which outlet sits on which switch port</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/rackcatalog.png" alt="Rack catalogue in the admin area"><br><sub><b>Rack catalogue</b> – maintain blanking plates, shelves & co. in the admin area</sub></td>
    <td width="50%"><img src="docs/screenshots/en/login.png" alt="Sign-in"><br><sub><b>Sign-in</b> – light/dark and language switchable, even before signing in</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/rackliste.png" alt="Rack list"><br><sub><b>Rack overview</b> – key facts in one row, occupancy and drawing per side</sub></td>
    <td width="50%"><img src="docs/screenshots/en/server.png" alt="Server list"><br><sub><b>Servers</b> – credentials, BMC, remote access and hardware per device, passwords masked</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/vms.png" alt="VM list"><br><sub><b>VMs</b> – with the host or cluster they run on</sub></td>
    <td width="50%"><img src="docs/screenshots/en/loginwebsites.png" alt="Website logins"><br><sub><b>Website logins</b> – password masked, revealed or copied on click</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/eol.png" alt="End of support (EOL)"><br><sub><b>End of support (EOL)</b> – which systems run without security updates, grouped per customer</sub></td>
    <td width="50%"><img src="docs/screenshots/en/protokoll.png" alt="Activity log"><br><sub><b>Activity log</b> – who created, changed, deleted or restored what and when; searchable and filterable</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/admin-dashboard.png" alt="Admin area"><br><sub><b>Admin area</b> – the state of DokuVault's own backup, inventory across all customers, expiring contracts</sub></td>
    <td width="50%"><img src="docs/screenshots/en/agenten-installiert.png" alt="Installed agents"><br><sub><b>Installed agents</b> – roles per machine, interval, “report now” and the result of every run</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/backups.png" alt="Backup monitoring"><br><sub><b>Backup monitoring</b> – the last runs of every reported job across all customers</sub></td>
    <td width="50%"><img src="docs/screenshots/en/statistik-auslastung.png" alt="API load"><br><sub><b>API load</b> – requests from agents and API tokens per hour, daily profile, response times</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/statistik-agenten.png" alt="Agent statistics"><br><sub><b>Agents</b> – who reports, who is silent, whose run failed, who still runs an old version</sub></td>
    <td width="50%"><img src="docs/screenshots/en/statistik-wachstum.png" alt="Data growth"><br><sub><b>Data growth</b> – how the documentation grows, in total and per customer</sub></td>
  </tr>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/backup-einstellungen.png" alt="Backup settings"><br><sub><b>DokuVault's own backup</b> – schedule, SFTP/FTP target, retention, archive password, download</sub></td>
    <td width="50%"><img src="docs/screenshots/en/adgruppen.png" alt="AD groups"><br><sub><b>AD groups</b> – with their members, filled in by the agent on the domain controller</sub></td>
  </tr>
</table>

---

## 🧭 Initial survey wizard — guided, not guessed

Taking on a new customer used to mean: find the area in the sidebar, click “New”, fill in the form,
save, go back, next area — sixteen times over. You had to know **what** to document and **in which
order**.

The wizard turns that around. It asks one question at a time (“Which VLANs are there?”) and creates
each answer straight away:

| Phase | Steps |
| --- | --- |
| **Basics** | Sites → contacts |
| **Network** | Internet connections → routers → VLANs → Wi-Fi networks → switches → access points |
| **Servers & storage** | Servers → VMs → NAS |
| **Clients** | Computers → printers |
| **Services** | AD domains → phone systems → backups |

- **The order lives in the app**, not in your head: Wi-Fi comes after the VLANs, and its dropdown
  already contains the networks you just created.
- **Saved immediately** — every entry lands in the documentation right away, not at the end.
- **Existing entries stay visible** above the form, and steps can be skipped.
- **Resumable at any time** — progress is stored in the database, and the dashboard offers an open
  run to continue.
- **The same rules as the ordinary forms**: validation comes from the same FormRequests, and steps
  you have no create permission for are never shown.

Start under **Other → Initial survey wizard**, or from the card on the customer dashboard.

---

## 🤖 Auto-documentation — the environment documents itself

No more typing things over. Create an **agent token bound to a customer and site** in the
interface, install an agent or run a script — the inventory lands in the documentation by itself.
**Every agent has its own token** and can be locked on its own; repeated runs update instead of duplicating.

It all lives in the menu under **Auto-docs**: **Agents** (the installed agents, one expandable row
per machine), **Newly found** (what the network scan suggests) and **Tokens & installation**
(create tokens, download agents and scripts).

<img src="docs/screenshots/en/agenten.png" alt="The agents on offer" width="900">

### Installed agents — set up once, controlled from DokuVault

The recommended way: an agent that stays on the machine and reports by itself.

| Agent | Install | Reports |
| --- | --- | --- |
| **Windows** | download the `.exe` (address and token are already inside) and double-click — a Windows service | server, Active Directory (users, groups, memberships), Hyper-V, workstation, Veeam and Windows Server Backup jobs; optionally a network scan for printers, UPS units, switches, access points, NAS and cameras |
| **Proxmox** | `bash dokuvault-agent-proxmox.sh` as root — a systemd timer | host, VMs, containers, vzdump backup jobs; Proxmox **tags become services** if the catalogue knows them |
| **Linux** | `bash dokuvault-agent-linux.sh` as root on Debian/Ubuntu — a systemd timer | hardware, operating system, IP address and running services |

<img src="docs/screenshots/en/agenten-installiert.png" alt="Installed agents" width="900">

- **Roles per machine** — each agent detects what its machine can do; you tick what it should
  report. With two domain controllers both are documented as servers, but only one does the AD.
- **Windows in a VM stays a VM** — the Proxmox agent reports each VM's BIOS UUID, the Windows
  agent reads the same inside; its facts (operating system, address, services, host name) land on
  the VM instead of on a second entry as a server.
- **Interval and “report now”** per machine, a default for all of them under *Settings → Agents*.
  A random delay keeps a fleet from reporting in lockstep after a shared reboot.
- **Results of every run** per role — green as soon as the role delivers data, red only when it
  delivers none. A failed Veeam job is a result, not an agent fault: it shows up with the backups.
  A silent agent shows up on the dashboard and under *Statistics → Agents*.
- **Self-update** — installed agents fetch a new version by themselves.
- **Backups** — Veeam, Windows Server Backup and Proxmox report every run; the last runs per job
  appear on the customer's backup card and across all customers under *Backups*.
- The Windows `.exe` can be **code-signed** (`scripts/build-windows-agent.sh` with a certificate in
  `scripts/signing.env`); the token appended on download keeps the signature valid.

### Scripts on the device itself

These agents need nothing but their token — they read the machine they run on.

```bash
# On the Proxmox host, as root:
bash proxmox-doku.sh
```

The **Proxmox** agent records host hardware, serial number, IP, CPU, memory and storage pools as
well as **all VMs and LXC containers** (IP via the QEMU guest agent or the container config) and
creates them as a server with its guests.

```powershell
# On the Hyper-V host, or on a Windows server (as Administrator):
.\hyperv-doku.ps1
.\windows-server-doku.ps1
```

**Hyper-V** reports the host and every virtual machine. The **Windows Server** agent files the
machine as a **server** rather than a client — anyone who used to run the client agent on a server
found it under “Clients” afterwards, where nobody looks for it. It also reads the installed roles
(AD, DNS, DHCP, file server …) into the services field, **as long as that field is still empty**:
someone who has curated those services by hand knows more than `Get-WindowsFeature`.

```powershell
# On a domain controller, or a machine with the RSAT AD module:
.\windows-ad-doku.ps1

# On a workstation:
.\windows-client-doku.ps1
```

The **Windows AD** agent reads all users plus **only self-created groups** — default and built-in
groups and system accounts (Guest, krbtgt, DefaultAccount …) are filtered out on the domain
controller itself, while the built-in Administrator is kept. Passwords are never read; in AD they
are hashed and cannot be read at all.

The **Windows client** agent reports the hostname, manufacturer, model, serial number, operating
system and IP of a workstation. It is recognised by an identifier of its own rather than by name —
a renamed machine stays the same entry instead of becoming a second one.

### Across the network

These three do not run on the device but query a system through its API.

```powershell
.\unifi-doku.ps1        -Controller "https://unifi.local" -User "doku" -Password "…" -Site "Kunde A"
.\vmware-doku.ps1       -Server "vcenter.local" -User "doku@vsphere.local" -Password "…"
.\microsoft365-doku.ps1 -TenantId "…" -ClientId "…" -ClientSecret "…"
```

**UniFi** picks up switches, access points, UniFi UPS units and Wi-Fi networks — recognised by MAC address or
controller id, so a renamed device stays the same entry. The script talks to both UniFi OS (UDM,
Cloud Key Gen2+) and the classic controller without you having to know which one it is.
**VMware** does what Hyper-V does, but per ESXi host under a vCenter, through the vSphere REST API
and without PowerCLI. **Microsoft 365** reads mailboxes, verified domains and booked licences
through Microsoft Graph.

Because those three only talk to an API, **UniFi and Microsoft 365 also ship as a shell script** —
run them from a Mac or a Linux box, no PowerShell needed (`curl` and `jq` are enough). The token
page offers both versions side by side:

```bash
bash unifi-doku.sh        --controller https://unifi.local --user doku --site "Kunde A"
bash microsoft365-doku.sh --tenant-id "…" --client-id "…"
```

The shell versions **ask for the password** rather than taking it as an argument, so it stays out
of the process list and the shell history — or read it from `UNIFI_PASSWORD` /
`M365_CLIENT_SECRET`.

A UniFi controller often holds **several sites**, while an agent token belongs to exactly one
customer — so the site is never guessed. With a single site it is used; with several the script
lists them and stops until one is chosen. `--site` takes the internal name or the display name;
`--sites` just lists them.

### Network scan: printers, UPS, switches, access points, NAS, cameras

Printers, UPS units, switches, access points, NAS and cameras rarely have an agent of their own –
the installed Windows agent finds them. Under
**Auto-docs → Agents** you switch on the **network scan** for one machine (it never switches itself on), pick
the documented networks (IPv4, at most /22, behind a router too) and add your own SNMP communities
if needed; without one it asks with `public`.

Once a day – or right away with “Scan now” – the agent queries every address by SNMP v2c and
recognises printers by the Printer MIB and UPS units by the UPS MIB or the APC MIB. Switches,
access points, NAS and cameras have no MIB of their own; the scan goes by what the device says
about itself (system description, model in the Entity MIB, Synology's own MIB) and takes only
clear cases – a device that says nothing clear stays out rather than land as the wrong kind.
Firewalls, routers and video recorders are left to their own agents, and a switch or access point
the UniFi agent already documents is not offered twice. Nothing is
created on its own: new devices land under **“Newly found”**, where you take them over, link them
to a device you documented by hand, or discard them. A discarded device stays away until you bring
it back. From the takeover on, the scan keeps manufacturer, model, serial number, firmware and
address up to date; name, site and notes are yours. A device is recognised by its serial number,
or by its MAC address when it has none.

Documentation, not monitoring: the scan reads no toner levels, page counters, battery state, port
status or traffic. And
a word to the customer beforehand is worth it – some EDR and IDS products report an SNMP scan as
an attack.

### What an agent does not do

- **Third-party credentials never land in DokuVault.** vCenter, UniFi and Graph get their login on
  the command line; a read-only account is enough everywhere.
- **Nothing is deleted, and nothing hand-curated is overwritten.** Services, credentials, corrected
  VLAN assignments and manually added fields survive every run.
- **The Proxmox agent creates no operating systems.** It reports what the guest states in
  `/etc/os-release` (“debian 12”) and fills in only what the catalogue already holds — if nothing
  matches, the field stays empty. “Debian 12” and “Debian 13” have different end-of-support dates;
  a catch-all “Linux” would have none at all, which is worse than a gap. Same for Windows Server:
  only a role the service catalogue already lists is taken over.
- **Every token may only document** — a leaked one grants no further access.

The one exception among the passwords is the **Wi-Fi passphrase**: it sits in plain text in the
controller's configuration, DokuVault has an encrypted column for it, and in a documentation tool
it is exactly what people look up. `--ohne-kennwoerter` turns that off.

---

## 🧩 Features

- **Customers & sites** — a multi-tenant structure per customer
- **Infrastructure** — servers, VMs (with host assignment), NAS, computers, UPS, machines, IoT
- **Server map** — per site cluster → hosts → guests as a tree, with CPU, cores, memory, operating
  system and address; how much of a host's memory is given to guests at a glance. What the Proxmox
  and Windows agents report shows up by itself
- **Racks** — drag-and-drop mounting, **front and rear**: place documented devices and passive items
  per rack unit. Full-depth devices occupy both sides, half-depth ones leave room behind them. Next
  to the labelled schematic there is a drawn view that follows the height; the catalogue of passive
  items is maintained in the admin area
- **Patch panels** — outlet number, room and target switch with port number per port; the port rows
  are created automatically from the port count
- **Network** — routers, switches, access points, Wi-Fi, VLANs, **IPAM** (with reserved address ranges per VLAN, colour-coded), internet/WAN, UTM firewalls; internet connections optionally with a routed subnet (CIDR) and gateway
- **Active Directory** — domains, users, groups
- **Communication** — phone systems, DECT, mailboxes, email archiving
- **Security & certificates** — SSL/TLS certificates with expiry warnings
- **Devices** — cameras, recorders, printers
- **Services** — FTP, DynDNS, domains, backups
- **Licences** — software, Windows and access licences including expiry dates & file upload
- **Credentials** — encrypted logins, show and copy passwords, previous password stays available
  for a configurable retention period — for when someone changed it by mistake
- **Data capture** — initial survey wizard (16 guided steps), **installed agents** for Windows,
  Proxmox and Linux (roles, interval and “report now” per machine, results of every run,
  self-update), a **network scan** by SNMP with a “Newly found” list of suggestions, plus scripts
  for Proxmox, Hyper-V, VMware, Windows Server, Windows AD, Windows client,
  UniFi and Microsoft 365; agent tokens managed on their own page (create, one-time reveal, renew,
  revoke)
- **Active Directory** — users and groups with their memberships, both ways: whom a group contains,
  which groups a user is in
- **Backup monitoring** — Veeam, Windows Server Backup and Proxmox jobs report every run; the last
  runs per job on the customer card and across all customers, with a configurable retention
- **Statistics** — system (database, files, disk, memory, load, queue), API load per hour and
  endpoint, data growth per area and customer, agent health, sign-ins and changes; a nightly
  snapshot keeps the history
- **Updates itself** — new versions are only announced, or installed at the chosen time with a backup
  first ([set-up](DEPLOYMENT.md#updating))
- **DokuVault's own backup** — configured in the admin area: schedule, SFTP or FTP/FTPS target with
  connection test, retention, archive password (then the `.env` with the `APP_KEY` goes in too),
  notification address, download of existing backups and restore instructions; a status line on the
  dashboard turns amber or red when the backup is off, old, failed or only local
- **Operations** — global search, searchable & filterable activity log (event, object type, user,
  time range), recycle bin (restore, plus an admin-wide view across every customer), PDF export,
  file storage
- **Invite users** — by email rather than by reading a password out to them: the invitee sets
  their own via a link
- **Sign-in through Active Directory** (optional) — technicians sign in with their AD account
  (LDAPS), the role comes from their AD group; invited customers and the local admin stay local.
  Set-up, a connection test and a trial sign-in under *Administration › Sign-in (AD)*; needs the
  PHP extension `ldap`
- **Admin area** — permission-based, not role-hardcoded: customers, users & roles, dropdowns,
  settings, recycle bin, activity log and API tokens are separate permissions, freely combinable
  per role
- **Settings** — without server access: name and logos, language, time zone, a note on the sign-in
  page, rows per page, upload limit and permitted file extensions; SMTP credentials for outgoing
  mail; advance warning for licences, certificates, warranties and end of support, plus how long
  PDF exports are kept; password rules, login lockout and session length; defaults for agents
  (interval, when one counts as silent, token validity and maximum); how long statistics are kept;
  the brake on password fetches
- **Site filter** — narrows device lists, IPAM and auto-documentation to a single site
- **Language** — German and English, per user or following the browser

---

## 🔒 Security

- **Two-factor sign-in (TOTP)** — set up in the profile, by QR code or a copyable secret, with
  recovery codes to print. An administrator can require it for individual users; until they set it
  up, those users get no further than their own profile
- **Brake against guessing** — two counters: one per account, one per origin. Trying a single
  password against many usernames never trips the first one. Attempts and lockout period are
  configurable
- **Configurable password rules** — minimum length, mixed case, digit, symbol and a check against
  known breaches. This governs the passwords users **sign in** with — not the customer passwords
  you document: there you record what is, not what ought to be
- **Sessions bound to the password hash** — changing a password ends every other session that user
  has, including the one on a lost laptop
- Passwords and sensitive fields **encrypted at rest** (`Crypt`)
- **Role-based** access (admin / technician / customer) with granular permissions
- **Audit log** of every change; a changed password never appears in the log itself — the previous
  value lives encrypted in its own table, revealed only on click and only to those who can already
  see the device
- Protection against **IDOR** (foreign customer/site assignment), XSS hardening, encrypted sessions
- **File uploads** hardened against path traversal in the filename; what is allowed is an allow
  list of extensions that can be shortened but not extended
- **Passwords only on click, and logged** — no stored password sits in the delivered HTML. Every
  password viewed or copied is logged with user and IP, the remote-support button no longer carries
  the RustDesk password in its link (it goes through DokuVault, which logs the connection), and a
  configurable brake stops anyone harvesting a list row by row
- **PDF exports** hold every one of a customer's credentials in the clear: their download is
  logged, and they are deleted automatically after a configurable period
- **Encrypted backups** — with an archive password the backup ZIP is AES-256 encrypted and also
  carries the `APP_KEY`, without which no stored password could be read after a restore
- Responsible disclosure via [SECURITY.md](SECURITY.md)

---

## 🏗️ Architecture

Every object type follows the same pattern — know one, know them all. Four lists in
`config/custom.php` hold it together:

| Key | What for |
| --- | --- |
| `permissions` | creates the gates `_viewAny`, `_create`, `_update`, `_delete` per object (in `AuthServiceProvider`) |
| `trashables` | which objects appear in the recycle bin and can be restored |
| `list_titles` | heading of the respective list page |
| `wizard_steps` | order, questions and fields of the initial survey wizard |

A new object type therefore needs a model, migration, FormRequest, controller and views — plus one
entry in each list that concerns it. Permission gates, recycle-bin support and page titles follow
from that on their own.

Every resource lives under `/{customer}/…`; the customer binding is enforced through route model
binding and `getFilteredQuery()` in the base controller, which also applies the site filter from the
sidebar. Password fields are encrypted by the model itself through an `Attribute` cast, so plain
text reaches neither the database nor the audit log.

---

## ⚙️ Tech stack

| Area | Used |
| --- | --- |
| **Backend** | PHP 8.3+ · Laravel 13 · Livewire 4 · Laravel Sanctum 4 *(agent/API tokens)* |
| **Packages** | spatie/laravel-activitylog 4.12 *(audit log)* · barryvdh/laravel-dompdf 3.1 *(PDF export)* · spatie/laravel-backup 10 · league/flysystem-sftp-v3, -ftp *(backup targets)* |
| **Frontend** | Tailwind CSS 4 · Alpine.js 3 · Flowbite 4 · Vite 8 |
| **Database** | MySQL / MariaDB |
| **Quality** | Pest 4 *(1900+ tests)* · Laravel Pint · GitHub Actions CI |

---

## 📦 Installation

Requirements: either Docker — or PHP 8.3+, Composer, Node.js and MySQL/MariaDB.

### With Docker (quickest)

```bash
git clone https://github.com/PhilippKuhlmann/dokuvault.git && cd dokuvault && docker compose up
```

Then open [http://localhost:8000](http://localhost:8000) and sign in with `admin` / `password`.
The first start creates the database, demo data and accounts by itself; a second start does not
seed again, so anything you entered stays.

The container is meant for trying things out and for small installations: one process with
Laravel's built-in server, no nginx. For many users, the route in
[DEPLOYMENT.md](DEPLOYMENT.md) is the right one.

### To try it out (with demo data)

Installs the demo customer “Mustermann” with realistic sample data. The demo data needs
`fakerphp/faker`, so install **with** dev dependencies here.

```bash
git clone https://github.com/PhilippKuhlmann/dokuvault.git
cd dokuvault

composer install                     # incl. dev packages (Faker for the demo data)
npm install && npm run build

cp .env.example .env                 # adjust APP_ENV=local, database credentials etc.
php artisan key:generate

php artisan migrate:fresh --seed     # creates the demo customer + demo accounts
```

Then sign in with one of the demo accounts.

### Production (without demo data)

For a real server — **no** Faker, no demo data, only the seed data (roles/permissions,
operating-system and mail-provider lists) — and **no** default administrator:

```bash
composer install --no-dev --optimize-autoloader
npm install && npm run build

cp .env.example .env
# IMPORTANT in .env:  APP_ENV=production   (drives the HTTPS requirement and the seeder)
php artisan key:generate

php artisan migrate --force
php artisan db:seed --force          # runs the ProductionDatabaseSeeder
```

The seeder prints a one-time **setup code**. Open the instance in the browser: every page leads to
`/setup`, where you create the first administrator with that code and your own password. The page
is gone for good once an administrator exists. Lost the code? `php artisan setup:code` makes a new
one. To fix it in advance (e.g. for automated installs), set `SETUP_TOKEN` in the `.env`.

> The seeder branches on `APP_ENV`: demo data for `local`, only the seed data for `production`.
> With `APP_ENV=local` but installed without dev packages, seeding fails (`fake()` not found) —
> then either set `APP_ENV=production` or install with dev packages.

### Back up DokuVault itself

Under **Admin → Settings → Backup**: daily time, an external SFTP or FTP/FTPS target (tested
before saving), retention and an **archive password**. Only with the archive password does the
backup contain the `.env` with the `APP_KEY` — without it every stored password is unreadable after
a restore. The page lists existing backups for download and explains the restore step by step.

### Updating

Bringing an existing installation up to date — backup, `git pull`, dependencies, migrations — is
described step by step in **[DEPLOYMENT.md → Updating](DEPLOYMENT.md#updating)**. To pin a
version instead of following `main`, use a tag such as `v1.0.0`.

### Deploying automatically

A push to `main` can update the server by itself: the tests run first, and only if they pass does a
GitHub Action fetch the new state over SSH, migrate and rebuild the caches. Setup, secrets and the
hourly reset of a public demo are described in **[DEPLOYMENT.md](DEPLOYMENT.md)**.

---

## 👥 Roles & demo accounts

| Role             | Permissions                                    |
| ---------------- | ---------------------------------------------- |
| **Admin**        | Everything, always — a built-in override that can't be locked out by an unchecked box |
| **Technician**   | Access to all customers; the admin area is available role by role — see below |
| **Customer**     | Sees only their own data                        |

The seeder creates four accounts — the same ones apply in the
**[live demo](https://doku.dokuvault.de)**. You see the most by trying them one after another: the
sidebar, the “New” buttons and the admin area change with the role.

| Username     | Password   | Role       | What it shows |
| ------------ | ---------- | ---------- | ------------- |
| `admin`      | `password` | Admin      | Everything: all customers, the full admin area, activity log |
| `techniker`  | `password` | Technician | All customers, plus the full admin area in the demo — see below |
| `kunde-rw`   | `password` | Customer   | Only the customer “Mustermann”, read **and** write |
| `kunde-r`    | `password` | Customer   | Only the customer “Mustermann”, read-only — no “New” or “Edit” buttons |

The admin area is **permission-based, not role-hardcoded**: each of its sections — customers,
users & roles, dropdowns, settings, recycle bin, activity log, API tokens — has its own permission,
freely combinable per role in the role editor. A second technician group that may see the recycle
bin and the activity log but not manage users is a checkbox away, not a code change. Only the
built-in **Admin** role is special: it passes every permission check unconditionally, so removing
“manage roles” from it by accident can never lock out the last administrator. In the demo, both
`admin` and `techniker` have every permission checked, which is why they look identical there.

> ⚠️ **These accounts do not belong on a real server.** They come from the demo seeder and all share
> the same password. For production, create your own users and delete the demo accounts.

---

## 🧪 Tests

More than 1900 feature tests (Pest 4) run against an in-memory SQLite — no setup needed, no traces in your
development database. GitHub Actions runs the same suite on every push, against PHP 8.3, 8.4 and 8.5,
each with SQLite and MariaDB.

```bash
php artisan test
```

Individual areas:

```bash
php artisan test --filter=DocumentationWizard
```

Covered are, among others, tenant separation (no access to other customers or sites), the permission
gates per role, the initial survey wizard including the field lists of its steps, the site filter
across all lists, and the recycle bin with restoring. Plus two-factor sign-in, the brake against
guessing, and encryption at rest: one test compares every column whose name suggests a secret
against those actually encrypted — add a new one and you must either encrypt it or record why not.

Check the code style before committing:

```bash
./vendor/bin/pint
```

---

## 🤝 Contributing & licence

Contributions are welcome — see [CONTRIBUTING.md](CONTRIBUTING.md) and
[CODE_OF_CONDUCT.md](CODE_OF_CONDUCT.md). Please report security issues as described in
[SECURITY.md](SECURITY.md), not as a public issue.

Copyright © 2024–2026 Philipp Kuhlmann. Released under the
[GNU Affero General Public License 3.0](LICENSE) (AGPL-3.0). Using DokuVault is free, commercially
too. Whoever changes it and passes it on, or lets others use it over a network, has to offer them the
changed source code under the same licence. Everything published before the change on 16 December
2026 was released under the MIT licence and stays available under it.
