<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'category',
        'location',
        'occurred_at',
        'description',
        'photo_path',
        'status',
        'is_listed',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'is_listed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
