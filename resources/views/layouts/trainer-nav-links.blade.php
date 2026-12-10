@php
    $currentWorkshopId = data_get(request()->route('workshop'), 'id', request()->route('workshop'))
        ?? request()->query('workshop_id');
    $workshopsActive = request()->routeIs('trainer.workshops.*')
        && ! request()->routeIs('trainer.workshops.progress');
    $progressActive = request()->routeIs('trainer.workshops.progress')
        || (request()->routeIs('trainer.reports.show') && request()->route('type') === 'progress');
    $reportsActive = request()->routeIs('trainer.reports')
        || (request()->routeIs('trainer.reports.show') && ! $progressActive);
    $implementationsActive = request()->routeIs('trainer.implementations.*');
    $certificatesActive = request()->routeIs('trainer.certificates.*');
    $linkClasses = 'flex min-h-[2.25rem] items-center gap-2 rounded-md px-2 py-1.5 text-sm font-medium transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600';
    $activeClasses = 'bg-emerald-50 text-emerald-800';
    $inactiveClasses = 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
    $treeButtonClasses = 'flex h-7 w-7 shrink-0 items-center justify-center rounded text-slate-500 hover:bg-slate-200 hover:text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600';
    $currentRouteWorkshopId = data_get(request()->route('workshop'), 'id', request()->route('workshop'));
    $section = request()->query('section');
    $classroomPackagesActive = request()->routeIs('trainer.workshops.show')
        && $section === 'package';
@endphp

<li>
    <a href="{{ route('trainer.dashboard') }}"
       aria-current="{{ request()->routeIs('trainer.dashboard') ? 'page' : 'false' }}"
       class="{{ $linkClasses }} {{ request()->routeIs('trainer.dashboard') ? $activeClasses : $inactiveClasses }}">
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10z"/>
        </svg>
        <span class="truncate">Dashboard</span>
    </a>
</li>

