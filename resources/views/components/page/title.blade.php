{{--
    The title of a page: one per page, and a real <h1> - screen readers jump to
    it. Alone where the title stands in a frame of its own (lists, forms);
    with description, way back and buttons it is x-page.head.
--}}
<h1 {{ $attributes->merge(['class' => 'min-w-0 break-words font-CoconPro text-2xl text-gray-900 sm:text-3xl dark:text-gray-100']) }}>{{ $slot }}</h1>
