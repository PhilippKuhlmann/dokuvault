<nav class="fixed top-0 z-50 w-full bg-white dark:bg-gray-900 ">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex min-w-0 items-center justify-start">
                {{-- No sidebar button here: layouts/empty has no sidebar, and a
                     button pointing at "logo-sidebar" made Flowbite log
                     "Drawer with id logo-sidebar not found" on every page. --}}
                <a href="/" class="flex min-w-0 md:mr-24">
                    <x-brand />
                </a>
            </div>

            {{-- Customer accounts: home to their dashboard instead of the
                 customer search. --}}
            <div class="hidden md:flex shrink-0 gap-1 dark:text-gray-100">

                    @can('isCustomer')
                        <x-nav.link url="{{ route('customer.dashboard', auth()->user()->customer) }}" :name="__('Dashboard')"><x-svg.home class="h-6 w-6" /> </x-nav.link>
                    @else
                        <x-nav.link url="{{ route('customer.search') }}" :name="__('Kundensuche')"><x-svg.search class="h-6 w-6" /> </x-nav.link>
                    @endcan
                    <x-nav.link url="{{ route('search.global') }}" :name="__('Globale Suche')"><x-svg.db class="h-6 w-6" /> </x-nav.link>
                    {{-- Nur mit dem Recht: Die Route verlangt es, der Verweis
                         fuehrte sonst auf eine 403-Seite. --}}
                    @can('remote_search')
                        <x-nav.link url="{{ route('search.remote') }}" :name="__('Fernwartung')" target="_blank"><x-svg.remote class="h-6 w-6" /> </x-nav.link>
                    @endcan

            </div>

            <div class="flex shrink-0 items-center">
                <div class="flex items-center ml-3">
                    {{-- Both switches side by side; the fixed w-14 held only one
                         and wrapped the second onto the next line. --}}
                    <div class="flex items-center gap-1 mr-3">
                        <x-locale-switch class="dark:text-gray-400 hover:bg-cerulean-500 dark:hover:bg-gray-700" />
                        <x-theme-toggle class="dark:text-gray-400 hover:bg-cerulean-500 dark:hover:bg-gray-700" />
                    </div>
                    {{-- The changelog is public (linked from the demo banner and
                         the login page): without a user there is no menu. --}}
                    @auth
                        <x-nav.benutzermenue />
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>