<li class="pt-4">
    <p class="px-2 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Training setup</p>
    <div x-data="{ open: @js((bool) ($workshopsActive || $currentWorkshopId)) }">
        <div class="flex items-center gap-1">
            <button type="button" class="{{ $treeButtonClasses }}" @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="{{ ($sidebarInstance ?? 'trainer') }}-workshops-tree"
                    aria-label="Toggle Workshops">
                <svg class="h-3.5 w-3.5 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                </svg>
            </button>
            <a href="{{ route('trainer.workshops.index') }}"
               aria-current="{{ request()->routeIs('trainer.workshops.index') ? 'page' : 'false' }}"
               class="flex min-h-[2.25rem] min-w-0 flex-1 items-center gap-2 rounded-md px-1.5 py-1.5 text-sm font-semibold transition-colors hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600 {{ $workshopsActive ? 'text-emerald-800' : 'text-slate-700' }}">
                <svg class="h-4 w-4 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-10z"/>
                </svg>
                <span class="truncate">Workshops</span>
            </a>
        </div>

        <ul id="{{ ($sidebarInstance ?? 'trainer') }}-workshops-tree" x-show="open" x-cloak class="ml-3 border-l border-slate-200 pl-2">
            <li>
                <a href="{{ route('trainer.workshops.index') }}"
                   aria-current="{{ request()->routeIs('trainer.workshops.index') ? 'page' : 'false' }}"
                   class="{{ $linkClasses }} {{ request()->routeIs('trainer.workshops.index') ? $activeClasses : $inactiveClasses }}">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16M4 10h16M4 15h10M4 20h10"/>
                    </svg>
                    <span class="truncate">All Workshops</span>
                </a>
            </li>

            @foreach ($trainerSidebarWorkshops ?? [] as $entry)
                @php
                    $workshop = $entry['workshop'];
                    $course = $entry['course'];
                    $modules = $entry['modules'];
                    $workshopPublished = $workshop->status === 'published';
                    $workshopIsActive = (string) $currentWorkshopId === (string) $workshop->id;
                    $overviewIsActive = request()->routeIs('trainer.workshops.show')
                        && (string) $currentRouteWorkshopId === (string) $workshop->id
                        && ! in_array($section, ['participants', 'package'], true);
                    $participantsIsActive = request()->routeIs('trainer.workshops.show')
                        && (string) $currentRouteWorkshopId === (string) $workshop->id
                        && $section === 'participants';
                    $packageIsActive = request()->routeIs('trainer.workshops.show')
                        && (string) $currentRouteWorkshopId === (string) $workshop->id
                        && $section === 'package';
                    $courseIsActive = $course
                        && request()->routeIs('trainer.courses.*')
                        && (string) request()->route('id') === (string) $course->id;
                    $activeModuleId = request()->route('moduleId');
                    $moduleIsActive = request()->routeIs('trainer.modules.*')
                        && $activeModuleId
                        && $modules->contains(fn ($module) => (string) $module->id === (string) $activeModuleId);
                    $materialsIsActive = request()->routeIs('trainer.workshops.materials.index')
                        && (string) $currentRouteWorkshopId === (string) $workshop->id;
                    $workshopTreeId = ($sidebarInstance ?? 'trainer') . '-workshop-' . $workshop->id;
                @endphp
                <li x-data="{ open: @js((bool) ($workshopIsActive)) }">
                    <div class="flex items-center gap-1">
                        <button type="button" class="{{ $treeButtonClasses }}" @click="open = !open"
                                :aria-expanded="open.toString()"
                                aria-controls="{{ $workshopTreeId }}"
                                aria-label="Toggle {{ $workshop->title }}">
                            <svg class="h-3.5 w-3.5 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                            </svg>
                        </button>
                        <a href="{{ route('trainer.workshops.show', $workshop) }}"
                           aria-current="{{ $overviewIsActive ? 'page' : 'false' }}"
                           class="flex min-h-[2.25rem] min-w-0 flex-1 items-center gap-2 rounded-md px-1.5 py-1.5 text-sm font-semibold transition-colors hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600 {{ $overviewIsActive ? $activeClasses : 'text-slate-700' }}">
                            <svg class="h-4 w-4 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-10z"/>
                            </svg>
                            <span class="min-w-0 flex-1 truncate">{{ $workshop->title }}</span>
                            <span class="shrink-0 rounded px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide {{ $workshopPublished ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ ucfirst($workshop->status) }}
                            </span>
                        </a>
                    </div>

                    <ul id="{{ $workshopTreeId }}" x-show="open" x-cloak class="ml-3 border-l border-slate-200 pl-2">
                        <li>
                            <a href="{{ route('trainer.workshops.show', $workshop) }}"
                               aria-current="{{ $overviewIsActive ? 'page' : 'false' }}"
                               class="{{ $linkClasses }} {{ $overviewIsActive ? $activeClasses : $inactiveClasses }}">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-slate-400"></span>
                                <span class="truncate">Overview</span>
                            </a>
                        </li>

                        <li x-data="{ open: @js((bool) $courseIsActive) }">
                            <div class="flex items-center gap-1">
                                <button type="button" class="{{ $treeButtonClasses }}" @click="open = !open"
                                        :aria-expanded="open.toString()"
                                        aria-controls="{{ $workshopTreeId }}-courses"
                                        aria-label="Toggle courses in {{ $workshop->title }}">
                                    <svg class="h-3.5 w-3.5 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                                    </svg>
                                </button>
                                <span class="flex min-h-[2.25rem] min-w-0 flex-1 items-center gap-2 px-1.5 text-sm font-medium text-slate-600">
                                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16M4 10h16M4 15h10M4 20h10"/>
                                    </svg>
                                    <span class="truncate">Courses</span>
                                </span>
                            </div>
                            <ul id="{{ $workshopTreeId }}-courses" x-show="open" x-cloak class="ml-3 border-l border-slate-200 pl-2">
                                @if ($course)
                                    <li>
                                        <a href="{{ route('trainer.courses.show', ['id' => $course->id, 'workshop_id' => $workshop->id]) }}"
                                           aria-current="{{ $courseIsActive ? 'page' : 'false' }}"
                                           class="{{ $linkClasses }} {{ $courseIsActive ? $activeClasses : $inactiveClasses }}">
                                            <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5.5A1.5 1.5 0 0 1 5.5 4H20v15H5.5A1.5 1.5 0 0 0 4 20.5v-15zM4 17.5A1.5 1.5 0 0 1 5.5 16H20"/>
                                            </svg>
                                            <span class="truncate">{{ $course->title }}</span>
                                        </a>
                                    </li>
                                @else
                                    <li class="px-2 py-1.5 text-xs text-slate-400">No course assigned</li>
                                @endif
                            </ul>
                        </li>

                        <li x-data="{ open: @js((bool) $moduleIsActive) }">
                            <div class="flex items-center gap-1">
                                <button type="button" class="{{ $treeButtonClasses }}" @click="open = !open"
                                        :aria-expanded="open.toString()"
                                        aria-controls="{{ $workshopTreeId }}-modules"
                                        aria-label="Toggle learning modules in {{ $workshop->title }}">
                                    <svg class="h-3.5 w-3.5 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                                    </svg>
                                </button>
                                <span class="flex min-h-[2.25rem] min-w-0 flex-1 items-center gap-2 px-1.5 text-sm font-medium text-slate-600">
                                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16M4 10h16M4 15h10M4 20h10"/>
                                    </svg>
                                    <span class="truncate">Modules</span>
                                </span>
                            </div>
                            <ul id="{{ $workshopTreeId }}-modules" x-show="open" x-cloak class="ml-3 border-l border-slate-200 pl-2">
                                @forelse ($modules as $module)
                                    @php
                                        $thisModuleIsActive = request()->routeIs('trainer.modules.*')
                                            && (string) request()->route('moduleId') === (string) $module->id;
                                    @endphp
                                    <li>
                                        <a href="{{ route('trainer.modules.edit', ['courseId' => $module->course_id, 'moduleId' => $module->id, 'workshop_id' => $workshop->id]) }}"
                                           aria-current="{{ $thisModuleIsActive ? 'page' : 'false' }}"
                                           class="{{ $linkClasses }} {{ $thisModuleIsActive ? $activeClasses : $inactiveClasses }}">
                                            <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4.5A1.5 1.5 0 0 1 6.5 3H20v16H6.5A1.5 1.5 0 0 0 5 20.5v-16zM5 17.5A1.5 1.5 0 0 1 6.5 16H20"/>
                                            </svg>
                                            <span class="truncate">{{ $module->title }}</span>
                                        </a>
                                    </li>
                                @empty
                                    <li class="px-2 py-1.5 text-xs text-slate-400">No modules assigned</li>
                                @endforelse
                            </ul>
                        </li>

                        <li>
                            <a href="{{ route('trainer.workshops.materials.index', $workshop) }}"
                               aria-current="{{ $materialsIsActive ? 'page' : 'false' }}"
                               class="{{ $linkClasses }} {{ $materialsIsActive ? $activeClasses : $inactiveClasses }}">
                                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3.75h8.25L19.5 9v11.25H6V3.75zM14 4v5h5M9 13h7M9 16.5h7"/>
                                </svg>
                                <span class="truncate">Materials</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('trainer.workshops.assessment.edit', $workshop) }}"
                               aria-current="{{ request()->routeIs('trainer.workshops.assessment.*') && (string) $currentRouteWorkshopId === (string) $workshop->id ? 'page' : 'false' }}"
                               class="{{ $linkClasses }} {{ request()->routeIs('trainer.workshops.assessment.*') && (string) $currentRouteWorkshopId === (string) $workshop->id ? $activeClasses : $inactiveClasses }}">
                                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 4h8M8 8h8M8 12h8m-8 4h5M5 3h14v18H5V3z"/>
                                </svg>
                                <span class="truncate">Final Assessment</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'participants']) }}#participants"
                               aria-current="{{ $participantsIsActive ? 'page' : 'false' }}"
                               class="{{ $linkClasses }} {{ $participantsIsActive ? $activeClasses : $inactiveClasses }}">
                                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm7-3a4 4 0 0 1 0 8m5 5v-2a4 4 0 0 0-3-3.87"/>
                                </svg>
                                <span class="truncate">Participants</span>
                            </a>
                        </li>
                    </ul>
                </li>
            @endforeach
        </ul>
    </div>
