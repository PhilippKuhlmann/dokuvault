<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentTokenController;
use App\Http\Controllers\BackupDownloadController;
use App\Http\Controllers\BookedServiceController;
use App\Http\Controllers\BrandingController;
use App\Http\Controllers\ChangelogController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerTransferController;
use App\Http\Controllers\DeviceModelController;
use App\Http\Controllers\DirectorySettingController;
use App\Http\Controllers\EolController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\IpPlanController;
use App\Http\Controllers\LicenseAccessController;
use App\Http\Controllers\LicenseSoftwareController;
use App\Http\Controllers\LicenseWindowsController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MailboxProviderController;
use App\Http\Controllers\MailSettingController;
use App\Http\Controllers\ManagedServiceController;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\NetworkMapController;
use App\Http\Controllers\NetworkScanFindingController;
use App\Http\Controllers\ObjectListController;
use App\Http\Controllers\OperatingSystemController;
use App\Http\Controllers\PatchPanelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RackCatalogItemController;
use App\Http\Controllers\RackController;
use App\Http\Controllers\RemoteConnectController;
use App\Http\Controllers\ServerConversionController;
use App\Http\Controllers\ServerMapController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SshKeyController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\WizardController;
use App\Livewire\Admin\CustomerForm as AdminCustomerForm;
use App\Livewire\Admin\CustomerList as AdminCustomerList;
use App\Livewire\Admin\RoleForm as AdminRoleForm;
use App\Livewire\Admin\RoleList as AdminRoleList;
use App\Livewire\Admin\TeamForm as AdminTeamForm;
use App\Livewire\Admin\TeamList as AdminTeamList;
use App\Livewire\Admin\UserForm as AdminUserForm;
use App\Livewire\Admin\UserList as AdminUserList;
use App\Livewire\AdminActivityLog;
use App\Livewire\AdminAgentSettings;
use App\Livewire\AdminAgentStats;
use App\Livewire\AdminApiLoad;
use App\Livewire\AdminApiToken;
use App\Livewire\AdminBackups;
use App\Livewire\AdminBackupSettings;
use App\Livewire\AdminDataGrowth;
use App\Livewire\AdminGeneral;
use App\Livewire\AdminLogRetention;
use App\Livewire\AdminNotifications;
use App\Livewire\AdminOperatingSystem;
use App\Livewire\AdminRetention;
use App\Livewire\AdminSecurity;
use App\Livewire\AdminSystem;
use App\Livewire\AdminTrash;
use App\Livewire\AdminUpdates;
use App\Livewire\AdminUsage;
use App\Livewire\GlobalSearch;
use App\Livewire\RemoteSearch;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::redirect('/', '/login');

Route::get('/changelog', [ChangelogController::class, 'index'])->name('changelog');

// The former German addresses. They stay as redirects - a bookmark on
// /admin/papierkorb must not lead nowhere. New addresses are English
// throughout.
Route::permanentRedirect('/admin/papierkorb', '/admin/trash');
Route::permanentRedirect('/admin/protokoll-historie', '/admin/log-retention');
Route::permanentRedirect('/{customer}/assistent', '/{customer}/wizard');

// The own logo - deliberately without auth: it stands on the sign-in page
// too. A logo is not confidential, but the file lies privately all the same
// and goes through the controller, like every file in this app.
Route::get('/logo/{placement}', [BrandingController::class, 'logo'])->name('branding.logo');

// The image of a catalog item. Behind auth but outside the admin area: it is
// maintained there and visible in every rack view - including at a customer
// who may never enter the admin area.
Route::middleware('auth')
    ->get('/rack-catalog-image/{rackcatalogitem}', [RackCatalogItemController::class, 'image'])
    ->name('rackcatalogitem.image');

// The image of a device model. The same reasoning, and deliberately without
// a tenant check: a model photo belongs to no customer - it shows the front
// panel of an "APC Smart-UPS 1500" and should appear for exactly that reason
// at every customer who has one.
Route::middleware('auth')
    ->get('/device-model-image/{devicemodel}', [DeviceModelController::class, 'image'])
    ->name('devicemodel.image');

// Technicians
// Deliberately without auth: the language should be switchable on the
// sign-in page too, and on the demo the shared account is locked.
Route::post('/locale/{locale}', [LocaleController::class, 'update'])->name('locale.update');

