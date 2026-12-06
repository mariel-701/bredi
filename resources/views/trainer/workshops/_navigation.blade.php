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

<nav aria-label="Workshop sections" class="border-b border-slate-200 bg-white">
    <div class="overflow-x-auto px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-max gap-1">
            @foreach ($tabs as $tab)
                <a href="{{ $tab['href'] }}"
                   aria-current="{{ $tab['active'] ? 'page' : 'false' }}"
                   class="border-b-2 px-3 py-3 text-sm font-semibold transition-colors sm:px-4 {{ $tab['active'] ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-800' }}">
                    {{ $tab['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</nav>
