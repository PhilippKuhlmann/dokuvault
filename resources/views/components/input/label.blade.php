{{--
    The label of one field: for="..." names the id of the field, so a click on
    it goes there and screen readers read it out (LabelTest checks every view).

    tag="div" for a heading in the same look that belongs to no single field -
    a preview, or a group of checkboxes (role="group" + aria-labelledby).
--}}
@props(['value' => null, 'tag' => 'label'])

<{{ $tag }} {{ $attributes->merge(['class' => 'block font-medium text-sm text-gray-900 dark:text-gray-100']) }}>
    {{ $value ?? $slot }}
</{{ $tag }}>
