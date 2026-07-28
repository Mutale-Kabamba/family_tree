@extends('layouts.app')

@section('content')
<div class="space-y-8 max-w-full">

    <!-- ====== HERO SECTION ====== -->
    <div class="text-center max-w-3xl mx-auto py-4 space-y-4">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-tree-100 border border-tree-200 text-tree-700 text-xs font-semibold uppercase tracking-wider mb-2">
            <svg class="w-3.5 h-3.5 text-tree-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
            Four Generation Heritage
        </div>
        <h1 class="text-4xl sm:text-5xl font-black text-tree-900 tracking-tight leading-tight">
            The Vance Family Tree
        </h1>
        <p class="text-tree-600 text-base sm:text-lg max-w-xl mx-auto">
            Explore four generations of family heritage. Click any member to expand their lineage and discover the full family story.
        </p>
    </div>

    <!-- ====== LIVEWIRE FAMILY TREE COMPONENT ====== -->
    <livewire:family-tree />
</div>
@endsection
