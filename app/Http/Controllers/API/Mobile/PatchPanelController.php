<?php

namespace App\Http\Controllers\API\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Requests\PatchPanelRequest;
use App\Models\Customer;
use App\Models\NetworkSwitch;
use App\Models\PatchPanel;
use App\Support\MobileObjects;
use App\Support\PatchPortEditing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

/**
 * Patch panels in the iOS app: create, edit, delete and label the ports.
 *
 * Like the rack, a patch panel has no form in config/forms.php - its ports
 * come with it. The list comes from DatenController (type "patchpanel").
 * Every route sits below the customer with scoped bindings, so a panel of
 * another customer is a 404. The rules are the browser's (PatchPanelRequest,
 * PatchPortEditing).
 */
class PatchPanelController extends Controller
{
    public function __construct(private MobileObjects $objekte) {}

    public function show(Request $request, Customer $customer, PatchPanel $patchpanel): JsonResponse
    {
        Gate::authorize('patchpanel_viewAny');

        return response()->json($this->patchPanel($patchpanel, $request));
    }

    public function store(PatchPanelRequest $request, Customer $customer): JsonResponse
    {
        Gate::authorize('patchpanel_create');

        $patchpanel = $customer->patchpanels()->create($request->validated());
        $patchpanel->syncPorts();

        return response()->json($this->patchPanel($patchpanel, $request), 201);
    }

    public function update(PatchPanelRequest $request, Customer $customer, PatchPanel $patchpanel): JsonResponse
    {
        Gate::authorize('patchpanel_update');

        $data = $request->validated();

        if ($fehler = $patchpanel->shrinkError((int) $data['port_count'])) {
            return response()->json(['message' => $fehler, 'errors' => ['port_count' => [$fehler]]], 422);
        }

        $patchpanel->update($data);
        $patchpanel->syncPorts();

        return response()->json($this->patchPanel($patchpanel->fresh(), $request));
    }

    public function destroy(Customer $customer, PatchPanel $patchpanel): JsonResponse
    {
        Gate::authorize('patchpanel_delete');

        $patchpanel->delete();

        return response()->json(null, 204);
    }

    /**
     * Label ports: {ports: [{id, outlet?, label?, network_switch_id?,
     * switch_port?, note?}]}. Only the ports and columns sent are written;
     * "" clears. A port of another panel is ignored.
     */
    public function updatePorts(Request $request, Customer $customer, PatchPanel $patchpanel, PatchPortEditing $ports): JsonResponse
    {
        Gate::authorize('patchpanel_update');

        $regeln = ['ports' => ['required', 'array'], 'ports.*.id' => ['required', 'integer']];
        foreach ($ports->rules($customer->id) as $spalte => $regel) {
            $regeln['ports.*.'.$spalte] = $regel;
        }

        $daten = Validator::make($request->all(), $regeln)->validate();

        $ports->save($patchpanel, collect($daten['ports'])->keyBy('id')->all());

        return response()->json($this->patchPanel($patchpanel->fresh(), $request));
    }

    private function patchPanel(PatchPanel $panel, Request $request): array
    {
        $panel->load('site', 'room', 'customer', 'ports.networkSwitch', 'rackItem.rack.room');
        $nutzer = $request->user();

        return [
            'id' => $panel->id,
            'name' => $panel->name,
            'port_count' => $panel->port_count,
            'height' => $panel->height_units,
            'manufacturer' => $panel->manufacturer,
            'model' => $panel->model,
            'note' => $panel->note,
            'site' => $panel->site ? ['id' => $panel->site->id, 'name' => $panel->site->name] : null,
            'room' => $panel->currentRoom() ? ['id' => $panel->currentRoom()->id, 'name' => $panel->roomName()] : null,
            'customer' => $this->objekte->kunde($panel->customer),
            'mounting' => $panel->mountLocation(),
            'may_update' => Gate::forUser($nutzer)->allows('patchpanel_update'),
            'may_delete' => Gate::forUser($nutzer)->allows('patchpanel_delete'),
            'ports' => $panel->ports->sortBy('number')->map(fn ($port) => [
                'id' => $port->id,
                'number' => $port->number,
                'outlet' => $port->outlet,
                'room' => $port->label,
                'switch' => $port->networkSwitch ? ['id' => $port->networkSwitch->id, 'name' => $port->networkSwitch->name] : null,
                'switch_port' => $port->switch_port,
                'note' => $port->note,
            ])->values(),
            // The choices for "switch" - only this customer's.
            'switches' => NetworkSwitch::where('customer_id', $panel->customer_id)->orderBy('name')->get(['id', 'name']),
        ];
    }
}
