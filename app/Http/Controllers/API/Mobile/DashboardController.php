<?php

namespace App\Http\Controllers\API\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Support\CustomerDashboard;
use App\Support\MobileObjects;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * The customer dashboard for the app: deadlines, sites, contacts, agents,
 * the latest changes.
 *
 * Nothing is computed here - CustomerDashboard serves the page in the
 * browser as well. Two computations of the same deadline would be two
 * truths, and the technician on site would get the worse one.
 *
 * Instead of the browser's ?highlight= links every row carries "typ" and
 * "id": with those the app opens the object. "typ" is null where it cannot -
 * a row that leads nowhere is worse than one without a way.
 */
class DashboardController extends Controller
{
    public function __construct(private MobileObjects $objekte) {}

    public function show(Request $request, Customer $customer): JsonResponse
    {
        $nutzer = $request->user();
        $uebersicht = new CustomerDashboard($customer, $nutzer);

        return response()->json([
            ...$this->objekte->kunde($customer),
            'deadlines' => [
                'licenses' => $this->deadlines($uebersicht->lizenzen()),
                'certificates' => $this->deadlines($uebersicht->zertifikate()),
                'domains' => $this->deadlines($uebersicht->domains()),
                'subscriptions' => $this->deadlines($uebersicht->subscriptions()),
                'warranties' => $this->deadlines($uebersicht->garantien()),
                'end_of_support' => $this->deadlines($uebersicht->supportEnde()),
            ],
            // Names of the booked services, null without the right.
            'services' => $uebersicht->services(),
            'sites' => $uebersicht->sites()
                ->map(fn ($standort) => $this->objekte->kurz($standort, 'site'))
                ->values(),
            // Mit Telefon und Mail: im Browser steht beides auf der Karte,
            // und auf dem Telefon ist eine Nummer ein Anruf.
            'contacts' => $uebersicht->contactPersons()
                ->map(fn ($person) => [
                    ...$this->objekte->kurz($person, 'contactperson'),
                    'role' => $person->role,
                    'phone' => $person->phone,
                    'email' => $person->mail,
                ])
                ->values(),
            // null, wenn der Kunde weder Agenten noch Token hat oder der
            // Angemeldete sie nicht verwaltet - dann zeigt die App keine
            // Karte, keine leere.
            'agents' => $uebersicht->agentenWarnungen()
                ?->map(fn ($warnung) => [
                    'name' => $warnung['name'],
                    'kind' => $warnung['art'],
                    'text' => $warnung['text'],
                    'severe' => $warnung['schwer'],
                ])
                ->values(),
            'changes' => $uebersicht->letzteAenderungen()
                ->map(fn ($aenderung) => [
                    'name' => $aenderung['name'],
                    'kind' => $aenderung['art'],
                    'event' => $aenderung['ereignis'],
                    'who' => $aenderung['wer'],
                    'when' => $aenderung['wann']?->toIso8601String(),
                    'type' => $this->oeffenbar($aenderung['typ']),
                    'id' => $aenderung['id'],
                ])
                ->values(),
        ]);
    }

    /** Eine Fristen-Kachel ohne die Browser-Verweise. */
    private function deadlines(Collection $zeilen): Collection
    {
        return $zeilen->map(fn ($zeile) => [
            'name' => $zeile['name'],
            'kind' => $zeile['art'],
            'date' => $zeile['datum']->toIso8601String(),
            'days' => $zeile['tage'],
            'type' => $this->oeffenbar($zeile['typ']),
            'id' => $zeile['id'],
        ])->values();
    }

    /**
     * Der Typ, wenn die App ihn oeffnen kann - sonst null.
     *
     * Die Fristen sammeln ueber config('custom.trashables'), die App kennt
     * MobileObjects::typen(). Das ist nicht dasselbe: Eine Checkliste steht im
     * Papierkorb, hat in der App aber keine Ansicht.
     */
    private function oeffenbar(?string $typ): ?string
    {
        return $typ !== null && array_key_exists($typ, $this->objekte->typen()) ? $typ : null;
    }
}
