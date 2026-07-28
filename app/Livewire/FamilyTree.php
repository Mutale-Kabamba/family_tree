<?php

namespace App\Livewire;

use App\Models\FamilyMember;
use Livewire\Component;

class FamilyTree extends Component
{
    public string $searchQuery = '';
    public array $expandedNodes = [];
    public ?int $selectedMemberId = null;
    public ?array $modalData = null;
    public bool $compactView = false;
    public bool $showModal = false;
    public string $orientation = 'vertical'; // 'vertical' or 'horizontal'

    public function mount()
    {
        // Default: expand Level 1 nodes on initial load
        $level1Ids = FamilyMember::where('generation_level', 1)->pluck('id')->toArray();
        $this->expandedNodes = $level1Ids;
    }

    public function toggleCompactView(): void
    {
        $this->compactView = !$this->compactView;
    }

    public function toggleOrientation(): void
    {
        $this->orientation = $this->orientation === 'vertical' ? 'horizontal' : 'vertical';
    }

    public function exportTreeJson()
    {
        $members = FamilyMember::with(['parents', 'children', 'spouses'])->get()->map(function ($m) {
            return [
                'id'         => $m->id,
                'first_name' => $m->first_name,
                'last_name'  => $m->last_name,
                'gender'     => $m->gender,
                'birth_date' => $m->birth_date?->format('Y-m-d'),
                'death_date' => $m->death_date?->format('Y-m-d'),
                'bio'        => $m->bio,
                'role'       => $m->dynamic_role,
                'parents'    => $m->parents->pluck('id')->toArray(),
                'children'   => $m->children->pluck('id')->toArray(),
                'spouses'    => $m->spouses->map(fn($s) => ['id' => $s['member']->id, 'status' => $s['status']])->toArray(),
            ];
        });

        $jsonContent = json_encode([
            'app'          => 'GeneaTree',
            'exported_at'  => now()->toIso8601String(),
            'total_members'=> $members->count(),
            'members'      => $members,
        ], JSON_PRETTY_PRINT);

        return response()->streamDownload(function () use ($jsonContent) {
            echo $jsonContent;
        }, 'geneatree_family_heritage.json', [
            'Content-Type' => 'application/json',
        ]);
    }

    public function toggleNode(int $memberId): void
    {
        if (in_array($memberId, $this->expandedNodes)) {
            $this->expandedNodes = array_values(array_diff($this->expandedNodes, [$memberId]));
        } else {
            $this->expandedNodes[] = $memberId;
        }
    }

    public function updatedSearchQuery(): void
    {
        if (trim($this->searchQuery) !== '') {
            $matchingMembers = FamilyMember::where('first_name', 'like', '%' . $this->searchQuery . '%')
                ->orWhere('last_name', 'like', '%' . $this->searchQuery . '%')
                ->orWhere('maiden_name', 'like', '%' . $this->searchQuery . '%')
                ->get();

            $nodesToExpand = $this->expandedNodes;

            foreach ($matchingMembers as $member) {
                $lineage = $member->getDirectLineage();
                foreach ($lineage as $item) {
                    if (!in_array($item['id'], $nodesToExpand)) {
                        $nodesToExpand[] = $item['id'];
                    }
                }
            }

            $this->expandedNodes = array_values(array_unique($nodesToExpand));
        }
    }

    /**
     * Alias used by the tree-node partial (wire:click="showMemberDetails(id)")
     */
    public function showMemberDetails(int $memberId): void
    {
        $this->openDetailsModal($memberId);
    }

    public function openDetailsModal(int $memberId): void
    {
        $member = FamilyMember::with(['user', 'creator', 'parents', 'children'])->find($memberId);
        if (!$member) return;

        $roles = ['Grandparent', 'Parent / Aunt / Uncle', 'Child / Cousin', 'Great-Grandchild'];

        $this->selectedMemberId = $memberId;
        $this->modalData = [
            'id'               => $member->id,
            'full_name'        => $member->full_name,
            'first_name'       => $member->first_name,
            'last_name'        => $member->last_name,
            'maiden_name'      => $member->maiden_name,
            'gender'           => $member->gender,
            'birth_date'       => $member->birth_date?->format('F d, Y'),
            'birth_year'       => $member->birth_date?->format('Y'),
            'death_date'       => $member->death_date?->format('F d, Y'),
            'death_year'       => $member->death_date?->format('Y'),
            'bio'              => $member->bio,
            'generation_level' => $member->generation_level,
            'generation_role'  => $roles[$member->generation_level - 1] ?? 'Member',
            'avatar_url'       => $member->avatar_url,
            'parents'          => $member->parents->map(fn($p) => ['id' => $p->id, 'name' => $p->full_name])->toArray(),
            'spouses'          => $member->spouses->map(fn($s) => [
                'name'         => $s['member']->full_name,
                'status'       => ucfirst($s['status']),
                'marriage_date' => $s['marriage_date']?->format('Y'),
            ])->toArray(),
            'children'         => $member->children->map(fn($c) => ['id' => $c->id, 'name' => $c->full_name, 'gender' => $c->gender])->toArray(),
            'lineage'          => $member->getDirectLineage(),
        ];

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->selectedMemberId = null;
        $this->modalData = null;
    }

    public function render()
    {
        // Exclude members who are person_2 in a partnership with another generation 1 member (displayed beside their partner)
        $spouseIds = \App\Models\Partnership::pluck('person_2_id')->toArray();

        $rootMembers = FamilyMember::with(['children.children.children'])
            ->where('generation_level', 1)
            ->whereNotIn('id', $spouseIds)
            ->get();

        return view('livewire.family-tree', [
            'rootMembers'   => $rootMembers,
            'expandedNodes' => $this->expandedNodes,
            'compactView'   => $this->compactView,
            'orientation'   => $this->orientation,
            'showModal'     => $this->showModal,
        ]);
    }
}
