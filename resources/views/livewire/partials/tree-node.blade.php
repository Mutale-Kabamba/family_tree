{{--
    Recursive Tree Node Partial
    Variables: $member (FamilyMember model), $level (int 1-4)
--}}
@php
    $colors = [
        1 => ['ring' => 'ring-purple-400',  'bg' => 'bg-purple-600',  'badge' => 'bg-purple-100 text-purple-700 border-purple-200', 'dot' => 'bg-purple-400', 'connector' => '#9333ea'],
        2 => ['ring' => 'ring-blue-400',    'bg' => 'bg-blue-600',    'badge' => 'bg-blue-100 text-blue-700 border-blue-200',    'dot' => 'bg-blue-400',    'connector' => '#2563eb'],
        3 => ['ring' => 'ring-tree-500',    'bg' => 'bg-tree-600',    'badge' => 'bg-tree-100 text-tree-700 border-tree-200',    'dot' => 'bg-tree-500',    'connector' => '#16a34a'],
        4 => ['ring' => 'ring-amber-400',   'bg' => 'bg-amber-500',   'badge' => 'bg-amber-100 text-amber-700 border-amber-200', 'dot' => 'bg-amber-400',   'connector' => '#d97706'],
    ];
    $c = $colors[$level] ?? $colors[4];

    $roleName = $member->dynamic_role;

    // Get member spouses/partners
    $spouses = $member->spouses;
    $hasSpouses = $spouses->count() > 0;

    $leftSpouse = null;
    $rightSpouses = collect();

    if ($hasSpouses) {
        if ($spouses->count() >= 2) {
            $leftSpouse = $spouses->first();
            $rightSpouses = $spouses->slice(1);
        } else {
            $rightSpouses = $spouses;
        }
    }

    // Children of main member (filter out any who are listed as secondary spouse of someone else)
    $spouseIdsInSystem = \App\Models\Partnership::pluck('person_2_id')->toArray();
    $children = $member->children->reject(fn($child) => in_array($child->id, $spouseIdsInSystem));
    $hasChildren = $children->count() > 0;
    $isExpanded = isset($expandedNodes) && in_array($member->id, $expandedNodes);

    $isCompact = $compactView ?? false;
@endphp

