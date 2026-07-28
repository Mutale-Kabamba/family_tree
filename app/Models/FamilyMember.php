<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'created_by_user_id',
        'first_name',
        'last_name',
        'maiden_name',
        'gender',
        'birth_date',
        'death_date',
        'bio',
        'avatar_path',
        'generation_level',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'death_date' => 'date',
        'generation_level' => 'integer',
    ];

    protected $appends = [
        'full_name',
        'descendant_count',
        'generation_role_name',
    ];

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getBirthYearAttribute(): ?string
    {
        return $this->birth_date?->format('Y');
    }

    public function getDeathYearAttribute(): ?string
    {
        return $this->death_date?->format('Y');
    }

    public function getMaxDescendantDepth(): int
    {
        $children = $this->children;
        if ($children->isEmpty()) {
            return 0;
        }

        $maxChildDepth = 0;
        foreach ($children as $child) {
            $depth = $child->getMaxDescendantDepth();
            if ($depth > $maxChildDepth) {
                $maxChildDepth = $depth;
            }
        }

        return 1 + $maxChildDepth;
    }

    public function getDynamicRoleAttribute(): string
    {
        $depth = $this->getMaxDescendantDepth();
        $gender = strtolower($this->gender ?? '');

        if ($depth === 0) {
            return match ($gender) {
                'male'   => 'Child — Son',
                'female' => 'Child — Daughter',
                default  => 'Child',
            };
        }

        if ($depth === 1) {
            return match ($gender) {
                'male'   => 'Parent — Dad',
                'female' => 'Parent — Mom',
                default  => 'Parent',
            };
        }

        if ($depth === 2) {
            return match ($gender) {
                'male'   => 'Grandparent — Grandpa',
                'female' => 'Grandparent — Grandma',
                default  => 'Grandparent',
            };
        }

        if ($depth === 3) {
            return match ($gender) {
                'male'   => 'Great-Grandparent — Great-Grandpa',
                'female' => 'Great-Grandparent — Great-Grandma',
                default  => 'Great-Grandparent',
            };
        }

        $greats = str_repeat('Great-', $depth - 2);
        $prefix = $greats . 'Grandparent';
        $title = match ($gender) {
            'male'   => $greats . 'Grandpa',
            'female' => $greats . 'Grandma',
            default  => $prefix,
        };

        return "{$prefix} — {$title}";
    }

    public function getGenerationRoleNameAttribute(): string
    {
        return $this->dynamic_role;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(
            FamilyMember::class,
            'parent_child',
            'child_id',
            'parent_id'
        )->withPivot('relationship_type')->withTimestamps();
    }

    public function children(): BelongsToMany
    {
        return $this->belongsToMany(
            FamilyMember::class,
            'parent_child',
            'parent_id',
            'child_id'
        )->withPivot('relationship_type')->withTimestamps();
    }

    public function partnershipsAsPerson1(): HasMany
    {
        return $this->hasMany(Partnership::class, 'person_1_id');
    }

    public function partnershipsAsPerson2(): HasMany
    {
        return $this->hasMany(Partnership::class, 'person_2_id');
    }

    public function getSpousesAttribute(): Collection
    {
        $partners = collect();
        $addedIds = [];

        // 1. Formal partnerships (married, divorced, widowed, partner)
        $p1 = Partnership::with('person2')->where('person_1_id', $this->id)->get();
        foreach ($p1 as $p) {
            if ($p->person2) {
                $partners->push([
                    'member'        => $p->person2,
                    'status'        => $p->status ?? 'married',
                    'marriage_date' => $p->marriage_date,
                    'is_formal'     => true,
                ]);
                $addedIds[] = $p->person2->id;
            }
        }

        $p2 = Partnership::with('person1')->where('person_2_id', $this->id)->get();
        foreach ($p2 as $p) {
            if ($p->person1) {
                $partners->push([
                    'member'        => $p->person1,
                    'status'        => $p->status ?? 'married',
                    'marriage_date' => $p->marriage_date,
                    'is_formal'     => true,
                ]);
                $addedIds[] = $p->person1->id;
            }
        }

        // 2. Co-parents via parent_child table (had kids with, but not married)
        $childrenIds = $this->children()->pluck('family_members.id');
        if ($childrenIds->isNotEmpty()) {
            $coParentIds = \Illuminate\Support\Facades\DB::table('parent_child')
                ->whereIn('child_id', $childrenIds)
                ->where('parent_id', '!=', $this->id)
                ->pluck('parent_id')
                ->unique();

            foreach ($coParentIds as $coId) {
                if (!in_array($coId, $addedIds)) {
                    $coMember = FamilyMember::find($coId);
                    if ($coMember) {
                        $partners->push([
                            'member'        => $coMember,
                            'status'        => 'partner', // Unmarried partner / co-parent
                            'marriage_date' => null,
                            'is_formal'     => false,
                        ]);
                        $addedIds[] = $coId;
                    }
                }
            }
        }

        return $partners;
    }

    public function getDescendantCountAttribute(): int
    {
        $count = 0;
        $children = $this->children;
        $count += $children->count();

        foreach ($children as $child) {
            $count += $child->descendant_count;
        }

        return $count;
    }

    public function getDirectLineage(): array
    {
        $lineage = [];
        $current = $this;

        while ($current) {
            array_unshift($lineage, [
                'id' => $current->id,
                'name' => $current->full_name,
                'role' => $current->generation_role_name,
            ]);
            $parent = $current->parents()->first();
            $current = $parent;
        }

        return $lineage;
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar_path) {
            return asset('storage/' . $this->avatar_path);
        }

        $initials = strtoupper(substr($this->first_name ?? '?', 0, 1) . substr($this->last_name ?? '', 0, 1));

        [$from, $to] = match (strtolower($this->gender ?? '')) {
            'male'   => ['4F46E5', '7C3AED'], // Indigo → Violet
            'female' => ['EC4899', 'F43F5E'], // Pink → Rose
            default  => ['8B5CF6', '6366F1'], // Violet → Indigo
        };

        $gid = 'g' . ($this->id ?? rand(1000, 9999));
        $svg  = '<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128">';
        $svg .= '<defs><linearGradient id="' . $gid . '" x1="0%" y1="0%" x2="100%" y2="100%">';
        $svg .= '<stop offset="0%" stop-color="#' . $from . '"/>';
        $svg .= '<stop offset="100%" stop-color="#' . $to . '"/>';
        $svg .= '</linearGradient></defs>';
        $svg .= '<rect width="128" height="128" rx="64" fill="url(#' . $gid . ')"/>';
        $svg .= '<text x="64" y="64" dominant-baseline="central" text-anchor="middle" font-family="Inter,system-ui,sans-serif" font-size="46" font-weight="700" fill="#fff">' . htmlspecialchars($initials) . '</text>';
        $svg .= '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public function scopeGeneration($query, int $level)
    {
        return $query->where('generation_level', $level);
    }
}
