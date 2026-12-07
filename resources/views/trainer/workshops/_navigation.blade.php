@php
    $workspaceUrl = route('trainer.workshops.show', $workshop);
    $tabs = [
        [
            'label' => 'Overview',
            'href' => $workspaceUrl,
            'active' => $activeTab === 'overview',
        ],
        [
            'label' => 'Course & modules',
            'href' => $workspaceUrl.'?section=course#course-content',
            'active' => $activeTab === 'course',
        ],
        [
            'label' => 'Classroom package',
            'href' => $workspaceUrl.'?section=package#classroom-package',
            'active' => $activeTab === 'package',
        ],
        [
            'label' => 'Participants',
            'href' => $workspaceUrl.'?section=participants#participants',
            'active' => $activeTab === 'participants',
        ],
        [
            'label' => 'Final assessment',
            'href' => route('trainer.workshops.assessment.edit', $workshop),
            'active' => $activeTab === 'assessment',
        ],
        [
            'label' => 'Progress',
            'href' => route('trainer.workshops.progress', $workshop),
            'active' => $activeTab === 'progress',
        ],
    ];
@endphp

<nav aria-label="Workshop sections" class="sticky top-16 z-20 border-b border-slate-200/80 bg-white/95 backdrop-blur lg:top-20">
    <div class="bready-page-shell overflow-x-auto">
        <div class="flex min-w-max gap-1 py-2">
            @foreach ($tabs as $tab)
                <a href="{{ $tab['href'] }}"
                   aria-current="{{ $tab['active'] ? 'page' : 'false' }}"
                   class="rounded-lg px-3.5 py-2 text-sm font-semibold transition-colors sm:px-4 {{ $tab['active'] ? 'bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-100' : 'text-slate-500 hover:bg-slate-100 hover:text-slate-900' }}">
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</nav>
