{{--
    Logo and name. The same drawing is public/favicon.png, on a white tile for
    the browser tab.

    area: where one is, behind the name ("DokuVault · Admin"). On a phone only
    the area stands beside the logo: both together pushed the user menu out of
    the picture. The name can be set freely, so a long one is cut off.
--}}
@props(['area' => null])

<span class="flex min-w-0 items-center gap-2">
    @if (\App\Models\Setting::logoPath('header'))
        {{-- An own logo has its own proportions; forced into a square it
             would be distorted or cropped. --}}
        <img src="{{ route('branding.logo', 'header') }}" alt="" class="h-8 w-auto max-w-24 shrink-0 object-contain sm:max-w-40" />
    @else
        {{-- Two versions of one drawing: the navy of the logo (#0d1e35) is
             almost the colour of the dark header, only the blue would be left.
             logo-hell.png is the same file with a lighter navy. --}}
        <img src="{{ asset('logo.png') }}" alt="" width="32" height="32"
            class="h-8 w-8 shrink-0 dark:hidden" />
        <img src="{{ asset('logo-hell.png') }}" alt="" width="32" height="32"
            class="h-8 w-8 shrink-0 hidden dark:block" />
    @endif
    <span class="truncate text-xl font-CoconPro text-chathams-blue-800 sm:text-2xl dark:text-gray-100">
        @if ($area)
            <span class="hidden sm:inline">{{ \App\Models\Setting::appName() }} ·</span> {{ $area }}
        @else
            {{ \App\Models\Setting::appName() }}
        @endif
    </span>
</span>