</li>

<li class="pt-4" x-data="{ open: @js((bool) ($implementationsActive || $classroomPackagesActive)) }">
    <p class="px-2 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Classroom implementation</p>
    <div class="flex items-center gap-1">
        <button type="button" class="{{ $treeButtonClasses }}" @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="{{ ($sidebarInstance ?? 'trainer') }}-implementation-tree"
                aria-label="Toggle Classroom Implementation">
            <svg class="h-3.5 w-3.5 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
            </svg>
        </button>
        <span class="flex min-h-[2.25rem] min-w-0 flex-1 items-center gap-2 px-1.5 text-sm font-semibold text-slate-700">
            <svg class="h-4 w-4 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-10z"/>
            </svg>
            <span class="truncate">Classroom Implementation</span>
        </span>
    </div>
    <ul id="{{ ($sidebarInstance ?? 'trainer') }}-implementation-tree" x-show="open" x-cloak class="ml-3 border-l border-slate-200 pl-2">
        <li x-data="{ open: @js((bool) $classroomPackagesActive) }">
            <div class="flex items-center gap-1">
                <button type="button" class="{{ $treeButtonClasses }}" @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="{{ ($sidebarInstance ?? 'trainer') }}-packages-tree"
                        aria-label="Toggle Classroom Implementation Packages">
                    <svg class="h-3.5 w-3.5 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
                    </svg>
                </button>
                <span class="flex min-h-[2.25rem] min-w-0 flex-1 items-center gap-2 px-1.5 text-sm font-medium text-slate-600">
                    <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16M4 10h16M4 15h10M4 20h10"/>
                    </svg>
                    <span class="truncate">Classroom Implementation Packages</span>
                </span>
            </div>
            <ul id="{{ ($sidebarInstance ?? 'trainer') }}-packages-tree" x-show="open" x-cloak class="ml-3 border-l border-slate-200 pl-2">
                @foreach ($trainerSidebarWorkshops ?? [] as $entry)
                    @php
                        $workshop = $entry['workshop'];
                        $packageIsActive = request()->routeIs('trainer.workshops.show')
                            && (string) $currentRouteWorkshopId === (string) $workshop->id
                            && $section === 'package';
                    @endphp
                    <li>
                        <a href="{{ route('trainer.workshops.show', ['workshop' => $workshop, 'section' => 'package']) }}#classroom-package"
                           aria-current="{{ $packageIsActive ? 'page' : 'false' }}"
                           class="{{ $linkClasses }} {{ $packageIsActive ? $activeClasses : $inactiveClasses }}">
                            <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-10z"/>
                            </svg>
                            <span class="truncate">{{ $workshop->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
        <li>
            <a href="{{ route('trainer.implementations.index') }}"
               aria-current="{{ $implementationsActive ? 'page' : 'false' }}"
               class="{{ $linkClasses }} {{ $implementationsActive ? $activeClasses : $inactiveClasses }}">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 9h.01M15 9h.01"/>
                </svg>
                <span class="truncate">Classroom Implementation Monitoring</span>
            </a>
        </li>
    </ul>
</li>

<li class="pt-4" x-data="{ open: @js((bool) ($progressActive || $reportsActive || $certificatesActive)) }">
    <p class="px-2 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Monitoring and reports</p>
    <div class="flex items-center gap-1">
        <button type="button" class="{{ $treeButtonClasses }}" @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="{{ ($sidebarInstance ?? 'trainer') }}-monitoring-tree"
                aria-label="Toggle Monitoring and Reports">
            <svg class="h-3.5 w-3.5 transition-transform" :class="open ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
            </svg>
        </button>
        <span class="flex min-h-[2.25rem] min-w-0 flex-1 items-center gap-2 px-1.5 text-sm font-semibold text-slate-700">
            <svg class="h-4 w-4 shrink-0 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7.5A1.5 1.5 0 0 1 4.5 6H10l2 2h7.5A1.5 1.5 0 0 1 21 9.5v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 17.5v-10z"/>
            </svg>
            <span class="truncate">Monitoring and Reports</span>
        </span>
    </div>
    <ul id="{{ ($sidebarInstance ?? 'trainer') }}-monitoring-tree" x-show="open" x-cloak class="ml-3 border-l border-slate-200 pl-2">
        <li>
            <a href="{{ route('trainer.reports.show', 'progress') }}"
               aria-current="{{ $progressActive ? 'page' : 'false' }}"
               class="{{ $linkClasses }} {{ $progressActive ? $activeClasses : $inactiveClasses }}">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/>
                </svg>
                <span class="truncate">Teacher Training Progress</span>
            </a>
        </li>
        <li>
            <a href="{{ route('trainer.reports.show', 'assessments') }}"
               aria-current="{{ request()->routeIs('trainer.reports.show') && request()->route('type') === 'assessments' ? 'page' : 'false' }}"
               class="{{ $linkClasses }} {{ request()->routeIs('trainer.reports.show') && request()->route('type') === 'assessments' ? $activeClasses : $inactiveClasses }}">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 4h8M8 8h8M8 12h8m-8 4h5M5 3h14v18H5V3z"/>
                </svg>
                <span class="truncate">Teacher Assessment Results</span>
            </a>
        </li>
        <li>
            <a href="{{ route('trainer.certificates.pending') }}"
               aria-current="{{ $certificatesActive ? 'page' : 'false' }}"
               class="{{ $linkClasses }} {{ $certificatesActive ? $activeClasses : $inactiveClasses }}">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4m5 2a8 8 0 1 1-16 0 8 8 0 0 1 16 0z"/>
                </svg>
                <span class="truncate">Teacher Certifications</span>
            </a>
        </li>
        <li>
            <a href="{{ route('trainer.reports') }}"
               aria-current="{{ request()->routeIs('trainer.reports') ? 'page' : 'false' }}"
               class="{{ $linkClasses }} {{ request()->routeIs('trainer.reports') ? $activeClasses : $inactiveClasses }}">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 20V10m7 10V4m7 16v-7"/>
                </svg>
                <span class="truncate">DRR Trainer Reports</span>
            </a>
        </li>
    </ul>
</li>

<li class="pt-4">
    <a href="{{ route('profile.edit') }}"
       aria-current="{{ request()->routeIs('profile.*') ? 'page' : 'false' }}"
       class="{{ $linkClasses }} {{ request()->routeIs('profile.*') ? $activeClasses : $inactiveClasses }}">
        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 20a6 6 0 0 0-12 0m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
        </svg>
        <span class="truncate">My Profile</span>
    </a>
</li>
