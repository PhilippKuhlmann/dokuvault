<?php

namespace App\Livewire;

use App\Livewire\Concerns\ScopedToCustomer;
use App\Models\Customer;
use App\Models\PdfExport;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * "Ansehen und drucken" and the state of the last PDF (ADR-0014).
 *
 * The button opens the documentation as a web page in a new tab, with the
 * choice made in the dialog; there it is printed or kept as PDF or HTML. The
 * PDF is ordered there and made in the background - this display shows it
 * on the dashboard as well, polled only while a job runs.
 */
class PdfExportStatus extends Component
{
    use ScopedToCustomer;

    #[Locked]
    public int $customerId;

    public function mount(Customer $customer): void
    {
        $this->onlyOwnCustomer($customer->id);

        $this->customerId = $customer->id;
    }

    /**
     * The last job of this user for this customer.
     *
     * Per user, not per customer: the PDF holds every credential, so only the
     * person who ordered it may collect it.
     */
    public function auftrag(): ?PdfExport
    {
        return PdfExport::documents()->current()->where('customer_id', $this->customerId)
            ->where('user_id', auth()->id())
            ->latest('id')
            ->first();
    }

    public function render()
    {
        $auftrag = $this->auftrag();

        return view('livewire.pdf-export-status', [
            'auftrag' => $auftrag,
            'kunde' => Customer::find($this->customerId),
            // Only poll while something runs - and not endlessly when nobody
            // works the queue.
            'nachfragen' => (bool) $auftrag?->laeuftNoch() && ! $auftrag->haengt(),
        ]);
    }
}
