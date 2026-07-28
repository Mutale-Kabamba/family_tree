<?php

namespace App\Filament\Widgets;

use App\Models\FamilyMember;
use App\Models\Partnership;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $user   = auth()->user();
        $member = $user?->familyMember;

        // ── Lineage stats ──
        $totalMembers      = FamilyMember::count();
        $livingMembers     = FamilyMember::whereNull('death_date')->count();
        $deceasedMembers   = FamilyMember::whereNotNull('death_date')->count();
        $totalGenerations  = FamilyMember::max('generation_level') ?? 0;
        $totalPartnerships = Partnership::count();

        // ── My Family stats ──
        $myChildrenCount  = $member ? $member->children()->count() : 0;
        $myDescendants    = $member ? $member->descendant_count : 0;
        $mySpousesCount   = $member ? $member->spouses->count() : 0;
        $myRole           = $member ? $member->dynamic_role : 'N/A';

        return [
            Stat::make('Family Members', $totalMembers)
                ->description("{$totalGenerations} generations")
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make('Living', $livingMembers)
                ->description("{$deceasedMembers} deceased")
                ->descriptionIcon('heroicon-m-heart')
                ->color('success'),

            Stat::make('Partnerships', $totalPartnerships)
                ->description('Marriages & unions')
                ->descriptionIcon('heroicon-m-heart')
                ->color('danger'),

            Stat::make('My Role', $myRole)
                ->description("Gen {$user?->generation_level}")
                ->descriptionIcon('heroicon-m-identification')
                ->color('info'),

            Stat::make('My Children', $myChildrenCount)
                ->description("{$myDescendants} total descendants")
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('primary'),

            Stat::make('My Partners', $mySpousesCount)
                ->description('Spouse & partner links')
                ->descriptionIcon('heroicon-m-heart')
                ->color('danger'),
        ];
    }
}
