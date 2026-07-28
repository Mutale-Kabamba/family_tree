<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partnership extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_1_id',
        'person_2_id',
        'status',
        'marriage_date',
    ];

    protected $casts = [
        'marriage_date' => 'date',
    ];

    public function person1(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'person_1_id');
    }

    public function person2(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'person_2_id');
    }
}
