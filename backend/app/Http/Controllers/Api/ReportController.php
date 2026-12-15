<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        return ReportResource::collection(
            Report::with('user')
                ->where('is_listed', true)
                ->latest('occurred_at')
                ->get(),
        );
    }

    public function mine(Request $request)
    {
        return ReportResource::collection(
            $request->user()->reports()
                ->with('user')
                ->latest('occurred_at')
                ->get(),
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules($request));

        $report = $request->user()->reports()->create([
            'type' => $validated['type'],
            'name' => trim($validated['name']),
            'category' => trim($validated['category']),
            'location' => trim($validated['location']),
            'occurred_at' => $validated['occurred_at'],
            'description' => trim($validated['description']),
            'status' => 'In review',
            'is_listed' => true,
        ]);

        $this->savePhoto($request, $report, $validated);

        return (new ReportResource($report->load('user')))->response()->setStatusCode(201);
    }

    public function update(Request $request, Report $report)
    {
        $this->ensureOwner($request, $report);
        $validated = $request->validate($this->rules($request, $report));

        $report->update([
            'type' => $validated['type'],
            'name' => trim($validated['name']),
            'category' => trim($validated['category']),
            'location' => trim($validated['location']),
            'occurred_at' => $validated['occurred_at'],
            'description' => trim($validated['description']),
        ]);

        $this->savePhoto($request, $report, $validated);

        return new ReportResource($report->load('user'));
    }

    public function destroy(Request $request, Report $report)
    {
        $this->ensureOwner($request, $report);
        $photoPath = $report->photo_path;
        $report->delete();
        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return response()->noContent();
    }

    public function updateListing(Request $request, Report $report)
    {
        $this->ensureOwner($request, $report);
        $validated = $request->validate([
            'is_listed' => ['required', 'boolean'],
        ]);

        $isListed = (bool) $validated['is_listed'];
        $report->update([
            'is_listed' => $isListed,
            'status' => $isListed
                ? ($report->status === 'Claimed' ? 'Claimed' : 'In review')
                : 'Delisted',
        ]);

        return new ReportResource($report->load('user'));
    }

    private function rules(Request $request, ?Report $report = null): array
    {
        $hasExistingPhoto = $report?->photo_path && ! $request->boolean('remove_photo');
        $requiresPhoto = $request->input('type') === 'Found'
            && ! $request->hasFile('photo')
            && ! $hasExistingPhoto;

        return [
            'type' => ['required', 'string', 'in:Lost,Found'],
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:100'],
            'occurred_at' => ['required', 'date'],
            'description' => ['required', 'string', 'max:500'],
            'photo' => [$requiresPhoto ? 'required' : 'nullable', 'image', 'max:1024'],
            'remove_photo' => ['sometimes', 'boolean'],
        ];
    }

    private function savePhoto(Request $request, Report $report, array $validated): void
    {
        if ($request->hasFile('photo')) {
            $oldPhotoPath = $report->photo_path;
            $report->update([
                'photo_path' => $request->file('photo')->store('reports', 'public'),
            ]);
            if ($oldPhotoPath) {
                Storage::disk('public')->delete($oldPhotoPath);
            }
        } elseif (($validated['remove_photo'] ?? false) && $report->photo_path) {
            $oldPhotoPath = $report->photo_path;
            $report->update(['photo_path' => null]);
            Storage::disk('public')->delete($oldPhotoPath);
        }
    }

    private function ensureOwner(Request $request, Report $report): void
    {
        if ($report->user_id !== $request->user()->id) {
            abort(403, 'You can only manage your own reports.');
        }
    }
}
