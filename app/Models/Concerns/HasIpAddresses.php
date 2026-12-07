<?php

namespace App\Models\Concerns;

use App\Models\IpAddress;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Lets a device have any number of additional IP addresses (e.g. gateway IPs
 * per VLAN on routers and firewalls), optionally assigned to a VLAN.
 */
trait HasIpAddresses
{
    public function ipAddresses(): MorphMany
    {
        return $this->morphMany(IpAddress::class, 'ipable');
    }
}
