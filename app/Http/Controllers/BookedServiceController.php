<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Which services a customer has booked. */
class BookedServiceController extends Controller
{
    public function index(Customer $customer): View
    {
        Gate::authorize('bookedservice_view');

        return view('bookedservice.index', compact('customer'));
    }
}
