<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MedicalTeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MedicalTeamController extends Controller
{
    /**
     * Public listing of active medical team members for the landing page.
     */
    public function publicIndex()
    {
        return response()->json([
            'data' => MedicalTeamMember::active()->ordered()->get(),
        ]);
    }

    /**
     * Admin listing of all medical team members (active and hidden).
     */
    public function index()
    {
        return response()->json([
            'data' => MedicalTeamMember::ordered()->get(),
        ]);
    }

    /**
     * Create a new doctor or healthcare worker card.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'title' => 'required|string|max:160',
            'department' => 'required|string|max:200',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'photo_url' => ['nullable', 'string', 'max:1000', 'regex:/^(https:\/\/.+|\/images\/[A-Za-z0-9_\-\/\.]+)$/'],
            'display_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable',
        ]);

        $photoUrl = $validated['photo_url'] ?? null;

        if ($request->hasFile('photo')) {
            $photoUrl = $this->savePhotoFile($request->file('photo'));
        }

        $member = MedicalTeamMember::create([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'department' => $validated['department'],
            'photo_url' => $photoUrl,
            'display_order' => isset($validated['display_order'])
                ? (int) $validated['display_order']
                : ((MedicalTeamMember::max('display_order') ?? 0) + 1),
            'is_active' => filter_var($request->input('is_active', true), FILTER_VALIDATE_BOOLEAN),
        ]);

        return response()->json([
            'message' => 'Medical team member added successfully.',
            'data' => $member,
        ], 201);
    }

    /**
     * Update an existing doctor or healthcare worker card.
     */
    public function update(Request $request, $id)
    {
        $member = MedicalTeamMember::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'title' => 'required|string|max:160',
            'department' => 'required|string|max:200',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'photo_url' => ['nullable', 'string', 'max:1000', 'regex:/^(https:\/\/.+|\/images\/[A-Za-z0-9_\-\/\.]+)$/'],
            'display_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable',
        ]);

        $photoUrl = $member->photo_url;

        if ($request->hasFile('photo')) {
            $this->deleteLocalPhotoIfOwned($member->photo_url);
            $photoUrl = $this->savePhotoFile($request->file('photo'));
        } elseif ($request->filled('photo_url')) {
            if ($request->input('photo_url') !== $member->photo_url) {
                $this->deleteLocalPhotoIfOwned($member->photo_url);
            }
            $photoUrl = $validated['photo_url'];
        }

        $member->update([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'department' => $validated['department'],
            'photo_url' => $photoUrl,
            'display_order' => isset($validated['display_order'])
                ? (int) $validated['display_order']
                : $member->display_order,
            'is_active' => $request->has('is_active')
                ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN)
                : $member->is_active,
        ]);

        return response()->json([
            'message' => 'Medical team member updated successfully.',
            'data' => $member,
        ]);
    }

    /**
     * Delete a doctor or healthcare worker card.
     */
    public function destroy($id)
    {
        $member = MedicalTeamMember::findOrFail($id);
        $this->deleteLocalPhotoIfOwned($member->photo_url);
        $member->delete();

        return response()->json([
            'message' => 'Medical team member removed successfully.',
        ]);
    }

    private function savePhotoFile($file): string
    {
        $dir = public_path('images/team');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'team_' . time() . '_' . Str::random(8) . '.' . $ext;
        $file->move($dir, $filename);

        return '/images/team/' . $filename;
    }

    private function deleteLocalPhotoIfOwned(?string $photoUrl): void
    {
        if (!$photoUrl || !str_starts_with($photoUrl, '/images/team/')) {
            return;
        }
        $fullPath = public_path(ltrim($photoUrl, '/'));
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
