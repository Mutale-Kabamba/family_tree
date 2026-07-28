{{--
    Spouse / Partner Card Partial
    Variables: $spouse (FamilyMember model), $status (string), $position (left|right), $compactView (bool)
--}}
@php
    $genderTerm = match($spouse->gender) {
        'female' => 'Wife',
        'male'   => 'Husband',
        default  => 'Spouse',
    };

    $badgeText = match($status) {
        'married'   => $genderTerm,
        'fiance'    => $spouse->gender === 'female' ? 'Fiancée' : ($spouse->gender === 'male' ? 'Fiancé' : 'Fiancé(e)'),
        'girlfriend'=> $spouse->gender === 'female' ? 'Girlfriend' : ($spouse->gender === 'male' ? 'Boyfriend' : 'Partner'),
        'co-parent' => $spouse->gender === 'female' ? 'Baby Mama' : ($spouse->gender === 'male' ? 'Baby Daddy' : 'Co-Parent'),
        'divorced'  => 'Ex-' . $genderTerm,
        'widowed'   => 'Widowed',
        'partnered', 'partner' => 'Partner',
        default     => ucfirst($status),
    };

    $theme = match($status) {
        'married'   => [
            'card'     => 'bg-rose-50/90 border-rose-200 hover:border-rose-300 hover:bg-rose-100/60',
            'accent'   => 'bg-gradient-to-r from-rose-400 to-pink-500',
            'ring'     => 'ring-rose-300',
            'badge'    => 'bg-rose-100 text-rose-700 border-rose-200',
            'name'     => 'text-rose-950',
            'subtext'  => 'text-rose-400',
            'button'   => 'border-rose-200 bg-white hover:bg-rose-100/70 text-rose-700',
            'dot'      => 'bg-rose-400',
        ],
        'fiance'   => [
            'card'     => 'bg-pink-50/90 border-pink-200 hover:border-pink-300 hover:bg-pink-100/60',
            'accent'   => 'bg-gradient-to-r from-pink-400 to-rose-400',
            'ring'     => 'ring-pink-300',
            'badge'    => 'bg-pink-100 text-pink-700 border-pink-200',
            'name'     => 'text-pink-950',
            'subtext'  => 'text-pink-400',
            'button'   => 'border-pink-200 bg-white hover:bg-pink-100/70 text-pink-700',
            'dot'      => 'bg-pink-400',
        ],
        'girlfriend' => [
            'card'     => 'bg-purple-50/90 border-purple-200 hover:border-purple-300 hover:bg-purple-100/60',
            'accent'   => 'bg-purple-400',
            'ring'     => 'ring-purple-300',
            'badge'    => 'bg-purple-100 text-purple-700 border-purple-200',
            'name'     => 'text-purple-950',
            'subtext'  => 'text-purple-400',
            'button'   => 'border-purple-200 bg-white hover:bg-purple-100/70 text-purple-700',
            'dot'      => 'bg-purple-400',
        ],
        'co-parent', 'partner' => [
            'card'     => 'bg-amber-50/90 border-amber-300 hover:border-amber-400 hover:bg-amber-100/60',
            'accent'   => 'bg-amber-500',
            'ring'     => 'ring-amber-300',
            'badge'    => 'bg-amber-100 text-amber-800 border-amber-300',
            'name'     => 'text-amber-950',
            'subtext'  => 'text-amber-500',
            'button'   => 'border-amber-300 bg-white hover:bg-amber-100/70 text-amber-800',
            'dot'      => 'bg-amber-400',
        ],
        'divorced'  => [
            'card'     => 'bg-slate-50/90 border-slate-300 hover:border-slate-400 hover:bg-slate-100/60',
            'accent'   => 'bg-slate-400',
            'ring'     => 'ring-slate-300',
            'badge'    => 'bg-slate-100 text-slate-700 border-slate-200',
            'name'     => 'text-slate-900',
            'subtext'  => 'text-slate-400',
            'button'   => 'border-slate-200 bg-white hover:bg-slate-100/70 text-slate-700',
            'dot'      => 'bg-slate-400',
        ],
        'widowed'   => [
            'card'     => 'bg-indigo-50/90 border-indigo-200 hover:border-indigo-300 hover:bg-indigo-100/60',
            'accent'   => 'bg-indigo-400',
            'ring'     => 'ring-indigo-300',
            'badge'    => 'bg-indigo-100 text-indigo-700 border-indigo-200',
            'name'     => 'text-indigo-950',
            'subtext'  => 'text-indigo-400',
            'button'   => 'border-indigo-200 bg-white hover:bg-indigo-100/70 text-indigo-700',
            'dot'      => 'bg-indigo-400',
        ],
        default     => [
            'card'     => 'bg-rose-50/90 border-rose-200 hover:border-rose-300 hover:bg-rose-100/60',
            'accent'   => 'bg-rose-400',
            'ring'     => 'ring-rose-300',
            'badge'    => 'bg-rose-100 text-rose-700 border-rose-200',
            'name'     => 'text-rose-950',
            'subtext'  => 'text-rose-400',
            'button'   => 'border-rose-200 bg-white hover:bg-rose-100/70 text-rose-700',
            'dot'      => 'bg-rose-400',
        ],
    };

    $isCompact = $compactView ?? false;
