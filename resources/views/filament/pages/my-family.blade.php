<x-filament-panels::page>
    @php
        $viewData = $this->getViewData();
        $member   = $viewData['member'];
        $spouses  = $viewData['spouses'];
        $children = $viewData['children'];
        $parents  = $viewData['parents'];
        $canAdd   = $viewData['canAddChild'];
        $user     = $viewData['user'];

        $statusStyle = [
            'married'    => ['icon' => '💍', 'label' => 'Married',   'color' => '#34d399'],
            'fiance'     => ['icon' => '💎', 'label' => 'Fiancé',    'color' => '#60a5fa'],
            'girlfriend' => ['icon' => '❤️', 'label' => 'Partner',   'color' => '#f472b6'],
            'co-parent'  => ['icon' => '👶', 'label' => 'Co-Parent', 'color' => '#fbbf24'],
            'partnered'  => ['icon' => '🤝', 'label' => 'Partnered', 'color' => '#818cf8'],
            'divorced'   => ['icon' => '💔', 'label' => 'Divorced',  'color' => '#fb7185'],
            'widowed'    => ['icon' => '🕊️', 'label' => 'Widowed',   'color' => '#94a3b8'],
            'partner'    => ['icon' => '🔗', 'label' => 'Co-Parent', 'color' => '#fbbf24'],
        ];

        // Role badge color
        function myFamilyRoleStyle(string $role): string {
            if (str_contains($role, 'Great-Grand'))  return 'background:rgba(139,92,246,.1);color:#c4b5fd;border:1px solid rgba(139,92,246,.22);';
            if (str_contains($role, 'Grandparent') || str_contains($role, 'Grandpa') || str_contains($role, 'Grandma'))
                return 'background:rgba(99,102,241,.1);color:#a5b4fc;border:1px solid rgba(99,102,241,.22);';
            if (str_contains($role, 'Parent') || str_contains($role, 'Dad') || str_contains($role, 'Mom'))
                return 'background:rgba(16,185,129,.1);color:#6ee7b7;border:1px solid rgba(16,185,129,.22);';
            return 'background:rgba(6,182,212,.1);color:#67e8f9;border:1px solid rgba(6,182,212,.22);';
        }
    @endphp

    @if (!$member)
        {{-- No profile linked --}}
        <div style="text-align:center;padding:60px 20px;">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="1.5" style="margin:0 auto 12px;display:block;opacity:.6;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
            <p style="font-size:14px;font-weight:600;color:#e2e8f0;">Not linked to a family profile</p>
            <p style="font-size:12px;color:#64748b;margin-top:4px;">Ask an administrator to connect your account to a family member record.</p>
        </div>
    @else
        {{-- ══════════ HERO PROFILE CARD ══════════ --}}
        <div style="background:rgba(30,41,59,.5);border:1px solid rgba(51,65,85,.3);border-radius:16px;padding:20px;margin-bottom:20px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);">
            <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
                {{-- Large avatar --}}
                <img src="{{ $member->avatar_url }}" alt="{{ $member->full_name }}"
                     style="width:72px;height:72px;border-radius:50%;object-fit:cover;box-shadow:0 4px 16px rgba(0,0,0,.4);flex-shrink:0;">

                <div style="flex:1;min-width:200px;">
                    {{-- Name --}}
                    <h2 style="font-size:20px;font-weight:800;color:#f8fafc;margin:0 0 4px;letter-spacing:-0.01em;">{{ $member->full_name }}</h2>

                    {{-- Role badge --}}
                    <span style="{{ myFamilyRoleStyle($member->dynamic_role) }}display:inline-block;padding:2px 10px;border-radius:6px;font-size:10px;font-weight:700;letter-spacing:.03em;">
                        {{ $member->dynamic_role }}
                    </span>

                    {{-- Meta pills --}}
                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;font-size:11px;color:#94a3b8;">
                        @if($member->gender === 'male')
                            <span style="display:inline-flex;align-items:center;gap:3px;color:#818cf8;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="10" cy="14" r="5"/><path d="M19 5l-5.4 5.4M19 5h-5M19 5v5"/></svg> Male
                            </span>
                        @elseif($member->gender === 'female')
                            <span style="display:inline-flex;align-items:center;gap:3px;color:#f472b6;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="8" r="5"/><path d="M12 13v8M9 18h6"/></svg> Female
                            </span>
                        @else
                            <span style="display:inline-flex;align-items:center;gap:3px;color:#a78bfa;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="9"/></svg> Other
                            </span>
                        @endif
                        @if($member->birth_date)
                            <span style="display:inline-flex;align-items:center;gap:3px;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                Born {{ $member->birth_date->format('M Y') }}
                            </span>
                        @endif
                        <span style="display:inline-flex;align-items:center;gap:3px;">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                            Generation {{ $member->generation_level }}
                        </span>
                        @if($member->descendant_count > 0)
                            <span style="display:inline-flex;align-items:center;gap:3px;">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                                {{ $member->descendant_count }} descendants
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            @if($member->bio)
                <p style="margin-top:14px;padding-top:12px;border-top:1px solid rgba(51,65,85,.2);font-size:12px;color:#94a3b8;line-height:1.6;">{{ $member->bio }}</p>
            @endif
        </div>

        {{-- ══════════ RELATIONSHIP GRID ══════════ --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px;margin-bottom:20px;">

            {{-- ── Parents Card ── --}}
            <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:16px;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
                    <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;">Parents</span>
                    <span style="margin-left:auto;padding:1px 7px;border-radius:10px;font-size:10px;font-weight:700;background:rgba(99,102,241,.1);color:#a5b4fc;border:1px solid rgba(99,102,241,.2);">{{ $parents->count() }}</span>
                </div>
                @forelse ($parents as $parent)
                    <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:10px;margin-bottom:{{ $loop->last ? '0' : '6px' }};background:rgba(15,23,42,.4);transition:background .15s;"
                         onmouseenter="this.style.background='rgba(99,102,241,.08)'" onmouseleave="this.style.background='rgba(15,23,42,.4)'">
                        <img src="{{ $parent->avatar_url }}" alt="" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                        <div style="flex:1;min-width:0;">
                            <p style="font-size:12px;font-weight:600;color:#e2e8f0;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $parent->full_name }}</p>
                            <p style="font-size:10px;color:#64748b;margin:0;">{{ $parent->dynamic_role }}</p>
                        </div>
                    </div>
                @empty
                    <p style="font-size:11px;color:#475569;font-style:italic;margin:0;">No parents linked</p>
                @endforelse
            </div>

            {{-- ── Partners Card ── --}}
            <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:16px;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#f472b6" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                    <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;">Partners</span>
                    <span style="margin-left:auto;padding:1px 7px;border-radius:10px;font-size:10px;font-weight:700;background:rgba(244,114,182,.1);color:#f9a8d4;border:1px solid rgba(244,114,182,.2);">{{ $spouses->count() }}</span>
                </div>
                @forelse ($spouses as $sp)
                    @php $ss = $statusStyle[$sp['status']] ?? ['icon' => '🔗', 'label' => ucfirst($sp['status']), 'color' => '#94a3b8']; @endphp
                    <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:10px;margin-bottom:{{ $loop->last ? '0' : '6px' }};background:rgba(15,23,42,.4);transition:background .15s;"
                         onmouseenter="this.style.background='rgba(244,114,182,.06)'" onmouseleave="this.style.background='rgba(15,23,42,.4)'">
                        <img src="{{ $sp['member']->avatar_url }}" alt="" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                        <div style="flex:1;min-width:0;">
                            <p style="font-size:12px;font-weight:600;color:#e2e8f0;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $sp['member']->full_name }}</p>
                            @if($sp['marriage_date'])
                                <p style="font-size:10px;color:#64748b;margin:0;">Since {{ \Carbon\Carbon::parse($sp['marriage_date'])->format('Y') }}</p>
                            @endif
                        </div>
                        <span style="flex-shrink:0;padding:2px 7px;border-radius:5px;font-size:9px;font-weight:600;background:{{ $ss['color'] }}14;color:{{ $ss['color'] }};border:1px solid {{ $ss['color'] }}28;">
                            {{ $ss['icon'] }} {{ $ss['label'] }}
                        </span>
                    </div>
                @empty
                    <p style="font-size:11px;color:#475569;font-style:italic;margin:0;">No partners yet</p>
                @endforelse
            </div>

            {{-- ── Children Card ── --}}
            <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:16px;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22d3ee" stroke-width="2"><path d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                    <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;">Children</span>
                    <span style="margin-left:auto;padding:1px 7px;border-radius:10px;font-size:10px;font-weight:700;background:rgba(34,211,238,.1);color:#67e8f9;border:1px solid rgba(34,211,238,.2);">{{ $children->count() }}</span>
                </div>
                @forelse ($children as $child)
                    <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:10px;margin-bottom:{{ $loop->last ? '0' : '6px' }};background:rgba(15,23,42,.4);transition:background .15s;"
                         onmouseenter="this.style.background='rgba(34,211,238,.06)'" onmouseleave="this.style.background='rgba(15,23,42,.4)'">
                        <img src="{{ $child->avatar_url }}" alt="" style="width:34px;height:34px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                        <div style="flex:1;min-width:0;">
                            <p style="font-size:12px;font-weight:600;color:#e2e8f0;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $child->full_name }}</p>
                            <p style="font-size:10px;color:#64748b;margin:0;">{{ $child->dynamic_role }}</p>
                        </div>
                        @if($child->user)
                            <span style="padding:1px 6px;border-radius:4px;font-size:9px;font-weight:600;background:rgba(16,185,129,.1);color:#6ee7b7;border:1px solid rgba(16,185,129,.2);">Has Account</span>
                        @endif
                    </div>
                @empty
                    <p style="font-size:11px;color:#475569;font-style:italic;margin:0;">No children yet</p>
                @endforelse
            </div>
        </div>

        {{-- ══════════ ADD FORMS ══════════ --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:14px;">
            {{-- Add Partner --}}
            <div>
                <form wire:submit="addSpouse">
                    {{ $this->spouseForm }}
                    <div style="margin-top:12px;">
                        <x-filament::button type="submit" color="danger" icon="heroicon-o-heart" size="sm">
                            Add Partner
                        </x-filament::button>
                    </div>
                </form>
            </div>

            {{-- Add Child --}}
            <div>
                @if ($canAdd)
                    <form wire:submit="addOffspring">
                        {{ $this->offspringForm }}
                        <div style="margin-top:12px;">
                            <x-filament::button type="submit" color="primary" icon="heroicon-o-user-plus" size="sm">
                                Add Child
                            </x-filament::button>
                        </div>
                    </form>
                @else
                    <div style="padding:14px;border-radius:12px;background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.15);font-size:12px;color:#fcd34d;">
                        <strong>Max depth reached.</strong> Generation {{ $user->generation_level }} members cannot add further offspring.
                    </div>
                @endif
            </div>
        </div>
    @endif
</x-filament-panels::page>
