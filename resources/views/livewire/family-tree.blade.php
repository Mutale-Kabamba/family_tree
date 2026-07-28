<div class="space-y-6"
     x-data="{
         zoomLevel: 100,
         isFullscreen: false,
         zoomIn() { if (this.zoomLevel < 170) this.zoomLevel += 15 },
         zoomOut() { if (this.zoomLevel > 40) this.zoomLevel -= 15 },
         resetZoom() { this.zoomLevel = 100 },
         toggleFullscreen() {
             let elem = $refs.canvasBox;
             if (!document.fullscreenElement) {
                 elem.requestFullscreen().catch(err => alert('Fullscreen not supported'));
                 this.isFullscreen = true;
             } else {
                 document.exitFullscreen();
                 this.isFullscreen = false;
             }
         },
         downloadPng() {
             let target = $refs.treeContainer;
             html2canvas(target, {
                 scale: 2,
                 backgroundColor: '#ffffff',
                 useCORS: true,
                 logging: false
             }).then(canvas => {
                 let link = document.createElement('a');
                 link.download = 'geneatree_family_heritage.png';
                 link.href = canvas.toDataURL('image/png');
                 link.click();
             });
         }
     }">

    <!-- ====== CONTROLS BAR & TOOLBAR ====== -->
    <div class="bg-white rounded-2xl border border-tree-200 shadow-sm p-4 sm:p-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

            <!-- Partner Roles & Legend -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="font-bold text-tree-900 mr-1">Partner Status:</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-100 text-rose-700 font-semibold border border-rose-200">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span> Married
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-semibold border border-amber-300">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Co-Parent
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-semibold border border-slate-200">
                    <span class="w-2 h-2 rounded-full bg-slate-500"></span> Ex-Spouse
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-indigo-100 text-indigo-700 font-semibold border border-indigo-200">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Widowed
                </span>
            </div>

            <!-- Search Bar -->
            <div class="relative w-full lg:w-72">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-tree-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input
                    type="text"
                    wire:model.live.debounce.300ms="searchQuery"
                    placeholder="Search family member..."
                    class="w-full pl-9 pr-9 py-2.5 bg-tree-50 border border-tree-200 rounded-xl text-sm text-tree-900 placeholder-tree-400 focus:outline-none focus:ring-2 focus:ring-tree-500 focus:border-transparent transition"
                >
                @if($searchQuery)
                    <button wire:click="$set('searchQuery', '')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-tree-400 hover:text-tree-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                @endif
            </div>

        </div>
    </div>

    <!-- ====== TREE CANVAS BOX ====== -->
    <div x-ref="canvasBox" class="bg-white rounded-2xl border border-tree-200 shadow-sm overflow-hidden relative">

        <!-- Interactive Canvas Floating Controls -->
        <div class="bg-gradient-to-r from-tree-900 via-tree-800 to-tree-900 px-4 py-3 flex flex-wrap items-center justify-between gap-3 z-30 relative border-b border-tree-700">

            <div class="flex items-center gap-2">
                <h2 class="text-white font-bold text-sm sm:text-base tracking-wide flex items-center gap-2">
                    <svg class="w-5 h-5 text-tree-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Interactive Family Tree
                </h2>

                <!-- Zoom badge -->
                <span class="px-2 py-0.5 rounded-full bg-tree-700 text-tree-200 text-xs font-bold" x-text="zoomLevel + '%'"></span>
            </div>

            <!-- Toolbar Buttons -->
            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">

                <!-- Zoom Out -->
                <button @click="zoomOut()"
                        title="Zoom Out"
                        class="p-2 rounded-lg bg-tree-800 hover:bg-tree-700 text-white text-xs font-semibold border border-tree-600 transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                </button>

                <!-- Zoom In -->
                <button @click="zoomIn()"
                        title="Zoom In"
                        class="p-2 rounded-lg bg-tree-800 hover:bg-tree-700 text-white text-xs font-semibold border border-tree-600 transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>

                <!-- Reset Zoom -->
                <button @click="resetZoom()"
                        title="Reset & Center Tree"
                        class="px-2.5 py-1.5 rounded-lg bg-tree-800 hover:bg-tree-700 text-white text-xs font-semibold border border-tree-600 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-tree-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span class="hidden sm:inline">Reset</span>
                </button>

                <div class="w-px h-5 bg-tree-700 mx-1 hidden sm:block"></div>

                <!-- Toggle Card Compact/Detailed View -->
                <button wire:click="toggleCompactView"
                        title="Toggle Card View Mode"
                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border transition flex items-center gap-1
                            {{ $compactView ? 'bg-tree-400 text-tree-950 border-tree-300 font-bold' : 'bg-tree-800 text-white border-tree-600 hover:bg-tree-700' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    <span>{{ $compactView ? 'Compact' : 'Detailed' }}</span>
                </button>

                <!-- Toggle Tree Orientation (Vertical / Horizontal) -->
                <button wire:click="toggleOrientation"
                        title="Toggle Tree Orientation"
                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border transition flex items-center gap-1 bg-tree-800 text-white border-tree-600 hover:bg-tree-700">
                    <svg class="w-3.5 h-3.5 text-tree-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    <span class="capitalize">{{ $orientation }}</span>
                </button>

                <div class="w-px h-5 bg-tree-700 mx-1 hidden sm:block"></div>

                <!-- Export PNG Image Button -->
                <button @click="downloadPng()"
                        title="Export Family Tree as PNG Image"
                        class="px-2.5 py-1.5 rounded-lg bg-tree-600 hover:bg-tree-500 text-white text-xs font-semibold border border-tree-500 transition flex items-center gap-1 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Export PNG</span>
                </button>

                <!-- Export JSON Backup Data Button -->
                <button wire:click="exportTreeJson"
                        title="Export Family Tree Data as JSON"
                        class="px-2.5 py-1.5 rounded-lg bg-tree-700 hover:bg-tree-600 text-tree-100 text-xs font-semibold border border-tree-600 transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>JSON</span>
                </button>

                <!-- Fullscreen Toggle Button -->
                <button @click="toggleFullscreen()"
                        title="Toggle Fullscreen Canvas"
                        class="p-2 rounded-lg bg-tree-800 hover:bg-tree-700 text-white text-xs font-semibold border border-tree-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0-4l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                </button>

            </div>
        </div>

        <!-- Tree Canvas Container (Zoomable & Pannable) -->
        <div class="p-4 sm:p-8 lg:p-12 min-h-[500px] overflow-auto touch-auto select-none bg-tree-50/50"
             x-ref="treeContainer">
            <div class="transition-transform duration-200 ease-out transform-gpu origin-top"
                 :style="{ transform: 'scale(' + (zoomLevel / 100) + ')' }">
                <div class="flex {{ $orientation === 'horizontal' ? 'flex-row items-center gap-12' : 'flex-col items-center' }} min-w-max">
                    @forelse($rootMembers as $root)
                        @include('livewire.partials.tree-node', ['member' => $root, 'level' => 1])
                    @empty
                        <div class="py-20 text-center">
                            <div class="w-20 h-20 rounded-full bg-tree-100 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-tree-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </div>
                            <p class="text-tree-700 font-semibold text-lg">No Family Members Found</p>
                            <p class="text-tree-400 text-sm mt-1">Seed the database or add members via the Admin panel.</p>
                            <a href="/admin" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-tree-600 hover:bg-tree-700 text-white text-sm font-semibold rounded-xl transition">
                                Open Admin Panel
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- ====== MEMBER DETAILS MODAL ====== -->
    @if($showModal && $modalData)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4" x-data>
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-tree-900/60 modal-backdrop" wire:click="closeModal"></div>

        <!-- Modal Panel -->
        <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-tree-200 overflow-hidden animate-fade-in my-auto">

            <!-- Modal Header -->
            <div class="relative bg-gradient-to-r from-tree-700 to-tree-600 px-5 sm:px-6 py-5">
                <button wire:click="closeModal" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 flex items-center justify-center text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="flex items-center gap-4">
                    <div class="relative shrink-0">
                        <img src="{{ $modalData['avatar_url'] }}"
                             alt="{{ $modalData['full_name'] }}"
                             class="w-16 h-16 rounded-full border-3 border-white shadow-lg object-cover">
                        @if(!$modalData['death_date'])
                            <span class="absolute -bottom-1 -right-1 w-5 h-5 bg-tree-400 border-2 border-white rounded-full"></span>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-white leading-tight">{{ $modalData['full_name'] }}</h3>
                        @if($modalData['maiden_name'])
                            <p class="text-tree-200 text-xs font-medium">née {{ $modalData['maiden_name'] }}</p>
                        @endif
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-tree-100 text-tree-800 border border-tree-200">
                            {{ $modalData['generation_role'] }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-5 sm:p-6 space-y-5 max-h-[60vh] overflow-y-auto">

                <!-- Dates -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-tree-50 rounded-xl p-3.5 border border-tree-100">
                        <p class="text-[10px] font-bold text-tree-500 uppercase tracking-wider mb-1">Born</p>
                        <p class="text-sm font-semibold text-tree-800">{{ $modalData['birth_date'] ?? 'Unknown' }}</p>
                    </div>
                    <div class="bg-tree-50 rounded-xl p-3.5 border border-tree-100">
                        <p class="text-[10px] font-bold text-tree-500 uppercase tracking-wider mb-1">{{ $modalData['death_date'] ? 'Died' : 'Status' }}</p>
                        <p class="text-sm font-semibold text-tree-800">{{ $modalData['death_date'] ?? 'Living ✓' }}</p>
                    </div>
                </div>

                <!-- Bio -->
                @if($modalData['bio'])
                <div>
                    <p class="text-[10px] font-bold text-tree-500 uppercase tracking-wider mb-2">Biography</p>
                    <p class="text-sm text-tree-700 bg-tree-50 rounded-xl p-4 border border-tree-100 leading-relaxed">{{ $modalData['bio'] }}</p>
                </div>
                @endif

                <!-- Spouses & Partners -->
                <div>
                    <p class="text-[10px] font-bold text-tree-500 uppercase tracking-wider mb-2">Spouses & Partners</p>
                    @if(count($modalData['spouses']) > 0)
                        <div class="space-y-2">
                            @foreach($modalData['spouses'] as $sp)
                                <div class="flex items-center justify-between p-3 bg-rose-50 border border-rose-100 rounded-xl">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-rose-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                                        <span class="text-sm font-semibold text-tree-800">{{ $sp['name'] }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-rose-600">{{ $sp['status'] }}</span>
                                        @if($sp['marriage_date'])
                                            <span class="text-xs text-tree-400 block">{{ $sp['marriage_date'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-tree-400 italic">No partners recorded.</p>
                    @endif
                </div>

                <!-- Lineage -->
                <div>
                    <p class="text-[10px] font-bold text-tree-500 uppercase tracking-wider mb-2">Ancestral Lineage Path</p>
                    <div class="flex flex-wrap items-center gap-1.5 bg-tree-50 rounded-xl p-3.5 border border-tree-100">
                        @foreach($modalData['lineage'] as $ancestor)
                            <span class="text-xs font-semibold text-tree-700">{{ $ancestor['name'] }}</span>
                            @if(!$loop->last)
                                <svg class="w-3 h-3 text-tree-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Children -->
                @if(count($modalData['children']) > 0)
                <div>
                    <p class="text-[10px] font-bold text-tree-500 uppercase tracking-wider mb-2">Offspring ({{ count($modalData['children']) }})</p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($modalData['children'] as $child)
                            <div class="flex items-center gap-2 p-2.5 bg-tree-50 rounded-lg border border-tree-100">
                                <div class="w-2 h-2 rounded-full flex-shrink-0
                                    @if($child['gender'] == 'male') bg-blue-400
                                    @elseif($child['gender'] == 'female') bg-rose-400
                                    @else bg-purple-400 @endif"></div>
                                <span class="text-xs font-semibold text-tree-800 truncate">{{ $child['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-tree-50 border-t border-tree-100 flex justify-end">
                <button wire:click="closeModal"
                    class="px-5 py-2 bg-tree-700 hover:bg-tree-800 text-white text-sm font-bold rounded-xl transition">
                    Close
                </button>
            </div>
        </div>
    </div>
    @endif

</div>
