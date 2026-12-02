<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Network;
use App\Support\NetworkMap;
use App\Support\SiteFilter;

class NetworkMapController extends Controller
{
    public function index(Customer $customer, NetworkMap $map)
    {
        $this->authorize('viewAny', Network::class);

        // The site filter of the sidebar, as in every other list.
        $siteId = SiteFilter::siteId($customer);

        $sites = $map->build($customer, $siteId);

        return view('networkmap.index', compact('customer', 'sites'));
    }
}
