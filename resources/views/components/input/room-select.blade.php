@props(['rooms', 'selected' => null])

{{-- The optional room on the classic forms (rack, patch panel). One list for
     all sites, the site stands behind the room; a room of another site than
     the chosen one is refused on saving (RoomAtSite). --}}
<div class="flex flex-col mt-2">
    <x-input.label for="room_id" :value="__('Raum')" />
    <x-input.select id="room_id" name="room_id">
        <option value="">— {{ __('kein Raum') }} —</option>
        @foreach ($rooms as $id => $label)
            <option value="{{ $id }}" {{ (string) $id === (string) old('room_id', $selected) ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </x-input.select>
</div>