Route::middleware(['auth', 'IsTechnician'])->group(function () {

    // GlobalSearch
    Route::get('/remotesearch', RemoteSearch::class)->name('search.remote');
});

// Admin area
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::prefix('admin')->group(function () {

        // Trash across all customers - see what has piled up and get rid of
        // it for good.
        Route::get('/trash', AdminTrash::class)
            ->middleware('can:admin_trash')->name('admin.trash');

        // How long the activity log - and with it the previous passwords -
        // is kept.
        Route::get('/log-retention', AdminLogRetention::class)
            ->middleware('can:admin_activity')->name('admin.logretention');

        // Settings of the installation
        Route::middleware('can:admin_setting')->group(function () {
            // Own name and own logos - Livewire, so every change applies at
            // once instead of only after a save button.
            Route::get('/general', AdminGeneral::class)->name('admin.general.index');

            // Password rules for signing in - see AdminSecurity.
            Route::get('/security', AdminSecurity::class)->name('admin.security.index');

            // Warning times and the retention of the PDF exports.
            Route::get('/retention', AdminRetention::class)->name('admin.retention.index');

            // Who gets the daily expiry mail, and what it reports.
            Route::get('/notifications', AdminNotifications::class)->name('admin.notifications');

            // Backup of DokuVault itself: schedule, external target, retention.
            // Defaults for the agents of all customers.
            Route::get('/agents', AdminAgentSettings::class)->name('admin.agents.settings');

            // Admin role only, not admin_setting: whoever sets the target and
            // the archive password can take every customer's data with them.
            Route::middleware('can:isAdmin')->group(function () {
                Route::get('/backup', AdminBackupSettings::class)->name('admin.backup.settings');
                Route::get('/updates', AdminUpdates::class)->name('admin.updates');
                Route::get('/backup/download', BackupDownloadController::class)->middleware('demo.blocked')->name('admin.backup.download');
            });

            Route::get('/setting', [SettingController::class, 'index'])->name('admin.setting.index');
            Route::patch('/setting', [SettingController::class, 'update'])->middleware('demo.blocked')->name('admin.setting.update');

            // Mail sending. Whatever stands here applies instead of the .env -
            // see AppServiceProvider::applyMailSettings(). Admin role only:
            // the server set here delivers the reset, invitation and 2FA
            // mails of every account, role 1 included.
            Route::middleware('can:isAdmin')->group(function () {
                Route::get('/mail', [MailSettingController::class, 'index'])->name('admin.mail.index');
                // Shown in the demo, not changed: see BlockInDemo.
                Route::middleware('demo.blocked')->group(function () {
                    Route::patch('/mail', [MailSettingController::class, 'update'])->name('admin.mail.update');
                    Route::post('/mail/test', [MailSettingController::class, 'test'])->name('admin.mail.test');
                    Route::delete('/mail/password', [MailSettingController::class, 'deletePassword'])
                        ->name('admin.mail.password');
                });
            });

            // Signing in through an on-premises Active Directory, next to
            // local users; see App\Support\Directory.
            Route::get('/directory', [DirectorySettingController::class, 'index'])->name('admin.directory.index');
            // Shown in the demo, not changed: see BlockInDemo.
            Route::middleware('demo.blocked')->group(function () {
                Route::patch('/directory', [DirectorySettingController::class, 'update'])->name('admin.directory.update');
                Route::delete('/directory/password', [DirectorySettingController::class, 'deletePassword'])->name('admin.directory.password');
                Route::post('/directory/test', [DirectorySettingController::class, 'test'])->name('admin.directory.test');
                Route::post('/directory/test-user', [DirectorySettingController::class, 'testUser'])->name('admin.directory.test-user');
                Route::post('/directory/groups', [DirectorySettingController::class, 'storeGroup'])->name('admin.directory.groups.store');
                Route::delete('/directory/groups/{directoryGroupRole}', [DirectorySettingController::class, 'destroyGroup'])->name('admin.directory.groups.destroy');
                Route::post('/directory/groups/{directoryGroupRole}/{richtung}', [DirectorySettingController::class, 'moveGroup'])
                    ->whereIn('richtung', ['up', 'down'])->name('admin.directory.groups.move');
            });
        });

        // Activity log - with search and filters, hence Livewire.
        Route::get('/activity', AdminActivityLog::class)
            ->middleware('can:admin_activity')->name('admin.activity.index');

        // Create and revoke tokens. This address used to return raw JSON and
        // created another token on every call - a menu item pointing at it
        // would have generated tokens when clicked.
        Route::get('/apitoken', AdminApiToken::class)
            ->middleware('can:admin_apitoken')->name('admin.apitoken');

        // Statistik: requests to the API per hour - when the load comes,
        // whether the server keeps up. Own right, more pages follow.
        Route::get('/api-load', AdminApiLoad::class)
            ->middleware('can:admin_stats')->name('admin.api-load');
        Route::middleware('can:admin_stats')->prefix('stats')->group(function () {
            Route::get('/system', AdminSystem::class)->name('admin.stats.system');
            Route::get('/data-growth', AdminDataGrowth::class)->name('admin.stats.data-growth');
            Route::get('/agents', AdminAgentStats::class)->name('admin.stats.agents');
            Route::get('/usage', AdminUsage::class)->name('admin.stats.usage');
        });

        // Backups of all customers with their last runs (reported by agents).
        Route::get('/backups', AdminBackups::class)
            ->middleware('can:admin_backup')->name('admin.backups');

        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');

        // Customers
        Route::middleware('can:admin_customer')->group(function () {
            // Customers: Livewire pages (App\Livewire\Admin\CustomerList, CustomerForm).
            Route::get('/customer', AdminCustomerList::class)->name('admin.customer.index');
            Route::get('/customer/create', AdminCustomerForm::class)->name('admin.customer.create');
            Route::get('/customer/{customer}/edit', AdminCustomerForm::class)->whereNumber('customer')->name('admin.customer.edit');

            // Export and import (ADR-0012). Admin role only: the archive holds
            // every password of the customer.
            Route::middleware('can:isAdmin')->group(function () {
                Route::get('/customer/import', [CustomerTransferController::class, 'create'])->name('admin.customer.import');
                Route::middleware('demo.blocked')->group(function () {
                    Route::post('/customer/import', [CustomerTransferController::class, 'store'])->name('admin.customer.import.store');
                    Route::post('/customer/{customer}/export', [CustomerTransferController::class, 'export'])->whereNumber('customer')->name('admin.customer.export');
                    Route::get('/customer/export/{export}/download', [CustomerTransferController::class, 'download'])->whereNumber('export')->name('admin.customer.export.download');
                });
            });
        });

        // Teams: which staff users see which customers (CustomerAccess).
        Route::middleware('can:admin_team')->group(function () {
            // Teams: Livewire pages; only members change a team (App\Support\Admin\TeamAdministration).
            Route::get('/team', AdminTeamList::class)->name('admin.team.index');
            Route::get('/team/create', AdminTeamForm::class)->name('admin.team.create');
            Route::get('/team/{team}/edit', AdminTeamForm::class)->whereNumber('team')->name('admin.team.edit');
        });

        // Users: list and form are Livewire pages; saving, inviting, the
        // second factor and deleting run in them (App\Support\Admin\UserAdministration).
        Route::middleware('can:admin_user')->group(function () {
            Route::get('/user', AdminUserList::class)->name('admin.user.index');
            Route::get('/user/create', AdminUserForm::class)->name('admin.user.create');
            Route::get('/user/{user}/edit', AdminUserForm::class)->whereNumber('user')->name('admin.user.edit');
        });

        // Roles: Livewire pages; the rules in App\Support\Admin\RoleAdministration.
        Route::middleware('can:admin_role')->group(function () {
            Route::get('/role', AdminRoleList::class)->name('admin.role.index');
            Route::get('/role/create', AdminRoleForm::class)->name('admin.role.create');
            Route::get('/role/{role}/edit', AdminRoleForm::class)->whereNumber('role')->name('admin.role.edit');
        });

        // Operating systems. The list stands in the menu under
        // "Auswahlmenues", beside services and mail providers - hence the same
        // permission. The separate permission carries the EOL evaluation,
        // which has a menu item of its own.
        Route::middleware('can:admin_catalog')->group(function () {
            // Livewire instead of a controller: the only change is the search,
            // create and edit stay pages of their own.
            Route::get('/operatingsystem', AdminOperatingSystem::class)->name('admin.operatingsystem.index');
            Route::post('/operatingsystem/create', [OperatingSystemController::class, 'store'])->name('admin.operatingsystem.store');
            Route::get('/operatingsystem/create', [OperatingSystemController::class, 'create'])->name('admin.operatingsystem.create');
            Route::get('/operatingsystem/{operatingSystem}/edit', [OperatingSystemController::class, 'edit'])->name('admin.operatingsystem.edit');
            Route::patch('/operatingsystem/{operatingSystem}', [OperatingSystemController::class, 'update'])->name('admin.operatingsystem.update');
        });

        // Affected devices by customer: which customer has how many machines
        // on a system whose support is ending? Belongs with the operating
        // systems - that is where the support end stands.
        Route::get('/eol', [EolController::class, 'index'])
            ->middleware('can:admin_operatingsystem')->name('admin.eol.index');

        // The three catalogs share one permission: whoever may maintain
        // services also maintains mailbox providers and rack items - it is the
        // same kind of work on the same select lists.
        Route::middleware('can:admin_catalog')->group(function () {
            // Service catalog (name and colour of the chips in the device lists)
            Route::get('/service', [ServiceController::class, 'index'])->name('admin.service.index');
            Route::post('/service/create', [ServiceController::class, 'store'])->name('admin.service.store');
            Route::get('/service/create', [ServiceController::class, 'create'])->name('admin.service.create');
            Route::get('/service/{service}/edit', [ServiceController::class, 'edit'])->name('admin.service.edit');
            Route::patch('/service/{service}', [ServiceController::class, 'update'])->name('admin.service.update');
            Route::delete('/service/{service}', [ServiceController::class, 'destroy'])->name('admin.service.destroy');

            // Services the company offers, ticked per customer (ADR-0019)
            Route::get('/managedservice', [ManagedServiceController::class, 'index'])->name('admin.managedservice.index');
            Route::post('/managedservice/create', [ManagedServiceController::class, 'store'])->name('admin.managedservice.store');
            Route::get('/managedservice/create', [ManagedServiceController::class, 'create'])->name('admin.managedservice.create');
            Route::get('/managedservice/{managedService}/edit', [ManagedServiceController::class, 'edit'])->name('admin.managedservice.edit');
            Route::patch('/managedservice/{managedService}', [ManagedServiceController::class, 'update'])->name('admin.managedservice.update');
            Route::delete('/managedservice/{managedService}', [ManagedServiceController::class, 'destroy'])->name('admin.managedservice.destroy');

            // Mailbox Providor
            Route::get('/mailboxprovider', [MailboxProviderController::class, 'index'])->name('admin.mailboxprovider.index');
            Route::post('/mailboxprovider/create', [MailboxProviderController::class, 'store'])->name('admin.mailboxprovider.store');
            Route::get('/mailboxprovider/create', [MailboxProviderController::class, 'create'])->name('admin.mailboxprovider.create');
            Route::get('/mailboxprovider/{mailboxprovider}/edit', [MailboxProviderController::class, 'edit'])->name('admin.mailboxprovider.edit');
            Route::patch('/mailboxprovider/{mailboxprovider}', [MailboxProviderController::class, 'update'])->name('admin.mailboxprovider.update');

            // Rack catalog (passive items such as patch panels and blanking plates)
            Route::get('/rackcatalogitem', [RackCatalogItemController::class, 'index'])->name('admin.rackcatalogitem.index');
            Route::post('/rackcatalogitem/create', [RackCatalogItemController::class, 'store'])->name('admin.rackcatalogitem.store');
            Route::get('/rackcatalogitem/create', [RackCatalogItemController::class, 'create'])->name('admin.rackcatalogitem.create');
            Route::get('/rackcatalogitem/{rackcatalogitem}/edit', [RackCatalogItemController::class, 'edit'])->name('admin.rackcatalogitem.edit');
            Route::patch('/rackcatalogitem/{rackcatalogitem}', [RackCatalogItemController::class, 'update'])->name('admin.rackcatalogitem.update');
            Route::delete('/rackcatalogitem/{rackcatalogitem}', [RackCatalogItemController::class, 'destroy'])->name('admin.rackcatalogitem.destroy');

            Route::get('/devicemodel', [DeviceModelController::class, 'index'])->name('admin.devicemodel.index');
            Route::post('/devicemodel/create', [DeviceModelController::class, 'store'])->name('admin.devicemodel.store');
            Route::get('/devicemodel/create', [DeviceModelController::class, 'create'])->name('admin.devicemodel.create');
            Route::get('/devicemodel/{devicemodel}/edit', [DeviceModelController::class, 'edit'])->name('admin.devicemodel.edit');
            Route::patch('/devicemodel/{devicemodel}', [DeviceModelController::class, 'update'])->name('admin.devicemodel.update');
            Route::delete('/devicemodel/{devicemodel}', [DeviceModelController::class, 'destroy'])->name('admin.devicemodel.destroy');
        });

    });
});

