<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('main') }}">
                        <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                             xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" width="40px" height="40px"
                             viewBox="0 0 40 40" enable-background="new 0 0 40 40" xml:space="preserve">  <image
                                id="image0" width="40" height="40" x="0" y="0"
                                href="data:image/png;base64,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
ME0/zsgAAAAASUVORK5CYII="/>
</svg>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('main')" :active="request()->routeIs('main')">
                        {{ __('Главная') }}
                    </x-nav-link>
                    <x-nav-link :href="route('tenders')" :active="request()->routeIs('tenders')">
                        {{ __('Тендера') }}
                    </x-nav-link>
                    <x-nav-link :href="route('clients')" :active="request()->routeIs('clients')">
                        {{ __('Контрагенты') }}
                    </x-nav-link>
                    <x-nav-link :href="route('products')" :active="request()->routeIs('products')">
                        {{ __('Номенклатура') }}
                    </x-nav-link>
                    <x-nav-link :href="route('companyProducts')" :active="request()->routeIs('companyProducts')">
                        {{ __('Номенклатура Footberg') }}
                    </x-nav-link>
                    <x-nav-link :href="route('trash-products')" :active="request()->routeIs('trash-products')">
                        {{ __('Корзина') }}
                    </x-nav-link>

                    <div class="mt-4">
                        <x-dropdown>
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>
                                        Аналитика
                                    </div>

                                    <div class="ml-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content" class="block">
                                <x-nav-link :href="route('analytics.tenders')"
                                            :active="request()->routeIs('analytics.products')">
                                    {{ __('Аукционы') }}
                                </x-nav-link>
                                <br>
                                <x-nav-link :href="route('analytics.products')"
                                            :active="request()->routeIs('analytics.products')">
                                    {{ __('Номенклатура') }}
                                </x-nav-link>
                                <br>
                                <x-nav-link :href="route('analytics.clients')"
                                            :active="request()->routeIs('analytics.products')">
                                    {{ __('Покупатели') }}
                                </x-nav-link>
                                <br>
                                <x-nav-link :href="route('analytics.winners')"
                                            :active="request()->routeIs('analytics.products')">
                                    {{ __('Победители') }}
                                </x-nav-link>
                                <br>
                            </x-slot>
                        </x-dropdown>
                    </div>
                    <div class="mt-4">
                        <x-dropdown>
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>
                                        ТОПы
                                    </div>

                                    <div class="ml-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content" class="block">
                                @php
                                    $templates = \App\Models\AnalyticsTemplate::whereIn('id', [1,2])->get();
                                @endphp
                                @foreach($templates as $template)
                                    @php
                                        $href = $template->page_id . $template->url
                                    @endphp
                                    <x-nav-link :href="$href">
                                        {{ $template->name }}
                                    </x-nav-link>
                                    <br>
                                @endforeach
                            </x-slot>
                        </x-dropdown>
                    </div>
                    <div>
                        {{--                    <button id="dropdownDefaultButton" data-dropdown-toggle="analytics-nav-dropdown"--}}
                        {{--                            class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium--}}
                        {{--                            leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none--}}
                        {{--                            focus:text-gray-700 focus:border-gray-300 transition duration-150 text-gray-500"--}}
                        {{--                            type="button">--}}
                        {{--                        Аналитика--}}
                        {{--                        <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
                        {{--                             viewBox="0 0 10 6">--}}
                        {{--                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
                        {{--                                  d="m1 1 4 4 4-4"/>--}}
                        {{--                        </svg>--}}
                        {{--                    </button>--}}
                        {{--                    <div id="analytics-nav-dropdown"--}}
                        {{--                         class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">--}}
                        {{--                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200"--}}
                        {{--                            aria-labelledby="dropdownDefaultButton">--}}
                        {{--                            <li>--}}
                        {{--                                <x-nav-link :href="route('analytics.tenders')"--}}
                        {{--                                            :active="request()->routeIs('analytics.products')">--}}
                        {{--                                    {{ __('Аукционы') }}--}}
                        {{--                                </x-nav-link>--}}
                        {{--                                <x-nav-link :href="route('analytics.products')"--}}
                        {{--                                            :active="request()->routeIs('analytics.products')">--}}
                        {{--                                    {{ __('Номенклатура') }}--}}
                        {{--                                </x-nav-link>--}}
                        {{--                                <x-nav-link :href="route('analytics.clients')"--}}
                        {{--                                            :active="request()->routeIs('analytics.products')">--}}
                        {{--                                    {{ __('Покупатели') }}--}}
                        {{--                                </x-nav-link>--}}
                        {{--                                <x-nav-link :href="route('analytics.winners')"--}}
                        {{--                                            :active="request()->routeIs('analytics.products')">--}}
                        {{--                                    {{ __('Победители') }}--}}
                        {{--                                </x-nav-link>--}}
                        {{--                            </li>--}}
                        {{--                        </ul>--}}
                        {{--                    </div>--}}
                    </div>
                    <div class="doesntworkidkwhy">
                        {{--                    <button id="dropdownDefaultButton" data-dropdown-toggle="tops-nav-dropdown"--}}
                        {{--                            class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium--}}
                        {{--                            leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none--}}
                        {{--                            focus:text-gray-700 focus:border-gray-300 transition duration-150 text-gray-500"--}}
                        {{--                            type="button">--}}
                        {{--                        ТОПы--}}
                        {{--                        <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"--}}
                        {{--                             viewBox="0 0 10 6">--}}
                        {{--                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
                        {{--                                  d="m1 1 4 4 4-4"/>--}}
                        {{--                        </svg>--}}
                        {{--                    </button>--}}
                        {{--                    <div id="tops-nav-dropdown"--}}
                        {{--                         class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44 dark:bg-gray-700">--}}
                        {{--                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200"--}}
                        {{--                            aria-labelledby="dropdownDefaultButton">--}}
                        {{--                            <li>--}}
                        {{--                                @php--}}
                        {{--                                    $templates = \App\Models\AnalyticsTemplate::whereIn('id', [1,2])->get();--}}
                        {{--                                @endphp--}}
                        {{--                                @foreach($templates as $template)--}}
                        {{--                                    @php($href = $template->page_id . $template->url)--}}
                        {{--                                    <x-nav-link :href="$href"--}}
                        {{--                                                :active="request()->routeIs('analytics.products')">--}}
                        {{--                                        {{ $template->name }}--}}
                        {{--                                    </x-nav-link>--}}
                        {{--                                @endforeach--}}
                        {{--                            </li>--}}
                        {{--                        </ul>--}}
                        {{--                    </div>--}}

                        {{--                </div>--}}
                        {{--            </div>--}}
                    </div>
                    <!-- Settings Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ Auth::user()->name }}</div>

                                    <div class="ml-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Профиль') }}
                                </x-dropdown-link>

                                @if(Auth::user()->is_admin === 1)
                                    <x-dropdown-link :href="route('settings.main')">
                                        {{ __('Настройки') }}
                                    </x-dropdown-link>
                                @endif


                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <x-dropdown-link :href="route('logout')"
                                                     onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                        {{ __('Выйти') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <!-- Hamburger -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button @click="open = ! open"
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                      stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 6h16M4 12h16M4 18h16"/>
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                      stroke-linecap="round"
                                      stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
                <div class="pt-2 pb-3 space-y-1">
                    <x-responsive-nav-link :href="route('main')" :active="request()->routeIs('main')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                </div>

                <!-- Responsive Settings Options -->
                <div class="pt-4 pb-1 border-t border-gray-200">
                    <div class="px-4">
                        <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <x-responsive-nav-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-responsive-nav-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-responsive-nav-link :href="route('logout')"
                                                   onclick="event.preventDefault();
                                        this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-responsive-nav-link>
                        </form>
                    </div>
                </div>
            </div>
</nav>
