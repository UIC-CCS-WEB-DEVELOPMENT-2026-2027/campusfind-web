<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContactRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'sender_id',
        'related_report_id',
        'status',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function relatedReport(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'related_report_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ContactMessage::class)->orderBy('created_at');
    }
}
