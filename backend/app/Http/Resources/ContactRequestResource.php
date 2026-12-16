<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $firstMessage = $this->messages->first();

        return [
            'id' => (string) $this->id,
            'reportId' => (string) $this->report_id,
            'reportName' => $this->report->name,
            'ownerEmail' => $this->report->user->email,
            'senderEmail' => $this->sender->email,
            'senderName' => $this->sender->name,
            'intent' => $this->report->type === 'Found' ? 'I think this is mine' : 'I found this item',
            'message' => $firstMessage?->message ?? '',
            'createdAt' => $this->created_at?->toIso8601String(),
            'relatedReportId' => $this->related_report_id ? (string) $this->related_report_id : '',
            'relatedReportName' => $this->relatedReport?->name ?? '',
            'relatedReportType' => $this->relatedReport?->type ?? '',
            'relatedOwnerEmail' => $this->relatedReport?->user?->email ?? '',
            'status' => $this->status,
            'messages' => $this->messages->map(fn ($message) => [
                'senderEmail' => $message->sender->email,
                'senderName' => $message->sender->name,
                'message' => $message->message,
                'createdAt' => $message->created_at?->toIso8601String(),
            ])->values(),
        ];
    }
}