@endphp

@if($isCompact)
    <!-- COMPACT SPOUSE MODE -->
    <div class="tree-node-card relative {{ $theme['card'] }} rounded-xl border shadow-sm hover:shadow-md cursor-pointer px-2.5 py-1.5 flex items-center gap-2 transition shrink-0 min-w-[120px]"
         wire:click="showMemberDetails({{ $spouse->id }})"
         title="View {{ $spouse->full_name }} ({{ $badgeText }})">
        <img src="{{ $spouse->avatar_url }}"
             alt="{{ $spouse->full_name }}"
             class="w-7 h-7 rounded-full object-cover ring-2 {{ $theme['ring'] }}">
        <div class="text-left leading-tight truncate">
            <p class="text-xs font-bold {{ $theme['name'] }} truncate">{{ $spouse->full_name }}</p>
            <p class="text-[8px] font-bold {{ $theme['subtext'] }} truncate">{{ $badgeText }}</p>
        </div>
    </div>
@else
    <!-- DETAILED SPOUSE MODE -->
    <div class="tree-node-card relative {{ $theme['card'] }} rounded-2xl border shadow-sm hover:shadow-md cursor-pointer w-36 sm:w-40 transition shrink-0"
         wire:click="showMemberDetails({{ $spouse->id }})"
         title="View {{ $spouse->full_name }} ({{ $badgeText }})">

        <div class="h-1.5 rounded-t-2xl {{ $theme['accent'] }}"></div>

        <div class="p-2.5 flex flex-col items-center text-center gap-1.5">
            <div class="relative">
                <img src="{{ $spouse->avatar_url }}"
                     alt="{{ $spouse->full_name }}"
                     class="w-11 h-11 rounded-full object-cover ring-2 ring-offset-1 {{ $theme['ring'] }}">
                @if(!$spouse->death_date)
                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 {{ $theme['dot'] }} border-2 border-white rounded-full"
                          title="Living"></span>
                @endif
            </div>

            <div>
                <p class="text-xs font-bold {{ $theme['name'] }} leading-tight line-clamp-1">{{ $spouse->full_name }}</p>
                @if($spouse->birth_year)
                    <p class="text-[9px] {{ $theme['subtext'] }} font-medium mt-0.5">
                        b. {{ $spouse->birth_year }}{{ $spouse->death_date ? ' – d. ' . $spouse->death_year : '' }}
                    </p>
                @endif
            </div>

            <span class="inline-block px-2 py-0.5 rounded-full text-[9px] font-bold border {{ $theme['badge'] }}">
                {{ $badgeText }}
            </span>

            <button class="w-full text-[10px] font-semibold py-1 rounded-lg border {{ $theme['button'] }} transition mt-0.5"
                    wire:click.stop="showMemberDetails({{ $spouse->id }})">
                Details
            </button>
        </div>
    </div>
@endif
