<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactRequestResource;
use App\Models\ContactRequest;
use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ContactRequestController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $threads = ContactRequest::query()
            ->where('sender_id', $userId)
            ->orWhereHas('report', fn (Builder $query) => $query->where('user_id', $userId))
            ->orWhereHas('relatedReport', fn (Builder $query) => $query->where('user_id', $userId))
            ->with(['report.user', 'relatedReport.user', 'sender', 'messages.sender'])
            ->latest('updated_at')
            ->get();

        return ContactRequestResource::collection($threads);
    }

    public function store(Request $request, Report $report)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'related_report_id' => ['nullable', 'integer', 'exists:reports,id'],
        ]);
        $user = $request->user();

        if ($report->user_id === $user->id) {
            throw ValidationException::withMessages([
                'report' => ['You cannot contact yourself about your own report.'],
            ]);
        }

        if (! $report->is_listed || in_array($report->status, ['Claimed', 'Delisted'], true)) {
            throw ValidationException::withMessages([
                'report' => ['This report is no longer accepting contact requests.'],
            ]);
        }

        $relatedReport = null;
        if (! empty($validated['related_report_id'])) {
            $relatedReport = Report::query()
                ->whereKey($validated['related_report_id'])
                ->where('user_id', $user->id)
                ->where('is_listed', true)
                ->first();

            if (! $relatedReport || $relatedReport->type === $report->type) {
                throw ValidationException::withMessages([
                    'related_report_id' => ['Choose one of your active reports of the opposite type.'],
                ]);
            }
        }

        $threadQuery = ContactRequest::query()
            ->where('report_id', $report->id)
            ->where('sender_id', $user->id)
            ->whereIn('status', ['Contacting', 'Matched']);

        if ($relatedReport) {
            $threadQuery->where('related_report_id', $relatedReport->id);
        } else {
            $threadQuery->whereNull('related_report_id');
        }

        $thread = DB::transaction(function () use ($threadQuery, $report, $user, $relatedReport, $validated): ContactRequest {
            $thread = $threadQuery->first();
            if (! $thread) {
                $thread = ContactRequest::create([
                    'report_id' => $report->id,
                    'sender_id' => $user->id,
                    'related_report_id' => $relatedReport?->id,
                    'status' => 'Contacting',
                ]);
            }

            $thread->messages()->create([
                'sender_id' => $user->id,
                'message' => trim($validated['message']),
            ]);
            $thread->touch();

            return $thread;
        });

        return (new ContactRequestResource(
            $thread->load(['report.user', 'relatedReport.user', 'sender', 'messages.sender']),
        ))->response()->setStatusCode(201);
    }

    public function storeMessage(Request $request, ContactRequest $contactRequest)
    {
        $this->ensureParticipant($request, $contactRequest);

        if (! in_array($contactRequest->status, ['Contacting', 'Matched'], true)) {
            throw ValidationException::withMessages([
                'conversation' => ['This conversation is closed to new messages.'],
            ]);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $contactRequest->messages()->create([
            'sender_id' => $request->user()->id,
            'message' => trim($validated['message']),
        ]);
        $contactRequest->touch();

        return new ContactRequestResource(
            $contactRequest->load(['report.user', 'relatedReport.user', 'sender', 'messages.sender']),
        );
    }

    public function updateStatus(Request $request, ContactRequest $contactRequest)
    {
        $this->ensureParticipant($request, $contactRequest);
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Matched,Claimed,Delisted'],
        ]);
        $status = $validated['status'];

        if (! in_array($contactRequest->status, ['Contacting', 'Matched'], true)
            && ! ($contactRequest->status === 'Delisted' && $status === 'Matched')) {
            throw ValidationException::withMessages([
                'status' => ['This conversation outcome can no longer be changed.'],
            ]);
        }

        DB::transaction(function () use ($contactRequest, $status): void {
            $reportIds = array_filter([
                $contactRequest->report_id,
                $contactRequest->related_report_id,
            ]);

            Report::whereIn('id', $reportIds)->update([
                'status' => $status,
                'is_listed' => $status !== 'Delisted',
            ]);

            $contactRequest->update(['status' => $status]);
        });

        return new ContactRequestResource(
            $contactRequest->load(['report.user', 'relatedReport.user', 'sender', 'messages.sender']),
        );
    }

    private function ensureParticipant(Request $request, ContactRequest $contactRequest): void
    {
        $contactRequest->loadMissing(['report', 'relatedReport']);
        $userId = $request->user()->id;
        $isParticipant = $contactRequest->sender_id === $userId
            || $contactRequest->report->user_id === $userId
            || $contactRequest->relatedReport?->user_id === $userId;

        if (! $isParticipant) {
            abort(403, 'You are not a participant in this conversation.');
        }
    }
}
