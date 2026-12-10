
<nav x-data="{ open: false }" class="border-b border-slate-200/80 bg-white/95 backdrop-blur-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <img src="{{ asset('images/b-ready-logo.png') }}" alt="B-READY" class="h-10 w-auto object-contain" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @unless(request()->routeIs('profile.edit', 'trainer.courses.create', 'trainer.courses.edit', 'trainer.courses.show', 'trainer.modules.*', 'trainer.materials.*'))
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                    @endunless

                    @if(auth()->check() && auth()->user()->role === 'trainer')
                        @unless(request()->routeIs('profile.edit', 'trainer.courses.create', 'trainer.courses.edit', 'trainer.courses.show', 'trainer.modules.*', 'trainer.materials.*'))
                            <x-nav-link :href="route('trainer.courses.index')" :active="request()->routeIs('trainer.courses.*')">
                                {{ __('My Courses') }}
                            </x-nav-link>

                            <x-nav-link :href="route('trainer.reports')" :active="request()->routeIs('trainer.reports')">
                                {{ __('Assessment Reports') }}
                            </x-nav-link>
                        @endunless
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown: Hidden on Profile Page -->
            @unless(request()->routeIs('profile.edit', 'trainer.courses.create', 'trainer.courses.edit', 'trainer.courses.show', 'trainer.modules.*', 'trainer.materials.*'))
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center rounded-lg border border-transparent px-3 py-2 text-sm font-medium leading-4 text-slate-600 transition duration-150 hover:text-slate-900 focus:outline-none">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @endunless

            <!-- Hamburger -->
            @unless(request()->routeIs('profile.edit', 'trainer.courses.create', 'trainer.courses.edit', 'trainer.courses.show', 'trainer.modules.*', 'trainer.materials.*'))
                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center rounded-lg p-2 text-slate-400 transition duration-150 hover:bg-slate-100 hover:text-slate-600 focus:bg-slate-100 focus:text-slate-600 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endunless
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @unless(request()->routeIs('profile.edit', 'trainer.courses.create', 'trainer.courses.edit', 'trainer.courses.show', 'trainer.modules.*', 'trainer.materials.*'))
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            @endunless

            @unless(request()->routeIs('profile.edit', 'trainer.courses.create', 'trainer.courses.edit', 'trainer.courses.show', 'trainer.modules.*', 'trainer.materials.*'))
                @if(auth()->check() && auth()->user()->role === 'trainer')
                    <x-responsive-nav-link :href="route('trainer.courses.index')" :active="request()->routeIs('trainer.courses.*')">
                        {{ __('My Courses') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('trainer.reports')" :active="request()->routeIs('trainer.reports')">
                        {{ __('Assessment Reports') }}
                    </x-responsive-nav-link>
                @endif
            @endunless
        </div>

        <!-- Responsive Settings Options: Hidden on Profile Page -->
        @unless(request()->routeIs('profile.edit', 'trainer.courses.create', 'trainer.courses.edit', 'trainer.courses.show', 'trainer.modules.*', 'trainer.materials.*'))
            <div class="border-t border-slate-200 pt-4 pb-1">
                <div class="px-4">
                    <div class="text-base font-semibold text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-slate-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @endunless
    </div>
</nav>
