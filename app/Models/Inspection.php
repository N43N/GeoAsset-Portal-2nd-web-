<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'asset_id',
    'user_id',
    'condition_status',
    'remarks',
    'photo_path',
    'inspected_at',
])]
class Inspection extends Model
{
    protected function casts(): array
    {
        return [
            'inspected_at' => 'datetime',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

        public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
