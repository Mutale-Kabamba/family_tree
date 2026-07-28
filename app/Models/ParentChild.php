<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParentChild extends Model
{
    use HasFactory;

    protected $table = 'parent_child';

    protected $fillable = [
        'parent_id',
        'child_id',
        'relationship_type',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'parent_id');
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'child_id');
    }
}
