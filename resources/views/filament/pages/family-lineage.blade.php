<x-filament-panels::page>
    @php
        $viewData       = $this->getViewData();
        $byGeneration   = $viewData['byGeneration'];
        $totalMembers   = $viewData['totalMembers'];
        $livingMembers  = $viewData['livingMembers'];
        $totalPartnerships = $viewData['totalPartnerships'];
        $maxGen         = $viewData['maxGen'];

        // Generation-tier color map
        $tierPalette = [
            1 => ['dot' => '#8b5cf6', 'label' => 'Root Ancestors',        'badge' => 'background:rgba(139,92,246,.12);color:#c4b5fd;border:1px solid rgba(139,92,246,.25);',  'card' => 'border-color:rgba(139,92,246,.18);'],
            2 => ['dot' => '#6366f1', 'label' => 'Grandparents',          'badge' => 'background:rgba(99,102,241,.12);color:#a5b4fc;border:1px solid rgba(99,102,241,.25);',  'card' => 'border-color:rgba(99,102,241,.18);'],
            3 => ['dot' => '#10b981', 'label' => 'Parents',               'badge' => 'background:rgba(16,185,129,.12);color:#6ee7b7;border:1px solid rgba(16,185,129,.25);',  'card' => 'border-color:rgba(16,185,129,.18);'],
            4 => ['dot' => '#06b6d4', 'label' => 'Children',              'badge' => 'background:rgba(6,182,212,.12);color:#67e8f9;border:1px solid rgba(6,182,212,.25);',    'card' => 'border-color:rgba(6,182,212,.18);'],
        ];
        $defaultTier = ['dot' => '#94a3b8', 'label' => 'Extended',  'badge' => 'background:rgba(148,163,184,.10);color:#cbd5e1;border:1px solid rgba(148,163,184,.20);', 'card' => 'border-color:rgba(148,163,184,.15);'];

        // Status icon + color (partners)
        $statusStyle = [
            'married'    => ['icon' => '💍', 'color' => '#34d399'],
            'fiance'     => ['icon' => '💎', 'color' => '#60a5fa'],
            'girlfriend' => ['icon' => '❤️', 'color' => '#f472b6'],
            'co-parent'  => ['icon' => '👶', 'color' => '#fbbf24'],
            'partnered'  => ['icon' => '🤝', 'color' => '#818cf8'],
            'divorced'   => ['icon' => '💔', 'color' => '#fb7185'],
            'widowed'    => ['icon' => '🕊️', 'color' => '#94a3b8'],
            'partner'    => ['icon' => '🔗', 'color' => '#fbbf24'],
        ];

        // Role → badge style
        function roleStyle(string $role): string {
            if (str_contains($role, 'Great-Grand'))  return 'background:rgba(139,92,246,.1);color:#c4b5fd;border:1px solid rgba(139,92,246,.22);';
            if (str_contains($role, 'Grandparent') || str_contains($role, 'Grandpa') || str_contains($role, 'Grandma'))
                return 'background:rgba(99,102,241,.1);color:#a5b4fc;border:1px solid rgba(99,102,241,.22);';
            if (str_contains($role, 'Parent') || str_contains($role, 'Dad') || str_contains($role, 'Mom'))
                return 'background:rgba(16,185,129,.1);color:#6ee7b7;border:1px solid rgba(16,185,129,.22);';
            return 'background:rgba(6,182,212,.1);color:#67e8f9;border:1px solid rgba(6,182,212,.22);';
        }
    @endphp

    {{-- ══════════ STATS STRIP ══════════ --}}
    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px;">
        <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:600;background:rgba(30,41,59,.6);border:1px solid rgba(51,65,85,.3);color:#e2e8f0;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
            {{ $totalMembers }} members
        </span>
        <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:600;background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.2);color:#6ee7b7;">
            <svg width="10" height="10" viewBox="0 0 10 10"><circle cx="5" cy="5" r="5" fill="#34d399"/></svg>
            {{ $livingMembers }} living
        </span>
        <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:600;background:rgba(248,113,113,.08);border:1px solid rgba(248,113,113,.2);color:#fca5a5;">
            <svg width="10" height="10" viewBox="0 0 10 10"><circle cx="5" cy="5" r="5" fill="#64748b"/></svg>
            {{ $totalMembers - $livingMembers }} deceased
        </span>
        <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:600;background:rgba(244,114,182,.08);border:1px solid rgba(244,114,182,.2);color:#f9a8d4;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#f472b6" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
            {{ $totalPartnerships }} partnerships
        </span>
        <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:8px;font-size:11px;font-weight:600;background:rgba(251,191,36,.08);border:1px solid rgba(251,191,36,.2);color:#fcd34d;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fbbf24" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
            {{ $maxGen }} generations
        </span>
    </div>

    {{-- ══════════ SEARCH BAR ══════════ --}}
    <div style="display:flex;gap:8px;margin-bottom:20px;">
        <div style="position:relative;flex:1;">
            <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);pointer-events:none;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            <input
                wire:model.live.debounce.300ms="search"
                type="text"
                placeholder="Search by name…"
                style="width:100%;padding:7px 12px 7px 32px;background:rgba(30,41,59,.5);border:1px solid rgba(51,65,85,.3);border-radius:10px;font-size:12px;color:#e2e8f0;outline:none;transition:border-color .15s;"
                onfocus="this.style.borderColor='rgba(99,102,241,.5)'" onblur="this.style.borderColor='rgba(51,65,85,.3)'"
            >
        </div>
        <select
            wire:model.live="filterGender"
            style="padding:7px 10px;background:rgba(30,41,59,.5);border:1px solid rgba(51,65,85,.3);border-radius:10px;font-size:12px;color:#cbd5e1;outline:none;cursor:pointer;"
        >
            <option value="">All Genders</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
        </select>
    </div>

    {{-- ══════════ GENERATION TIERS ══════════ --}}
    @forelse ($byGeneration as $level => $members)
        @php $t = $tierPalette[$level] ?? $defaultTier; @endphp

        <div style="margin-bottom:24px;">
            {{-- Tier header --}}
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
                <span style="width:8px;height:8px;border-radius:50%;background:{{ $t['dot'] }};flex-shrink:0;box-shadow:0 0 6px {{ $t['dot'] }}44;"></span>
                <span style="{{ $t['badge'] }}padding:3px 10px;border-radius:6px;font-size:10px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;">
                    Generation {{ $level }}
                </span>
                <span style="font-size:11px;color:#64748b;font-weight:500;">{{ $t['label'] }} · {{ $members->count() }} {{ Str::plural('member', $members->count()) }}</span>
                <div style="flex:1;height:1px;background:linear-gradient(90deg,rgba(51,65,85,.3),transparent);"></div>
            </div>

            {{-- Cards grid --}}
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px;">
                @foreach ($members as $m)
                    @php
                        $spousesList = $m->spouses;
                        $childList   = $m->children;
                        $parentList  = $m->parents;
                        $isLiving    = is_null($m->death_date);
                        $age         = $m->birth_date ? (int) $m->birth_date->age : null;
                    @endphp

                    <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);{{ $t['card'] }}border-radius:14px;padding:14px;transition:all .2s ease;cursor:default;"
                         onmouseenter="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.25)';this.style.borderColor='rgba(99,102,241,.3)';"
                         onmouseleave="this.style.transform='';this.style.boxShadow='';this.style.borderColor='';">

                        {{-- Header: avatar + name + living --}}
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                            <img src="{{ $m->avatar_url }}" alt="" style="width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0;box-shadow:0 2px 8px rgba(0,0,0,.3);">
                            <div style="flex:1;min-width:0;">
                                <div style="display:flex;align-items:center;gap:6px;">
                                    <span style="font-size:13px;font-weight:700;color:#f1f5f9;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $m->full_name }}</span>
                                    <span style="width:6px;height:6px;border-radius:50%;flex-shrink:0;background:{{ $isLiving ? '#34d399' : '#475569' }};{{ $isLiving ? 'box-shadow:0 0 4px #34d39966;' : '' }}" title="{{ $isLiving ? 'Living' : 'Deceased' }}"></span>
                                </div>
                                <span style="{{ roleStyle($m->dynamic_role) }}display:inline-block;padding:1px 7px;border-radius:5px;font-size:9px;font-weight:600;letter-spacing:.02em;margin-top:2px;">
                                    {{ $m->dynamic_role }}
                                </span>
                            </div>
                        </div>

                        {{-- Meta row: gender + age --}}
                        <div style="display:flex;gap:8px;font-size:10px;color:#94a3b8;margin-bottom:8px;align-items:center;">
                            @if($m->gender === 'male')
                                <span style="display:inline-flex;align-items:center;gap:3px;color:#818cf8;">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="10" cy="14" r="5"/><path d="M19 5l-5.4 5.4M19 5h-5M19 5v5"/></svg> Male
                                </span>
                            @elseif($m->gender === 'female')
                                <span style="display:inline-flex;align-items:center;gap:3px;color:#f472b6;">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="8" r="5"/><path d="M12 13v8M9 18h6"/></svg> Female
                                </span>
                            @else
                                <span style="display:inline-flex;align-items:center;gap:3px;color:#a78bfa;">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9"/></svg> Other
                                </span>
                            @endif
                            @if($age !== null)
                                @if($isLiving)
                                    <span>· Age {{ $age }}</span>
                                @else
                                    <span>· {{ $m->birth_year ?? '?' }}–{{ $m->death_year ?? '?' }}</span>
                                @endif
                            @endif
                            @if($m->maiden_name)
                                <span style="font-style:italic;">· née {{ $m->maiden_name }}</span>
                            @endif
                        </div>

                        {{-- Relationships --}}
                        @if($parentList->count() || $spousesList->count() || $childList->count())
                            <div style="border-top:1px solid rgba(51,65,85,.2);padding-top:8px;display:flex;flex-direction:column;gap:5px;">

                                @if($parentList->count())
                                    <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:#94a3b8;">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" style="flex-shrink:0;"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
                                        <span style="color:#cbd5e1;font-weight:500;">{{ $parentList->pluck('first_name')->join(' & ') }}</span>
                                    </div>
                                @endif

                                @if($spousesList->count())
                                    @foreach($spousesList as $sp)
                                        @php $ss = $statusStyle[$sp['status']] ?? ['icon' => '🔗', 'color' => '#94a3b8']; @endphp
                                        <div style="display:flex;align-items:center;gap:5px;font-size:10px;">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="{{ $ss['color'] }}" stroke-width="2" style="flex-shrink:0;"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                                            <span style="color:#e2e8f0;font-weight:500;">{{ $sp['member']->first_name }}</span>
                                            <span style="padding:1px 5px;border-radius:4px;font-size:9px;font-weight:600;background:{{ $ss['color'] }}18;color:{{ $ss['color'] }};border:1px solid {{ $ss['color'] }}30;">
                                                {{ $ss['icon'] }} {{ ucfirst($sp['status']) }}
                                            </span>
                                        </div>
                                    @endforeach
                                @endif

                                @if($childList->count())
                                    <div style="display:flex;align-items:center;gap:5px;font-size:10px;color:#94a3b8;">
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2" style="flex-shrink:0;"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
                                        <span style="color:#cbd5e1;font-weight:500;">{{ $childList->count() }} {{ Str::plural('child', $childList->count()) }}</span>
                                        <span style="color:#64748b;">{{ $childList->take(3)->pluck('first_name')->join(', ') }}{{ $childList->count() > 3 ? '…' : '' }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Generation connector --}}
        @if (!$loop->last)
            <div style="display:flex;flex-direction:column;align-items:center;gap:2px;margin:4px 0 12px;">
                <div style="width:1px;height:16px;background:linear-gradient(to bottom,rgba(99,102,241,.3),rgba(99,102,241,.08));"></div>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="rgba(99,102,241,.35)" stroke-width="2"><path d="M6 9l6 6 6-6"/></svg>
                <div style="width:1px;height:16px;background:linear-gradient(to bottom,rgba(99,102,241,.08),rgba(99,102,241,.3));"></div>
            </div>
        @endif
    @empty
        <div style="text-align:center;padding:60px 20px;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="1.5" style="margin:0 auto 12px;display:block;">
                <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>
            </svg>
            <p style="font-size:14px;font-weight:600;color:#64748b;">No members found</p>
            <p style="font-size:12px;color:#475569;margin-top:4px;">Try adjusting your search or filter.</p>
        </div>
    @endforelse
</x-filament-panels::page>
