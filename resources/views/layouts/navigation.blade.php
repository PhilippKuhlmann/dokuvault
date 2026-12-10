<nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200 dark:bg-gray-900 dark:border-gray-700">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <div class="flex min-w-0 items-center justify-start">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar"
                    aria-controls="logo-sidebar" type="button"
                    class="inline-flex shrink-0 items-center p-2 text-sm text-gray-500 rounded-lg lg:hidden hover:bg-gray-100 focus:outline-hidden focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                    <span class="sr-only">{{ __('Seitenleiste öffnen') }}</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                        </path>
                    </svg>
                </button>
                {{-- Nur am Desktop: klappt die Seitenleiste ein und aus. Am
                     Handy übernimmt das der Drawer-Knopf oben (lg:hidden). --}}
                <button type="button" x-on:click="menuUmschalten()"
                    :aria-expanded="(! menuEin).toString()"
                    :title="menuEin ? '{{ __('Menü ausklappen') }}' : '{{ __('Menü einklappen') }}'"
                    class="hidden lg:inline-flex shrink-0 items-center p-2 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-hidden focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                    <span class="sr-only">{{ __('Menü ein- oder ausklappen') }}</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                        </path>
                    </svg>
                </button>
                <a href="{{ route('customer.dashboard', $customer) }}" class="flex min-w-0 ml-2 md:mr-24">
                    <x-brand />
                </a>
            </div>

            {{-- A customer account gets the same row, without the customer
                 search: it only has its own customer. The global and the
                 Rustdesk search stay within that customer. --}}
            <div class="hidden md:flex shrink-0 gap-1 dark:text-gray-100">

                    <x-nav.link url="{{ route('customer.dashboard', $customer) }}" :name="__('Dashboard')"><x-svg.home class="h-6 w-6" /> </x-nav.link>
                    @cannot('isCustomer')
                        <x-nav.link url="{{ route('customer.search') }}" :name="__('Kundensuche')"><x-svg.search class="h-6 w-6" /> </x-nav.link>
                    @endcannot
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
                    <x-nav.benutzermenue />
                </div>
            </div>
        </div>
    </div>
</nav>