// Profile
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// Customer
Route::middleware('auth')->get('/search', GlobalSearch::class)->name('search.global');

// Remote support: logs, then redirects to the tool link. Without the customer
// in the address - the lists would otherwise load it per device; the
// controller checks the customer itself.
Route::middleware('auth')->get('/remote/{type}/{id}', RemoteConnectController::class)
    ->whereIn('type', ['server', 'vm', 'computer'])->whereNumber('id')->name('remote.connect');
Route::get('/customer/search', [CustomerController::class, 'search'])->name('customer.search');
Route::get('/{customer}', [CustomerController::class, 'dashboard'])->name('customer.dashboard');
Route::post('/{customer}/view-pdf', [CustomerController::class, 'viewPDF'])->name('customer.view-pdf');
// Collect the finished PDF. Only the person who ordered it may load it - it
// holds every credential of the customer.
Route::get('/{customer}/pdf/{pdfExport}', [CustomerController::class, 'downloadPDF'])->name('customer.pdf-download');
Route::get('/{customer}/pdf/{pdfExport}/status', [CustomerController::class, 'pdfStatus'])->name('customer.pdf-status');
Route::get('/{customer}/dokumentation', [CustomerController::class, 'documentation'])->name('customer.documentation');

Route::middleware(['auth', 'isCustomer'])->group(function () {
    Route::prefix('{customer}')->group(function () {
        Route::scopeBindings()->group(function () {

            // Site
            Route::post('filter', [SiteController::class, 'filter'])->name('filter.site');

            // IP plan per VLAN
            Route::get('ip-plan', [IpPlanController::class, 'index'])->name('ipplan.index');

            // Logical network map per site
            Route::get('network-map', [NetworkMapController::class, 'index'])->name('networkmap.index');

            // Server map per site: cluster, hosts, guests
            Route::get('server-map', [ServerMapController::class, 'index'])->name('servermap.index');

            // Turn a server that is in truth a VM into one
            Route::get('server/{server}/to-vm', [ServerConversionController::class, 'create'])->whereNumber('server')->name('server.to-vm');
            Route::post('server/{server}/to-vm', [ServerConversionController::class, 'store'])->whereNumber('server')->name('server.to-vm.store');

            // On- and offboarding checklists
            Route::get('checklists', [ChecklistController::class, 'index'])->name('checklist.index');
            Route::get('checklists/settings', [ChecklistController::class, 'settings'])->name('checklist.settings');
            Route::get('checklists/onboarding/create', [ChecklistController::class, 'createOnboarding'])->name('checklist.onboarding.create');
            Route::get('checklists/offboarding/create', [ChecklistController::class, 'createOffboarding'])->name('checklist.offboarding.create');
            Route::post('checklists/offboarding', [ChecklistController::class, 'storeOffboarding'])->name('checklist.offboarding.store');
            Route::get('checklists/{checklist}', [ChecklistController::class, 'show'])->name('checklist.show');
            Route::get('checklists/{checklist}/ad-script', [ChecklistController::class, 'adScript'])->name('checklist.ad-script');
            Route::delete('checklists/{checklist}', [ChecklistController::class, 'destroy'])->name('checklist.destroy');

            // Trash
            Route::get('trash', [TrashController::class, 'index'])->name('trash.index');
            Route::post('trash/{type}/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');

            // Auto-Doku: three pages - installed agents, what the network scan
            // found, tokens and downloads. "agent" was the one page before.
            Route::get('agent', [AgentTokenController::class, 'root'])->name('agent.root');
            Route::get('agent/installed', [AgentTokenController::class, 'index'])->name('agent.index');
            Route::get('agent/found', [NetworkScanFindingController::class, 'index'])->name('agent.findings');
            Route::get('agent/tokens', [AgentTokenController::class, 'tokens'])->name('agent.tokens');
            Route::post('agent', [AgentTokenController::class, 'store'])->name('agent.store');
            Route::delete('agent/{agentToken}', [AgentTokenController::class, 'destroy'])->name('agent.destroy');
            Route::post('agent/{agentToken}/renew', [AgentTokenController::class, 'renew'])->name('agent.renew');
            Route::post('agent/{agentToken}/lock', [AgentTokenController::class, 'lock'])->name('agent.lock');
            Route::post('agent/{agentToken}/unlock', [AgentTokenController::class, 'unlock'])->name('agent.unlock');
            Route::get('agent/service.exe', [AgentTokenController::class, 'serviceExe'])->name('agent.service');
            Route::put('agent/installation/{agentInstallation}', [AgentTokenController::class, 'updateInstallation'])->name('agent.installation.update');
            Route::post('agent/installation/{agentInstallation}/run', [AgentTokenController::class, 'runInstallation'])->name('agent.installation.run');
            Route::delete('agent/installation/{agentInstallation}', [AgentTokenController::class, 'destroyInstallation'])->name('agent.installation.destroy');
            Route::post('agent/installation/{agentInstallation}/scan', [AgentTokenController::class, 'scanInstallation'])->name('agent.installation.scan');
            // What the network scan found: take over, link, ignore, bring back.
            Route::post('agent/finding/{networkScanFinding}/accept', [NetworkScanFindingController::class, 'accept'])->name('agent.finding.accept');
            Route::post('agent/finding/{networkScanFinding}/link', [NetworkScanFindingController::class, 'link'])->name('agent.finding.link');
            Route::post('agent/finding/{networkScanFinding}/ignore', [NetworkScanFindingController::class, 'ignore'])->name('agent.finding.ignore');
            Route::post('agent/finding/{networkScanFinding}/restore', [NetworkScanFindingController::class, 'restore'])->name('agent.finding.restore');
            Route::get('agent/service-proxmox.sh', [AgentTokenController::class, 'serviceProxmox'])->name('agent.service.proxmox');
            Route::get('agent/service-linux.sh', [AgentTokenController::class, 'serviceLinux'])->name('agent.service.linux');

            // Documentation wizard (guided initial survey)
            Route::get('wizard', [WizardController::class, 'index'])->name('wizard.index');
            Route::post('wizard/complete', [WizardController::class, 'complete'])->name('wizard.complete');

            Route::resource('site', SiteController::class)->only(['index']);
            // The list page of every kind from config/forms.php that has no
            // page of its own - one controller for all of them, named
            // "{kind}.index" as before. See ObjectListController.
            foreach (ObjectListController::types() as $type) {
                Route::get($type, ObjectListController::class)->name($type.'.index')->defaults('type', $type);
            }
            Route::get('bookedservice', [BookedServiceController::class, 'index'])->name('bookedservice.index');

            Route::resource('network', NetworkController::class)->only(['index']);
            Route::resource('rack', RackController::class)->except(['show']);
            Route::resource('patchpanel', PatchPanelController::class, ['parameters' => ['patchpanel' => 'patchpanel']])->except(['show']);
            // The list only: create, edit and delete run through the modal.
            Route::get('sshkey', [SshKeyController::class, 'index'])->name('sshkey.index');

            Route::get('/licensesoftware/{licensesoftware}/download', [LicenseSoftwareController::class, 'download'])->name('licensesoftware.download');
            Route::resource('licensesoftware', LicenseSoftwareController::class, ['parameters' => ['licensesoftware' => 'licensesoftware']])->only(['index']);
            Route::get('/licensewindows/{licensewindows}/download', [LicenseWindowsController::class, 'download'])->name('licensewindows.download');
            Route::resource('licensewindows', LicenseWindowsController::class, ['parameters' => ['licensewindows' => 'licensewindows']])->only(['index']);
            Route::get('/licenseaccess/{licenseaccess}/download', [LicenseAccessController::class, 'download'])->name('licenseaccess.download');
            Route::resource('licenseaccess', LicenseAccessController::class, ['parameters' => ['licenseaccess' => 'licenseaccess']])->only(['index']);

            // File
            // The list as Livewire - search, filter and sorting. Upload and
            // download stay with the controller.
            Route::get('file', [FileController::class, 'index'])->name('file.index');
            Route::post('file', [FileController::class, 'store'])->name('file.store');
            Route::delete('file/{file}', [FileController::class, 'destroy'])->name('file.destroy');
            Route::get('/file/{file}', [FileController::class, 'download']);

        });
    });
});