<div class="flex flex-col items-center" id="node-{{ $member->id }}">

    <!-- ===== MAIN CARD + SPOUSE(S) ROW ===== -->
    <div class="flex items-center justify-center gap-2 sm:gap-3 relative">

        <!-- LEFT SPOUSE -->
        @if($leftSpouse)
            @include('livewire.partials.spouse-card', ['spouse' => $leftSpouse['member'], 'status' => $leftSpouse['status'], 'position' => 'left', 'compactView' => $isCompact])

            <!-- Marriage Connector Line -->
            <div class="flex items-center text-rose-400 shrink-0">
                <div class="w-3 sm:w-4 h-0.5 bg-rose-300"></div>
                <div class="w-5 h-5 rounded-full bg-rose-100 border border-rose-300 flex items-center justify-center text-[10px] text-rose-600 font-bold -mx-1 z-10"
                     title="{{ ucfirst($leftSpouse['status']) }}">
                    ⚭
                </div>
                <div class="w-3 sm:w-4 h-0.5 bg-rose-300"></div>
            </div>
        @endif

        <!-- MAIN MEMBER CARD -->
        @if($isCompact)
            <!-- ===== COMPACT CARD MODE ===== -->
            <div class="tree-node-card relative bg-white rounded-xl border border-tree-200 shadow-sm hover:shadow-md cursor-pointer px-3 py-2 flex items-center gap-2.5 z-10 shrink-0 min-w-[140px]"
                 wire:click="showMemberDetails({{ $member->id }})"
                 title="View {{ $member->full_name }} ({{ $roleName }})">

                <div class="relative shrink-0">
                    <img src="{{ $member->avatar_url }}"
                         alt="{{ $member->full_name }}"
                         class="w-8 h-8 rounded-full object-cover ring-2 {{ $c['ring'] }}">
                </div>

                <div class="text-left leading-tight truncate">
                    <p class="text-xs font-bold text-tree-950 truncate">{{ $member->full_name }}</p>
                    <p class="text-[9px] text-tree-500 font-semibold truncate">{{ $roleName }}</p>
                </div>

                @if($hasChildren)
                    <button class="ml-auto w-5 h-5 rounded-md bg-tree-100 hover:bg-tree-200 text-tree-700 flex items-center justify-center text-[10px] shrink-0"
                            wire:click.stop="toggleNode({{ $member->id }})">
                        {{ $isExpanded ? '−' : '+' }}
                    </button>
                @endif
            </div>
        @else
            <!-- ===== DETAILED CARD MODE ===== -->
            <div class="tree-node-card relative bg-white rounded-2xl border border-tree-200 shadow-md hover:shadow-lg cursor-pointer w-44 sm:w-48 z-10 shrink-0"
                 wire:click="showMemberDetails({{ $member->id }})"
                 title="View {{ $member->full_name }}">

                <!-- Level color accent bar -->
                <div class="h-1.5 rounded-t-2xl {{ $c['bg'] }}"></div>

                <div class="p-3.5 flex flex-col items-center text-center gap-2">
                    <!-- Avatar -->
                    <div class="relative">
                        <img src="{{ $member->avatar_url }}"
                             alt="{{ $member->full_name }}"
                             class="w-14 h-14 rounded-full object-cover ring-2 ring-offset-1 {{ $c['ring'] }}">
                        <!-- Living indicator -->
                        @if(!$member->death_date)
                            <span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 {{ $c['dot'] }} border-2 border-white rounded-full"
                                  title="Living"></span>
                        @endif
                    </div>

                    <!-- Name -->
                    <div>
                        <p class="text-sm font-bold text-tree-900 leading-tight line-clamp-2">{{ $member->full_name }}</p>
                        @if($member->birth_year)
                            <p class="text-[10px] text-tree-400 mt-0.5 font-medium">
                                b. {{ $member->birth_year }}{{ $member->death_date ? ' – d. ' . $member->death_year : '' }}
                            </p>
                        @endif
                    </div>

                    <!-- Role badge -->
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $c['badge'] }}">
                        {{ $roleName }}
                    </span>

                    <!-- Buttons -->
                    <div class="flex items-center gap-1.5 mt-1 w-full">
                        <button class="flex-1 text-[11px] font-semibold py-1.5 rounded-lg border border-tree-200 bg-tree-50 hover:bg-tree-100 text-tree-700 transition"
                                wire:click.stop="showMemberDetails({{ $member->id }})"
                                title="View details">
                            Details
                        </button>

                        @if($hasChildren)
                            <button class="flex items-center justify-center w-8 h-7 rounded-lg border border-tree-200 bg-tree-50 hover:bg-tree-100 text-tree-600 transition flex-shrink-0"
                                    wire:click.stop="toggleNode({{ $member->id }})"
                                    title="{{ $isExpanded ? 'Collapse' : 'Expand' }} children">
                                <svg class="w-3.5 h-3.5 transition-transform {{ $isExpanded ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Children count badge -->
                @if($hasChildren)
                    <div class="absolute -top-2 -right-2 w-6 h-6 rounded-full {{ $c['bg'] }} text-white text-[10px] font-black flex items-center justify-center shadow-md">
                        {{ $children->count() }}
                    </div>
                @endif
            </div>
        @endif

        <!-- RIGHT SPOUSE(S) -->
        @foreach($rightSpouses as $rSpouse)
            <!-- Marriage Connector Line -->
            <div class="flex items-center text-rose-400 shrink-0">
                <div class="w-3 sm:w-4 h-0.5 bg-rose-300"></div>
                <div class="w-5 h-5 rounded-full bg-rose-100 border border-rose-300 flex items-center justify-center text-[10px] text-rose-600 font-bold -mx-1 z-10"
                     title="{{ ucfirst($rSpouse['status']) }}">
                    ⚭
                </div>
                <div class="w-3 sm:w-4 h-0.5 bg-rose-300"></div>
            </div>

            @include('livewire.partials.spouse-card', ['spouse' => $rSpouse['member'], 'status' => $rSpouse['status'], 'position' => 'right', 'compactView' => $isCompact])
        @endforeach

    </div>

    <!-- ===== VERTICAL CONNECTOR TO CHILDREN ===== -->
    @if($hasChildren && $isExpanded)
        <div class="tree-connector-v h-6"></div>

        <!-- ===== CHILDREN ROW ===== -->
        <div class="relative">
            @if($children->count() > 1)
                {{-- Horizontal bar spanning children --}}
                <div class="absolute left-[calc(50%/{{ $children->count() }}+2%)] right-[calc(50%/{{ $children->count() }}+2%)] top-0 tree-connector-h"></div>
            @endif

            <div class="flex items-start gap-4 sm:gap-6 lg:gap-8">
                @foreach($children as $child)
                    <div class="flex flex-col items-center">
                        {{-- Vertical drop to each child --}}
                        <div class="tree-connector-v h-6"></div>
                        @include('livewire.partials.tree-node', ['member' => $child, 'level' => $level + 1, 'compactView' => $isCompact])
                    </div>
                @endforeach
            </div>
        </div>
    @elseif($hasChildren && !$isExpanded)
        {{-- Folded indicator --}}
        <div class="mt-2 flex items-center gap-1 text-[10px] text-tree-400 font-medium">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            {{ $children->count() }} {{ Str::plural('offspring', $children->count()) }} hidden
        </div>
    @endif
</div>
