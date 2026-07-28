@extends('layouts.app')

@section('content')
<div x-data="{ tab: 'offspring' }" class="space-y-8 max-w-5xl mx-auto">
    
    <!-- User Level Banner Header -->
    <div class="bg-gradient-to-r from-slate-900 via-tree-950 to-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
        <div class="absolute right-0 top-0 w-64 h-64 bg-tree-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 relative z-10">
            <div class="flex items-center gap-4">
                @php
                    $headerAvatar = $member?->avatar_url;
                    if (!$headerAvatar) {
                        $initials = strtoupper(substr($user->name ?? 'U', 0, 2));
                        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128"><rect width="128" height="128" rx="64" fill="#16A34A"/><text x="64" y="64" dominant-baseline="central" text-anchor="middle" font-family="Inter,sans-serif" font-size="52" font-weight="700" fill="#FFFFFF">' . htmlspecialchars($initials) . '</text></svg>';
                        $headerAvatar = 'data:image/svg+xml;base64,' . base64_encode($svg);
                    }
                @endphp
                <img src="{{ $headerAvatar }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-2xl border-2 border-tree-500/80 shadow-lg object-cover shrink-0">
                <div>
                    <h1 class="text-2xl font-black text-white flex items-center gap-2">
                        {{ $user->name }}
                    </h1>
                    <p class="text-xs text-tree-300/80 font-mono">{{ $user->email }}</p>
                </div>
            </div>

            <!-- Generation Level Badge -->
            <div class="px-4 py-2.5 rounded-2xl bg-slate-900/90 border border-tree-500/30 shadow-inner flex flex-col items-start sm:items-end">
                <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Generational Role</span>
                <span class="text-sm font-extrabold text-tree-300">
                    {{ $member?->dynamic_role ?? 'Family Member' }}
                </span>
            </div>
        </div>
    </div>

    <!-- ====== KPI SECTION 1: FAMILY LINEAGE OVERVIEW ====== -->
    <div class="space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-tree-400 flex items-center gap-2">
                <svg class="w-4 h-4 text-tree-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                1. Family Lineage Statistics
            </h2>
            <a href="/" class="text-[11px] font-bold text-tree-300 hover:text-white flex items-center gap-1 transition">
                View Visual Tree →
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <!-- Lineage 1: Total Family Members -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg relative overflow-hidden group hover:border-tree-500/50 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Members</span>
                    <div class="w-7 h-7 rounded-lg bg-tree-500/10 border border-tree-500/30 text-tree-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-white tracking-tight">{{ $lineageStats['total_members'] ?? 0 }}</p>
                <span class="text-[10px] text-tree-400/80 font-medium mt-1">Full heritage count</span>
            </div>

            <!-- Lineage 2: Living Relatives -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg relative overflow-hidden group hover:border-emerald-500/50 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Living Members</span>
                    <div class="w-7 h-7 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-emerald-400 tracking-tight">{{ $lineageStats['living_members'] ?? 0 }}</p>
                <span class="text-[10px] text-slate-400/80 font-medium mt-1">Active living relatives</span>
            </div>

            <!-- Lineage 3: Total Generations -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg relative overflow-hidden group hover:border-purple-500/50 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Generations</span>
                    <div class="w-7 h-7 rounded-lg bg-purple-500/10 border border-purple-500/30 text-purple-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-purple-400 tracking-tight">{{ $lineageStats['total_generations'] ?? 0 }} Tiers</p>
                <span class="text-[10px] text-slate-400/80 font-medium mt-1">Deepest generation</span>
            </div>

            <!-- Lineage 4: Total Partnerships -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg relative overflow-hidden group hover:border-rose-500/50 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Lineage Partnerships</span>
                    <div class="w-7 h-7 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-rose-400 tracking-tight">{{ $lineageStats['total_partnerships'] ?? 0 }}</p>
                <span class="text-[10px] text-slate-400/80 font-medium mt-1">System marriages & partners</span>
            </div>
        </div>
    </div>

    <!-- ====== KPI SECTION 2: MY FAMILY & MANAGED LEVEL ====== -->
    <div class="space-y-3 pt-2">
        <div class="flex items-center justify-between">
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-indigo-400 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                2. My Family & Managed Offspring Stats
            </h2>
            <span class="text-[11px] font-semibold text-slate-400">
                Level {{ $myFamilyStats['my_generation'] }} → Managing Level {{ $myFamilyStats['target_level'] ?? 'N/A' }}
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <!-- My 1: My Offspring (Children) -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg relative overflow-hidden group hover:border-blue-500/50 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">My Children</span>
                    <div class="w-7 h-7 rounded-lg bg-blue-500/10 border border-blue-500/30 text-blue-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-blue-400 tracking-tight">{{ $myFamilyStats['my_children_count'] ?? 0 }}</p>
                <span class="text-[10px] text-slate-400/80 font-medium mt-1">Level {{ $myFamilyStats['target_level'] ?? 'N/A' }} offspring</span>
            </div>

            <!-- My 2: My Descendants -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg relative overflow-hidden group hover:border-indigo-500/50 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Sub-Tree Descendants</span>
                    <div class="w-7 h-7 rounded-lg bg-indigo-500/10 border border-indigo-500/30 text-indigo-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-indigo-400 tracking-tight">{{ $myFamilyStats['my_descendants'] ?? 0 }}</p>
                <span class="text-[10px] text-slate-400/80 font-medium mt-1">Total under my branch</span>
            </div>

            <!-- My 3: My Spouses & Partners -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg relative overflow-hidden group hover:border-pink-500/50 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">My Spouses</span>
                    <div class="w-7 h-7 rounded-lg bg-pink-500/10 border border-pink-500/30 text-pink-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-pink-400 tracking-tight">{{ $myFamilyStats['my_spouses_count'] ?? 0 }}</p>
                <span class="text-[10px] text-slate-400/80 font-medium mt-1">Partners linked to me</span>
            </div>

            <!-- My 4: My Provisioned Accounts -->
            <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between shadow-lg relative overflow-hidden group hover:border-amber-500/50 transition">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Provisioned Accounts</span>
                    <div class="w-7 h-7 rounded-lg bg-amber-500/10 border border-amber-500/30 text-amber-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-amber-400 tracking-tight">{{ $myFamilyStats['my_provisioned_accounts'] ?? 0 }}</p>
                <span class="text-[10px] text-slate-400/80 font-medium mt-1">Level {{ $myFamilyStats['target_level'] ?? 'N/A' }} logins created</span>
            </div>
        </div>
    </div>
    <div class="flex border-b border-slate-800 space-x-4">
        <button 
            @click="tab = 'offspring'" 
            :class="tab === 'offspring' ? 'border-indigo-500 text-indigo-400 bg-slate-900/60' : 'border-transparent text-slate-400 hover:text-slate-200'"
            class="px-5 py-3 border-b-2 font-semibold text-sm rounded-t-xl transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Add Offspring (Level {{ $user->generation_level < 4 ? $user->generation_level + 1 : 'N/A' }})
        </button>

        <button 
            @click="tab = 'list'" 
            :class="tab === 'list' ? 'border-indigo-500 text-indigo-400 bg-slate-900/60' : 'border-transparent text-slate-400 hover:text-slate-200'"
            class="px-5 py-3 border-b-2 font-semibold text-sm rounded-t-xl transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            My Created Offspring ({{ $createdMembers->count() }})
        </button>

        <button 
            @click="tab = 'profile'" 
            :class="tab === 'profile' ? 'border-indigo-500 text-indigo-400 bg-slate-900/60' : 'border-transparent text-slate-400 hover:text-slate-200'"
            class="px-5 py-3 border-b-2 font-semibold text-sm rounded-t-xl transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Personal & Spouse Profile
        </button>
    </div>

    <!-- TAB 1: ADD OFFSPRING FORM -->
    <div x-show="tab === 'offspring'" class="space-y-6">
        @if($user->generation_level >= 4)
            <div class="p-6 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-sm">
                <h3 class="font-bold text-base mb-1">Maximum Generation Level Reached</h3>
                <p>Level 4 accounts (Great-Grandchild) represent the deepest hierarchy tier in this application and cannot provision Level 5 offspring.</p>
            </div>
        @else
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-indigo-600/30 text-indigo-400 flex items-center justify-center text-sm font-black">+</span>
                        Create Level {{ $user->generation_level + 1 }} Offspring Account
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">Creating an offspring automatically provisions a Level {{ $user->generation_level + 1 }} user account with generated credentials or invitation token.</p>
                </div>

                <form action="/dashboard/offspring" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">First Name *</label>
                            <input type="text" name="first_name" required placeholder="e.g. Samuel" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Last Name *</label>
                            <input type="text" name="last_name" required placeholder="e.g. Vance" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Maiden Name (Optional)</label>
                            <input type="text" name="maiden_name" placeholder="If applicable" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Email Address (Provision Account)</label>
                            <input type="email" name="email" placeholder="samuel@family.test" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <span class="text-[11px] text-slate-400 mt-1 block">Provides login access to Level {{ $user->generation_level + 1 }} dashboard.</span>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Gender *</label>
                            <select name="gender" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Relationship Type *</label>
                            <select name="relationship_type" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="biological">Biological Child</option>
                                <option value="adoptive">Adoptive Child</option>
                                <option value="step">Stepchild</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Birth Date</label>
                            <input type="date" name="birth_date" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Biography / Notes</label>
                            <textarea name="bio" rows="3" placeholder="Brief biography or details..." class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-800 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/20 text-sm transition">
                            Create & Provision Level {{ $user->generation_level + 1 }} Offspring
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <!-- TAB 2: MY CREATED OFFSPRING LIST -->
    <div x-show="tab === 'list'" class="space-y-6">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl">
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-white">Delegated Offspring Accounts</h2>
                    <p class="text-xs text-slate-400 mt-1">Manage user provisioning and credentials for Level {{ $user->generation_level + 1 }} children created under your profile.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-800/80 text-xs uppercase font-semibold text-slate-400 tracking-wider">
                        <tr>
                            <th class="p-4 rounded-l-xl">Offspring Name</th>
                            <th class="p-4">Gender</th>
                            <th class="p-4">Gen Level</th>
                            <th class="p-4">User Account Email</th>
                            <th class="p-4 rounded-r-xl text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($createdMembers as $childMember)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="p-4 font-semibold text-white flex items-center gap-3">
                                    <img src="{{ $childMember->avatar_url }}" class="w-8 h-8 rounded-full border border-slate-700 object-cover">
                                    {{ $childMember->full_name }}
                                </td>
                                <td class="p-4 capitalize">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold
                                        @if($childMember->gender == 'male') bg-blue-500/10 text-blue-400
                                        @elseif($childMember->gender == 'female') bg-pink-500/10 text-pink-400
                                        @else bg-purple-500/10 text-purple-400 @endif">
                                        {{ $childMember->gender }}
                                    </span>
                                </td>
                                <td class="p-4 font-bold text-indigo-400">Level {{ $childMember->generation_level }}</td>
                                <td class="p-4 font-mono text-xs text-slate-400">
                                    @if($childMember->user)
                                        <span class="text-emerald-400 font-semibold">✓ {{ $childMember->user->email }}</span>
                                    @else
                                        <span class="text-slate-500 italic">No User Account</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right">
                                    @if($childMember->user)
                                        <form action="/dashboard/reset-child-password/{{ $childMember->user->id }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 bg-slate-800 hover:bg-indigo-600/30 text-indigo-300 text-xs font-semibold rounded-lg border border-slate-700 transition">
                                                Reset Password
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8 text-center text-slate-500 italic">
                                    No offspring added yet. Use the "Add Offspring" tab to create Level {{ $user->generation_level + 1 }} family members.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 3: PERSONAL & SPOUSE PROFILE -->
    <div x-show="tab === 'profile'" class="space-y-6">
        <!-- Personal Profile Form -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl">
            <h2 class="text-xl font-bold text-white mb-6">Personal Member Information</h2>

            <form action="/dashboard/profile" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $member?->first_name) }}" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $member?->last_name) }}" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Maiden Name</label>
                        <input type="text" name="maiden_name" value="{{ old('maiden_name', $member?->maiden_name) }}" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Gender</label>
                        <select name="gender" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <option value="male" @selected($member?->gender == 'male')>Male</option>
                            <option value="female" @selected($member?->gender == 'female')>Female</option>
                            <option value="other" @selected($member?->gender == 'other')>Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Birth Date</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $member?->birth_date?->format('Y-m-d')) }}" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Biography</label>
                        <textarea name="bio" rows="3" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('bio', $member?->bio) }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl text-sm transition shadow-lg shadow-indigo-500/20">
                        Save Profile Changes
                    </button>
                </div>
            </form>
        </div>

        <!-- Add Spouse / Partner Form -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl">
            <h2 class="text-xl font-bold text-white mb-2">Spouse / Partner Management</h2>
            <p class="text-xs text-slate-400 mb-6">Link a spouse or partner to your Level {{ $user->generation_level }} profile node.</p>

            @if($spouses->count() > 0)
                <div class="mb-6 space-y-2">
                    <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Current Partnerships</h3>
                    @foreach($spouses as $sp)
                        <div class="p-4 bg-slate-800/60 rounded-xl border border-slate-700 flex justify-between items-center text-sm text-slate-200">
                            <div>
                                <span class="font-bold text-white">{{ $sp['member']->full_name }}</span>
                                <span class="text-xs text-indigo-400 block capitalize">Status: {{ $sp['status'] }}</span>
                            </div>
                            <span class="text-xs text-slate-400">{{ $sp['marriage_date']?->format('F d, Y') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form action="/dashboard/spouse" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Spouse First Name *</label>
                        <input type="text" name="spouse_first_name" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Spouse Last Name *</label>
                        <input type="text" name="spouse_last_name" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Spouse Gender *</label>
                        <select name="spouse_gender" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <option value="female">Female</option>
                            <option value="male">Male</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Relationship Status *</label>
                        <select name="status" required class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                            <option value="married">Married (Wife / Husband)</option>
                            <option value="fiance">Fiancé / Fiancée</option>
                            <option value="girlfriend">Girlfriend / Boyfriend</option>
                            <option value="co-parent">Baby Mama / Baby Daddy / Co-Parent</option>
                            <option value="partnered">Partner / Long-term Relationship</option>
                            <option value="divorced">Divorced (Ex-Spouse / Ex-Partner)</option>
                            <option value="widowed">Widowed</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Marriage Date</label>
                        <input type="date" name="marriage_date" class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-white text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold rounded-xl text-sm transition border border-slate-700">
                        Link Spouse / Partner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
