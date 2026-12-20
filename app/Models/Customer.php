<?php

namespace App\Models;

use App\Models\Concerns\TracksChanges;
use App\Models\Scopes\VisibleCustomerScope;
use App\Support\CustomerAccess;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Customer extends Model
{
    use HasFactory, SoftDeletes;
    use TracksChanges;

    protected $guarded = ['id', 'created_at', 'updated_at', 'deleted_at'];

    protected static function boot()
    {
        parent::boot();

        // Teams: a customer of teams the user is not in does not exist for
        // them (App\Support\CustomerAccess).
        static::addGlobalScope(new VisibleCustomerScope);
        // Name, number, teams: only with full access (CustomerAccess).
        // The team level, not the capped one: an archived customer has to be
        // restorable and deletable (CustomerAccess::teamLevelFor).
        $guard = function ($customer) {
            if (auth()->user() && ! CustomerAccess::canManageCustomer(auth()->user(), $customer->id)) {
                throw new AuthorizationException(__('Bei diesem Kunden hast du nur Lesezugriff.'));
            }
        };
        static::updating($guard);
        static::deleting($guard);
        static::restoring($guard);

        // Archive, delete, restore change what the lists leave out - at once,
        // not on the next request.
        static::saved(fn () => CustomerAccess::flush());
        static::deleted(fn () => CustomerAccess::flush());
        static::restored(fn () => CustomerAccess::flush());

        // Only on the final delete - a customer in the trash keeps its data.
        // Through Eloquent, so the files go too (see PdfExport).
        static::forceDeleting(fn ($customer) => PdfExport::where('customer_id', $customer->id)->get()->each->delete());

        static::creating(function ($customer) {
            $baseSlug = Str::slug($customer->name);

            // Keep it unique
            $slug = $baseSlug;
            $counter = 1;
            // Without the team scope: a customer hidden from the creator
            // still holds its slug.
            while (static::withoutGlobalScopes()->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$counter;
                $counter++;
            }

            $customer->slug = $slug;
        });
    }

    /** The teams whose members alone may see this customer - none: everyone. */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class)->withPivot('level')->withTimestamps()->orderBy('name');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected function casts(): array
    {
        return ['archived_at' => 'datetime'];
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    /**
     * The page of an archived customer opens - read only. The lists leave it
     * out (VisibleCustomerScope), the address does not: whoever has a link
     * or a bookmark still finds the documentation. Teams still hide.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $query = static::withoutGlobalScope(VisibleCustomerScope::class)
            ->where($field ?? $this->getRouteKeyName(), $value);

        if ($hidden = CustomerAccess::hiddenIdsQuery(auth()->user())) {
            $query->whereNotIn('id', $hidden);
        }

        return $query->first();
    }

    /**
     * Every customer the user may see, archived ones included - for
     * Admin › Kunden, which shows the archive.
     */
    public static function includingArchived()
    {
        $query = static::withoutGlobalScope(VisibleCustomerScope::class);

        if ($hidden = CustomerAccess::hiddenIdsQuery(auth()->user())) {
            $query->whereNotIn('id', $hidden);
        }

        return $query;
    }

    public function sites(): HasMany
    {
        return $this->hasMany(Site::class);
    }

    /** @return HasMany<Room, $this> */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function racks(): HasMany
    {
        return $this->hasMany(Rack::class);
    }

    public function patchpanels(): HasMany
    {
        return $this->hasMany(PatchPanel::class);
    }

    public function clusters(): HasMany
    {
        return $this->hasMany(Cluster::class);
    }

    public function routers(): HasMany
    {
        return $this->hasMany(Router::class);
    }

    public function firewalls(): HasMany
    {
        return $this->hasMany(Firewall::class);
    }

    public function securepointumas(): HasMany
    {
        return $this->hasMany(SecurepointUMA::class);
    }

    public function networks(): HasMany
    {
        return $this->hasMany(Network::class);
    }

    public function networkswitches(): HasMany
    {
        return $this->hasMany(NetworkSwitch::class);
    }

    public function accesspoints(): HasMany
    {
        return $this->hasMany(Accesspoint::class);
    }

    public function servers(): HasMany
    {
        return $this->hasMany(Server::class);
    }

    public function vms(): HasMany
    {
        return $this->hasMany(VM::class);
    }

    public function nas(): HasMany
    {
        return $this->hasMany(NAS::class);
    }

    public function addomains(): HasMany
    {
        return $this->hasMany(ADDomain::class);
    }

    public function adusers(): HasMany
    {
        return $this->hasMany(ADUser::class);
    }

    public function adgroups(): HasMany
    {
        return $this->hasMany(ADGroup::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }

    public function fileFolders(): HasMany
    {
        return $this->hasMany(FileFolder::class);
    }

    public function logingenerals(): HasMany
    {
        return $this->hasMany(LoginGeneral::class);
    }

    /**
     * The customer's SSH keys - the same table as the logins, kept apart
     * through 'kind' (see App\Models\SshKey).
     */
    public function sshkeys(): HasMany
    {
        return $this->hasMany(SshKey::class);
    }

    public function loginwebsites(): HasMany
    {
        return $this->hasMany(LoginWebsite::class);
    }

    public function phonesystems(): HasMany
    {
        return $this->hasMany(PhoneSystem::class);
    }

    public function sipaccounts(): HasMany
    {
        return $this->hasMany(SipAccount::class);
    }

    public function phones(): HasMany
    {
        return $this->hasMany(Phone::class);
    }

    public function dects(): HasMany
    {
        return $this->hasMany(DECT::class);
    }

    public function mailboxes(): HasMany
    {
        return $this->hasMany(Mailbox::class);
    }

    public function wifis(): HasMany
    {
        return $this->hasMany(Wifi::class);
    }

    public function computers(): HasMany
    {
        return $this->hasMany(Computer::class);
    }

    public function printers(): HasMany
    {
        return $this->hasMany(Printer::class);
    }

    public function scanners(): HasMany
    {
        return $this->hasMany(Scanner::class);
    }

    public function scantargets(): HasMany
    {
        return $this->hasMany(ScanTarget::class);
    }

    public function ftpservers(): HasMany
    {
        return $this->hasMany(FTPServer::class);
    }

    public function dyndns(): HasMany
    {
        return $this->hasMany(DynDNS::class);
    }

    public function recorders(): HasMany
    {
        return $this->hasMany(Recorder::class);
    }

    public function cameras(): HasMany
    {
        return $this->hasMany(Camera::class);
    }

    /**
     * This customer's agent tokens.
     *
     * The relation was missing although AgentToken has long pointed back.
     * It is needed for more than querying: the agent routes run in
     * scopeBindings(), and Laravel looks for a relation "agentTokens" on the
     * customer from the {agentToken} parameter. Without it every revoking of
     * a token ended in a 500 - the same trap as with the contact person
     * below, except that here no relation existed at all.
     */
    public function agentTokens(): HasMany
    {
        return $this->hasMany(AgentToken::class);
    }

    public function agentInstallations(): HasMany
    {
        return $this->hasMany(AgentInstallation::class);
    }

    public function networkScanFindings(): HasMany
    {
        return $this->hasMany(NetworkScanFinding::class);
    }

    /**
     * Resolve the child binding for contact persons by hand.
     *
     * The routes run in scopeBindings(). From the {contactperson} parameter
     * Laravel builds the plural "contactpeople" and looks for a relation of
     * that name - which is called contactpersons here. Every edit of a
     * contact person therefore ended in an error, while list and create
     * worked.
     *
     * No second relation name as a shortcut: the same relation under two
     * names has cost cleanup work here once already, and a test has held it
     * down since.
     */
    public function resolveChildRouteBinding($childType, $value, $field = null)
    {
        if ($childType === 'contactperson') {
            return $this->contactpersons()
                ->where($field ?? (new ContactPerson)->getRouteKeyName(), $value)
                ->firstOrFail();
        }

        return parent::resolveChildRouteBinding($childType, $value, $field);
    }

    public function contactpersons(): HasMany
    {
        return $this->hasMany(ContactPerson::class);
    }

    public function licensewindows(): HasMany
    {
        return $this->hasMany(LicenseWindows::class);
    }

    public function licensesoftware(): HasMany
    {
        return $this->hasMany(LicenseSoftware::class);
    }

    public function licenseaccesses(): HasMany
    {
        return $this->hasMany(LicenseAccess::class);
    }

    public function iotdevices(): HasMany
    {
        return $this->hasMany(IoTDevice::class);
    }

    public function machines(): HasMany
    {
        return $this->hasMany(Machine::class);
    }

    public function otherclients(): HasMany
    {
        return $this->hasMany(OtherClient::class);
    }

    public function ups(): HasMany
    {
        return $this->hasMany(Ups::class);
    }

    public function internetconnections(): HasMany
    {
        return $this->hasMany(InternetConnection::class);
    }

    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    public function networkshares(): HasMany
    {
        return $this->hasMany(NetworkShare::class);
    }

    public function checklists(): HasMany
    {
        return $this->hasMany(Checklist::class);
    }

    public function checklistOptions(): HasMany
    {
        return $this->hasMany(ChecklistOption::class);
    }

    /** Standard checklist steps this customer has switched off. */
    public function hiddenChecklistItems(): BelongsToMany
    {
        return $this->belongsToMany(ChecklistTemplateItem::class, 'checklist_template_item_hidden');
    }

    /** @return HasMany<BookedService, $this> */
    public function bookedServices(): HasMany
    {
        return $this->hasMany(BookedService::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function backups(): HasMany
    {
        return $this->hasMany(Backup::class);
    }
}
