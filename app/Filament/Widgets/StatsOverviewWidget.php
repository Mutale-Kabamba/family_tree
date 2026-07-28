<?php

namespace App\Filament\Widgets;

use App\Models\FamilyMember;
use App\Models\Partnership;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        $member = $user?->familyMember;

        // Lineage Stats
        $totalMembers = FamilyMember::count();
        $livingMembers = FamilyMember::whereNull('death_date')->count();
        $totalGenerations = FamilyMember::max('generation_level') ?? 0;
        $totalPartnerships = Partnership::count();

        // My Family Stats
        $myChildrenCount = $member ? $member->children()->count() : 0;
        $myDescendants = $member ? $member->descendant_count : 0;
        $mySpousesCount = $member ? $member->spouses->count() : 0;
        $targetLevel = $user && $user->generation_level < 4 ? ($user->generation_level + 1) : 'N/A';

        return [
            // --- 1. Family Lineage Stats ---
            Stat::make('Lineage: Total Members', $totalMembers)
                ->description('System-wide family tree count')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Lineage: Living Relatives', $livingMembers)
                ->description('Active living relatives')
                ->descriptionIcon('heroicon-m-heart')
                ->color('emerald'),

            Stat::make('Lineage: Generations', "{$totalGenerations} Tiers")
                ->description('Deepest hierarchical level')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('purple'),

            // --- 2. My Family Stats ---
            Stat::make('My Family: Children', $myChildrenCount)
                ->description("Managed Level {$targetLevel} offspring")
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('info'),

            Stat::make('My Family: Descendants', $myDescendants)
                ->description('Total under your sub-tree branch')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('warning'),

            Stat::make('My Family: Spouses', $mySpousesCount)
                ->description('Partners linked to your node')
                ->descriptionIcon('heroicon-m-heart')
                ->color('rose'),
        ];
    }
}
