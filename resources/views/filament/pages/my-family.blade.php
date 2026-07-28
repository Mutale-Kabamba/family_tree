<x-filament-panels::page>
    @php
        $viewData             = $this->getViewData();
        $user                 = $viewData['user'];
        $member               = $viewData['member'];
        $spouses              = $viewData['spouses'];
        $children             = $viewData['children'];
        $parents              = $viewData['parents'];
        $canAdd               = $viewData['canAddChild'];
        $totalMembers         = $viewData['totalMembers'];
        $livingMembers        = $viewData['livingMembers'];
        $totalGenerations     = $viewData['totalGenerations'];
        $totalPartnerships    = $viewData['totalPartnerships'];
        $myChildrenCount      = $viewData['myChildrenCount'];
        $myDescendants        = $viewData['myDescendants'];
        $mySpousesCount       = $viewData['mySpousesCount'];
        $provisionedCount     = $viewData['provisionedCount'];
        $createdOffspring     = $viewData['createdOffspring'];
        $allUsers             = $viewData['allUsers'];

        $userLevel            = $user ? $user->generation_level : 1;
        $nextLevel            = min(4, $userLevel + 1);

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

        function roleBadgeStyle(string $role): string {
            if (str_contains($role, 'Great-Grand'))  return 'background:rgba(139,92,246,.12);color:#c4b5fd;border:1px solid rgba(139,92,246,.25);';
            if (str_contains($role, 'Grandparent') || str_contains($role, 'Grandpa') || str_contains($role, 'Grandma'))
                return 'background:rgba(99,102,241,.12);color:#a5b4fc;border:1px solid rgba(99,102,241,.25);';
            if (str_contains($role, 'Parent') || str_contains($role, 'Dad') || str_contains($role, 'Mom'))
                return 'background:rgba(16,185,129,.12);color:#6ee7b7;border:1px solid rgba(16,185,129,.25);';
            return 'background:rgba(6,182,212,.12);color:#67e8f9;border:1px solid rgba(6,182,212,.25);';
        }
    @endphp

    @if (!$member && !$user)
        <div style="text-align:center;padding:60px 20px;">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.5" style="margin:0 auto 12px;display:block;"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
            <p style="font-size:14px;font-weight:600;color:#94a3b8;">No active user profile found.</p>
        </div>
    @else
        {{-- ════════════ TOP HERO BANNER ════════════ --}}
        <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:16px;padding:18px 20px;margin-bottom:20px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
            <div style="display:flex;align-items:center;gap:14px;">
                <img
                    src="{{ $member ? $member->avatar_url : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                    alt="{{ $member ? $member->full_name : $user->name }}"
                    style="width:56px;height:56px;border-radius:50%;object-fit:cover;flex-shrink:0;box-shadow:0 4px 16px rgba(0,0,0,.35);"
                >
                <div>
                    <h2 style="font-size:18px;font-weight:800;color:#f8fafc;margin:0 0 2px;letter-spacing:-0.01em;">
                        {{ $member ? $member->full_name : $user->name }}
                    </h2>
                    <span style="font-family:monospace;font-size:11px;color:#34d399;font-weight:600;">
                        {{ $user->email }}
                    </span>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:12px;">
                <a href="/" target="_blank" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:12px;font-size:11px;font-weight:700;background:rgba(16,185,129,.15);color:#34d399;border:1px solid rgba(16,185,129,.3);text-decoration:none;transition:all .15s ease;" onmouseenter="this.style.background='rgba(16,185,129,.25)'" onmouseleave="this.style.background='rgba(16,185,129,.15)'">
                    🌐 View Public Tree →
                </a>

                <div style="{{ roleBadgeStyle($member ? $member->dynamic_role : ($user->generation_role_name ?? 'Member')) }}padding:8px 16px;border-radius:12px;text-align:right;">
                    <p style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;opacity:.8;margin:0;">Generational Role</p>
                    <p style="font-size:13px;font-weight:700;margin:2px 0 0;">
                        {{ $member ? $member->dynamic_role : ($user->generation_role_name ?? 'Member') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- ════════════ 1. FAMILY LINEAGE STATISTICS ════════════ --}}
        <div style="margin-bottom:20px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                    <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#34d399;">1. Family Lineage Statistics</span>
                </div>
                <a href="/admin/family-lineage-page" style="font-size:11px;font-weight:600;color:#34d399;text-decoration:none;" onmouseenter="this.style.textDecoration='underline'" onmouseleave="this.style.textDecoration='none'">
                    View Visual Tree →
                </a>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;">
                {{-- Total Members --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:12px 14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8;">Total Members</span>
                        <div style="width:26px;height:26px;border-radius:7px;background:rgba(16,185,129,.12);color:#34d399;display:flex;align-items:center;justify-content:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:900;color:#f8fafc;line-height:1;">{{ $totalMembers }}</span>
                    <p style="font-size:10px;color:#34d399;margin:4px 0 0;font-weight:500;">Full heritage count</p>
                </div>

                {{-- Living Members --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:12px 14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8;">Living Members</span>
                        <div style="width:26px;height:26px;border-radius:7px;background:rgba(45,212,191,.12);color:#2dd4bf;display:flex;align-items:center;justify-content:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:900;color:#2dd4bf;line-height:1;">{{ $livingMembers }}</span>
                    <p style="font-size:10px;color:#64748b;margin:4px 0 0;">Active living relatives</p>
                </div>

                {{-- Generations --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:12px 14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8;">Generations</span>
                        <div style="width:26px;height:26px;border-radius:7px;background:rgba(168,85,247,.12);color:#c084fc;display:flex;align-items:center;justify-content:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:900;color:#c084fc;line-height:1;">{{ $totalGenerations }} Tiers</span>
                    <p style="font-size:10px;color:#64748b;margin:4px 0 0;">Deepest generation</p>
                </div>

                {{-- Lineage Partnerships --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:12px 14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8;">Lineage Partnerships</span>
                        <div style="width:26px;height:26px;border-radius:7px;background:rgba(244,114,182,.12);color:#f472b6;display:flex;align-items:center;justify-content:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:900;color:#f472b6;line-height:1;">{{ $totalPartnerships }}</span>
                    <p style="font-size:10px;color:#64748b;margin:4px 0 0;">System marriages &amp; partners</p>
                </div>
            </div>
        </div>

        {{-- ════════════ 2. MY FAMILY & MANAGED OFFSPRING STATS ════════════ --}}
        <div style="margin-bottom:24px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#818cf8;">2. My Family &amp; Managed Offspring Stats</span>
                </div>
                <span style="font-size:11px;font-family:monospace;color:#64748b;">
                    Level {{ $userLevel }} → Managing Level {{ $nextLevel }}
                </span>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;">
                {{-- My Children --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:12px 14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8;">My Children</span>
                        <div style="width:26px;height:26px;border-radius:7px;background:rgba(96,165,250,.12);color:#60a5fa;display:flex;align-items:center;justify-content:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:900;color:#60a5fa;line-height:1;">{{ $myChildrenCount }}</span>
                    <p style="font-size:10px;color:#64748b;margin:4px 0 0;">Level {{ $nextLevel }} offspring</p>
                </div>

                {{-- Sub-Tree Descendants --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:12px 14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8;">Sub-Tree Descendants</span>
                        <div style="width:26px;height:26px;border-radius:7px;background:rgba(129,140,248,.12);color:#818cf8;display:flex;align-items:center;justify-content:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:900;color:#818cf8;line-height:1;">{{ $myDescendants }}</span>
                    <p style="font-size:10px;color:#64748b;margin:4px 0 0;">Total under my branch</p>
                </div>

                {{-- My Spouses --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:12px 14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8;">My Spouses</span>
                        <div style="width:26px;height:26px;border-radius:7px;background:rgba(244,114,182,.12);color:#f472b6;display:flex;align-items:center;justify-content:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:900;color:#f472b6;line-height:1;">{{ $mySpousesCount }}</span>
                    <p style="font-size:10px;color:#64748b;margin:4px 0 0;">Partners linked to me</p>
                </div>

                {{-- Provisioned Accounts --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:14px;padding:12px 14px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                        <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#94a3b8;">Provisioned Accounts</span>
                        <div style="width:26px;height:26px;border-radius:7px;background:rgba(251,191,36,.12);color:#fbbf24;display:flex;align-items:center;justify-content:center;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:900;color:#fbbf24;line-height:1;">{{ $provisionedCount }}</span>
                    <p style="font-size:10px;color:#64748b;margin:4px 0 0;">Level {{ $nextLevel }} logins created</p>
                </div>
            </div>
        </div>

        {{-- ════════════ TAB NAVIGATION BAR ════════════ --}}
        <div style="display:flex;flex-wrap:wrap;gap:8px;border-bottom:1px solid rgba(51,65,85,.25);padding-bottom:12px;margin-bottom:20px;">
            <button
                wire:click="setTab('add-offspring')"
                type="button"
                style="{{ $activeTab === 'add-offspring' ? 'background:rgba(99,102,241,.18);color:#a5b4fc;border:1px solid rgba(99,102,241,.35);box-shadow:0 0 12px rgba(99,102,241,.15);' : 'background:rgba(30,41,59,.3);color:#94a3b8;border:1px solid rgba(51,65,85,.2);' }}border-radius:10px;padding:8px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.03em;display:flex;align-items:center;gap:6px;cursor:pointer;transition:all .15s ease;"
            >
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Add Offspring (Level {{ $nextLevel }})
            </button>

            <button
                wire:click="setTab('my-created-offspring')"
                type="button"
                style="{{ $activeTab === 'my-created-offspring' ? 'background:rgba(99,102,241,.18);color:#a5b4fc;border:1px solid rgba(99,102,241,.35);box-shadow:0 0 12px rgba(99,102,241,.15);' : 'background:rgba(30,41,59,.3);color:#94a3b8;border:1px solid rgba(51,65,85,.2);' }}border-radius:10px;padding:8px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.03em;display:flex;align-items:center;gap:6px;cursor:pointer;transition:all .15s ease;"
            >
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                My Created Offspring ({{ $createdOffspring->count() }})
            </button>

            <button
                wire:click="setTab('personal-profile')"
                type="button"
                style="{{ $activeTab === 'personal-profile' ? 'background:rgba(99,102,241,.18);color:#a5b4fc;border:1px solid rgba(99,102,241,.35);box-shadow:0 0 12px rgba(99,102,241,.15);' : 'background:rgba(30,41,59,.3);color:#94a3b8;border:1px solid rgba(51,65,85,.2);' }}border-radius:10px;padding:8px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.03em;display:flex;align-items:center;gap:6px;cursor:pointer;transition:all .15s ease;"
            >
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Personal &amp; Spouse Profile
            </button>

            <button
                wire:click="setTab('all-users')"
                type="button"
                style="{{ $activeTab === 'all-users' ? 'background:rgba(99,102,241,.18);color:#a5b4fc;border:1px solid rgba(99,102,241,.35);box-shadow:0 0 12px rgba(99,102,241,.15);' : 'background:rgba(30,41,59,.3);color:#94a3b8;border:1px solid rgba(51,65,85,.2);' }}border-radius:10px;padding:8px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.03em;display:flex;align-items:center;gap:6px;cursor:pointer;transition:all .15s ease;"
            >
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                All System Users ({{ $allUsers->count() }})
            </button>
        </div>

        {{-- ════════════ TAB 1: ADD OFFSPRING FORM ════════════ --}}
        @if ($activeTab === 'add-offspring')
            @if ($canAdd)
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:16px;padding:20px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);">
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;padding-bottom:14px;border-bottom:1px solid rgba(51,65,85,.2);">
                        <div style="width:34px;height:34px;border-radius:10px;background:rgba(99,102,241,.18);border:1px solid rgba(99,102,241,.3);color:#a5b4fc;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:900;flex-shrink:0;">
                            +
                        </div>
                        <div>
                            <h3 style="font-size:15px;font-weight:800;color:#f8fafc;margin:0;">
                                Create Level {{ $nextLevel }} Offspring Account
                            </h3>
                            <p style="font-size:11px;color:#94a3b8;margin:2px 0 0;">
                                Creating an offspring automatically provisions a Level {{ $nextLevel }} user account with generated credentials or invitation token.
                            </p>
                        </div>
                    </div>

                    <form wire:submit="addOffspring">
                        {{ $this->offspringForm }}
                        <div style="display:flex;justify-content:flex-end;padding-top:16px;margin-top:16px;border-top:1px solid rgba(51,65,85,.2);">
                            <x-filament::button type="submit" color="primary" size="md" icon="heroicon-o-user-plus">
                                Create &amp; Provision Level {{ $nextLevel }} Offspring
                            </x-filament::button>
                        </div>
                    </form>
                </div>
            @else
                <div style="padding:16px;border-radius:14px;background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.2);font-size:12px;color:#fcd34d;">
                    <strong>Max Depth Reached.</strong> Level 4 members cannot create further offspring.
                </div>
            @endif
        @endif

        {{-- ════════════ TAB 2: MY CREATED OFFSPRING ════════════ --}}
        @if ($activeTab === 'my-created-offspring')
            <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:16px;padding:20px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);">
                <h3 style="font-size:15px;font-weight:800;color:#f8fafc;margin:0 0 2px;">My Created Offspring</h3>
                <p style="font-size:11px;color:#94a3b8;margin:0 0 16px;">Members and user accounts provisioned under your branch.</p>

                @if ($editingChildId)
                    {{-- Edit Child Form Container --}}
                    <div style="background:rgba(15,23,42,.6);border:1px solid rgba(99,102,241,.3);border-radius:14px;padding:16px;margin-bottom:16px;">
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                            <h4 style="font-size:13px;font-weight:700;color:#a5b4fc;margin:0;">✏️ Edit Child Details</h4>
                            <button wire:click="closeEditChildModal" type="button" style="font-size:11px;color:#94a3b8;background:none;border:none;cursor:pointer;">✕ Cancel</button>
                        </div>
                        <form wire:submit="updateChild">
                            {{ $this->editChildForm }}
                            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px;">
                                <x-filament::button wire:click="closeEditChildModal" type="button" color="gray" size="sm">Cancel</x-filament::button>
                                <x-filament::button type="submit" color="primary" size="sm">Save Changes</x-filament::button>
                            </div>
                        </form>
                    </div>
                @endif

                @if ($createdOffspring->isEmpty())
                    <div style="text-align:center;padding:48px 20px;color:#64748b;">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="1.5" style="margin:0 auto 10px;display:block;"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        <p style="font-size:13px;font-weight:600;color:#94a3b8;margin:0;">No offspring created yet.</p>
                        <p style="font-size:11px;margin:4px 0 0;">Use the "Add Offspring" tab to provision offspring accounts.</p>
                    </div>
                @else
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:12px;">
                        @foreach ($createdOffspring as $offspring)
                            <div style="background:rgba(15,23,42,.45);border:1px solid rgba(51,65,85,.25);border-radius:12px;padding:12px;display:flex;align-items:flex-start;gap:12px;">
                                <img src="{{ $offspring->avatar_url }}" alt="" style="width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                                <div style="flex:1;min-width:0;">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                                        <p style="font-size:12px;font-weight:700;color:#f1f5f9;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $offspring->full_name }}</p>
                                        <span style="font-size:9px;font-weight:700;padding:1px 6px;border-radius:5px;background:rgba(99,102,241,.12);color:#a5b4fc;border:1px solid rgba(99,102,241,.22);">
                                            Level {{ $offspring->generation_level }}
                                        </span>
                                    </div>
                                    <p style="font-size:10px;color:#94a3b8;margin:2px 0 0;">{{ $offspring->dynamic_role }}</p>
                                    @if ($offspring->user)
                                        <div style="margin-top:6px;display:flex;align-items:center;gap:6px;font-size:10px;">
                                            <span style="font-family:monospace;color:#34d399;background:rgba(16,185,129,.1);padding:1px 6px;border-radius:4px;border:1px solid rgba(16,185,129,.2);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                                {{ $offspring->user->email }}
                                            </span>
                                            <span style="font-size:9px;font-weight:700;color:#34d399;">Active</span>
                                        </div>
                                    @else
                                        <p style="font-size:10px;color:#64748b;font-style:italic;margin:6px 0 0;">No login account</p>
                                    @endif

                                    {{-- Edit Action Button --}}
                                    <div style="margin-top:8px;display:flex;justify-content:flex-end;">
                                        <button wire:click="openEditChildModal({{ $offspring->id }})" type="button" style="font-size:10px;font-weight:700;color:#818cf8;background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.25);padding:2px 8px;border-radius:5px;cursor:pointer;">
                                            ✏️ Edit Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- ════════════ TAB 3: PERSONAL & SPOUSE PROFILE ════════════ --}}
        @if ($activeTab === 'personal-profile')
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;">
                {{-- Add Spouse Form --}}
                <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:16px;padding:20px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);">
                    <h3 style="font-size:15px;font-weight:800;color:#f8fafc;margin:0 0 2px;">Add Spouse / Partner</h3>
                    <p style="font-size:11px;color:#94a3b8;margin:0 0 16px;">Link a spouse, fiancé, or co-parent to your profile.</p>

                    <form wire:submit="addSpouse">
                        {{ $this->spouseForm }}
                        <div style="display:flex;justify-content:flex-end;padding-top:14px;margin-top:14px;border-top:1px solid rgba(51,65,85,.2);">
                            <x-filament::button type="submit" color="danger" icon="heroicon-o-heart" size="sm">
                                Add Partner
                            </x-filament::button>
                        </div>
                    </form>
                </div>

                {{-- Spouses & Parents List --}}
                <div style="display:flex;flex-direction:column;gap:16px;">
                    {{-- Edit Spouse Form Container --}}
                    @if ($editingSpouseId)
                        <div style="background:rgba(15,23,42,.6);border:1px solid rgba(244,114,182,.3);border-radius:14px;padding:16px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                                <h4 style="font-size:13px;font-weight:700;color:#f9a8d4;margin:0;">✏️ Edit Partner Details</h4>
                                <button wire:click="closeEditSpouseModal" type="button" style="font-size:11px;color:#94a3b8;background:none;border:none;cursor:pointer;">✕ Cancel</button>
                            </div>
                            <form wire:submit="updateSpouse">
                                {{ $this->editSpouseForm }}
                                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px;">
                                    <x-filament::button wire:click="closeEditSpouseModal" type="button" color="gray" size="sm">Cancel</x-filament::button>
                                    <x-filament::button type="submit" color="danger" size="sm">Save Changes</x-filament::button>
                                </div>
                            </form>
                        </div>
                    @endif

                    {{-- Spouses --}}
                    <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:16px;padding:18px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);">
                        <h4 style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin:0 0 12px;">Spouses &amp; Partners ({{ $spouses->count() }})</h4>
                        @forelse ($spouses as $sp)
                            @php $ss = $statusStyle[$sp['status']] ?? ['icon' => '🔗', 'label' => ucfirst($sp['status']), 'color' => '#94a3b8']; @endphp
                            <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:10px;background:rgba(15,23,42,.45);border:1px solid rgba(51,65,85,.2);margin-bottom:{{ $loop->last ? '0' : '6px' }};">
                                <img src="{{ $sp['member']->avatar_url }}" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                                <div style="flex:1;min-width:0;">
                                    <p style="font-size:12px;font-weight:700;color:#f1f5f9;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $sp['member']->full_name }}</p>
                                    @if($sp['marriage_date'])
                                        <p style="font-size:10px;color:#64748b;margin:0;">Since {{ \Carbon\Carbon::parse($sp['marriage_date'])->format('Y') }}</p>
                                    @endif
                                </div>
                                <span style="font-size:9px;font-weight:600;padding:2px 7px;border-radius:5px;background:{{ $ss['color'] }}14;color:{{ $ss['color'] }};border:1px solid {{ $ss['color'] }}28;flex-shrink:0;">
                                    {{ $ss['icon'] }} {{ $ss['label'] }}
                                </span>
                                <button wire:click="openEditSpouseModal({{ $sp['member']->id }})" type="button" style="font-size:10px;font-weight:700;color:#f472b6;background:rgba(244,114,182,.1);border:1px solid rgba(244,114,182,.25);padding:2px 7px;border-radius:5px;cursor:pointer;flex-shrink:0;">
                                    ✏️ Edit
                                </button>
                            </div>
                        @empty
                            <p style="font-size:11px;color:#475569;font-style:italic;margin:0;">No partners linked yet.</p>
                        @endforelse
                    </div>

                    {{-- Parents --}}
                    <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:16px;padding:18px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);">
                        <h4 style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#94a3b8;margin:0 0 12px;">Parents ({{ $parents->count() }})</h4>
                        @forelse ($parents as $parent)
                            <div style="display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:10px;background:rgba(15,23,42,.45);border:1px solid rgba(51,65,85,.2);margin-bottom:{{ $loop->last ? '0' : '6px' }};">
                                <img src="{{ $parent->avatar_url }}" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                                <div style="flex:1;min-width:0;">
                                    <p style="font-size:12px;font-weight:700;color:#f1f5f9;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $parent->full_name }}</p>
                                    <p style="font-size:10px;color:#64748b;margin:0;">{{ $parent->dynamic_role }}</p>
                                </div>
                            </div>
                        @empty
                            <p style="font-size:11px;color:#475569;font-style:italic;margin:0;">No parent links recorded.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        {{-- ════════════ TAB 4: ALL SYSTEM USERS ════════════ --}}
        @if ($activeTab === 'all-users')
            <div style="background:rgba(30,41,59,.45);border:1px solid rgba(51,65,85,.25);border-radius:16px;padding:20px;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                    <div>
                        <h3 style="font-size:15px;font-weight:800;color:#f8fafc;margin:0 0 2px;">All System Users</h3>
                        <p style="font-size:11px;color:#94a3b8;margin:0;">View and manage registered accounts across generations.</p>
                    </div>

                    <div style="position:relative;min-width:200px;">
                        <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);pointer-events:none;" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                        <input
                            wire:model.live.debounce.300ms="userSearch"
                            type="text"
                            placeholder="Search accounts…"
                            style="width:100%;padding:6px 10px 6px 30px;background:rgba(15,23,42,.5);border:1px solid rgba(51,65,85,.3);border-radius:10px;font-size:11px;color:#e2e8f0;outline:none;"
                        >
                    </div>
                </div>

                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;font-size:11px;text-align:left;">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(51,65,85,.3);color:#94a3b8;font-family:monospace;font-size:10px;text-transform:uppercase;letter-spacing:.05em;">
                                <th style="padding:10px;">User</th>
                                <th style="padding:10px;">Email</th>
                                <th style="padding:10px;">Generational Role</th>
                                <th style="padding:10px;">Access Level</th>
                                <th style="padding:10px;text-align:right;">Created Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($allUsers as $u)
                                <tr style="border-bottom:1px solid rgba(51,65,85,.15);transition:background .15s;" onmouseenter="this.style.background='rgba(15,23,42,.4)'" onmouseleave="this.style.background='transparent'">
                                    <td style="padding:10px;font-weight:700;color:#f1f5f9;display:flex;align-items:center;gap:10px;">
                                        <div style="width:30px;height:30px;border-radius:50%;background:rgba(99,102,241,.18);border:1px solid rgba(99,102,241,.3);color:#a5b4fc;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:11px;flex-shrink:0;">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                        <span>{{ $u->name }}</span>
                                    </td>
                                    <td style="padding:10px;font-family:monospace;color:#34d399;">{{ $u->email }}</td>
                                    <td style="padding:10px;">
                                        <span style="{{ roleBadgeStyle($u->generation_role_name) }}padding:2px 8px;border-radius:5px;font-size:9px;font-weight:700;display:inline-block;">
                                            {{ $u->generation_role_name }}
                                        </span>
                                    </td>
                                    <td style="padding:10px;">
                                        @if($u->is_super_admin)
                                            <span style="padding:2px 7px;border-radius:5px;font-size:9px;font-weight:700;background:rgba(168,85,247,.12);color:#c084fc;border:1px solid rgba(168,85,247,.22);">Super Admin</span>
                                        @else
                                            <span style="padding:2px 7px;border-radius:5px;font-size:9px;font-weight:600;background:rgba(51,65,85,.3);color:#cbd5e1;border:1px solid rgba(51,65,85,.4);">Level {{ $u->generation_level }} User</span>
                                        @endif
                                    </td>
                                    <td style="padding:10px;text-align:right;color:#64748b;font-family:monospace;">{{ $u->created_at ? $u->created_at->format('Y-m-d') : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding:24px;text-align:center;color:#64748b;">No user accounts found matching query.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endif
</x-filament-panels::page>
