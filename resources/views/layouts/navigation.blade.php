<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">

                <!-- Logo & Portal Branding -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <x-application-logo class="block h-9 w-9 shadow-xs transition group-hover:scale-105" />
                        <div class="leading-tight">
                            <div class="flex items-center gap-1.5">
                                <span class="font-bold text-sm tracking-tight text-gray-900">GeoAsset</span>
                                <span class="text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    Nilai GIS
                                </span>
                            </div>
                            <div class="text-[10px] font-medium text-gray-400">Field Operations Portal</div>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('assets.index')" :active="request()->routeIs('assets.*')">
                        {{ __('Asset Map') }}
                    </x-nav-link>

            <!-- Field Inspection Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="relative inline-flex items-center h-full border-b-2 {{ request()->routeIs('inspections.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} transition duration-150 ease-in-out">
                    <x-dropdown align="left" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-1 pt-1 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out {{ request()->routeIs('inspections.*') ? 'text-gray-900 font-semibold' : 'text-gray-500 hover:text-gray-700' }}">
                                <div>Field Inspection</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://w3.org" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('inspections.create')"
                                class="{{ request()->routeIs('inspections.create') ? 'bg-indigo-50 text-indigo-700 font-semibold border-l-2 border-indigo-600' : 'text-gray-700 hover:bg-indigo-50/60 hover:text-indigo-700' }}">
                                {{ __('Log Inspection') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('inspections.index')"
                                class="{{ request()->routeIs('inspections.index') ? 'bg-indigo-50 text-indigo-700 font-semibold border-l-2 border-indigo-600' : 'text-gray-700 hover:bg-indigo-50/60 hover:text-indigo-700' }}">
                                {{ __('Inspection History') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
    </div>
</nav>
