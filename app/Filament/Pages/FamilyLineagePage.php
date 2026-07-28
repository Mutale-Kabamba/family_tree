<?php

namespace App\Filament\Pages;

use App\Models\FamilyMember;
use App\Models\Partnership;
use Filament\Pages\Page;

class FamilyLineagePage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-share';

    protected static ?string $navigationLabel = 'My Lineage';

    protected static ?string $title = 'My Lineage';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.family-lineage';

    public string $search = '';
    public string $filterGender = '';

    public function getViewData(): array
    {
        $query = FamilyMember::with([
            'parents',
            'children',
            'partnershipsAsPerson1.person2',
            'partnershipsAsPerson2.person1',
            'user',
        ]);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('first_name', 'like', "%{$this->search}%")
                  ->orWhere('last_name', 'like', "%{$this->search}%")
                  ->orWhere('maiden_name', 'like', "%{$this->search}%");
            });
        }

        if ($this->filterGender) {
            $query->where('gender', $this->filterGender);
        }

        $members = $query->orderBy('generation_level')->orderBy('first_name')->get();
        $byGeneration = $members->groupBy('generation_level');

        $totalMembers      = FamilyMember::count();
        $livingMembers     = FamilyMember::whereNull('death_date')->count();
        $totalPartnerships = Partnership::count();
        $maxGen            = FamilyMember::max('generation_level') ?? 0;

        return [
            'members'           => $members,
            'byGeneration'      => $byGeneration,
            'totalMembers'      => $totalMembers,
            'livingMembers'     => $livingMembers,
            'totalPartnerships' => $totalPartnerships,
            'maxGen'            => $maxGen,
        ];
    }
}
