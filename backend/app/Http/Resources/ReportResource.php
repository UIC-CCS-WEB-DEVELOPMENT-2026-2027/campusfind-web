<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => (string) $this->id,
            'type' => $this->type,
            'name' => $this->name,
            'category' => $this->category,
            'location' => $this->location,
            'dateValue' => $this->occurred_at?->toIso8601String(),
            'date' => $this->occurred_at?->format('M j, Y g:i A'),
            'description' => $this->description,
            'image' => $this->photo_path ? Storage::disk('public')->url($this->photo_path) : '',
            'icon' => $this->type === 'Found' ? '📦' : '🔎',
            'color' => 'lavender',
            'status' => $this->status,
            'isListed' => $this->is_listed,
            'ownerId' => (int) $this->user_id,
        ];
    }
}
