<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TeamMemberController extends Controller
{
    public function index()
    {
        try {
            $members = TeamMember::ordered()->get();
        } catch (\Throwable $e) {
            $members = collect();
        }

        $stats = [
            'total' => $members->count(),
            'active' => $members->where('is_active', true)->count(),
        ];

        return view('admin.team.index', compact('members', 'stats'));
    }

    public function create()
    {
        return view('admin.team.form', [
            'member' => new TeamMember([
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable'],
        ]);

        $imagePath = $validated['image'] ?? null;
        if ($request->hasFile('image_file')) {
            $imagePath = $this->uploadPhoto($request->file('image_file'));
        }

        TeamMember::create([
            'name' => $validated['name'],
            'designation' => $validated['designation'],
            'image' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.team.index')->with('success', 'Team member added successfully.');
    }

    public function edit(TeamMember $team)
    {
        return view('admin.team.form', [
            'member' => $team,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, TeamMember $team)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable'],
        ]);

        $imagePath = $validated['image'] ?? $team->image;
        if ($request->hasFile('image_file')) {
            $this->deleteLocalUpload($team->image);
            $imagePath = $this->uploadPhoto($request->file('image_file'));
        }

        $team->update([
            'name' => $validated['name'],
            'designation' => $validated['designation'],
            'image' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
    }

    public function toggle(TeamMember $team)
    {
        $team->update(['is_active' => !$team->is_active]);
        return back()->with('success', $team->name . ' is now ' . ($team->is_active ? 'visible' : 'hidden') . ' on the home page.');
    }

    public function destroy(TeamMember $team)
    {
        $this->deleteLocalUpload($team->image);
        $team->delete();
        return back()->with('success', 'Team member deleted successfully.');
    }

    protected function uploadPhoto($file): string
    {
        $dir = public_path('uploads/team');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $fileName = 'team_' . time() . '_' . ($baseName ?: 'member') . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $fileName);

        return 'uploads/team/' . $fileName;
    }

    protected function deleteLocalUpload(?string $path): void
    {
        if ($path && Str::startsWith(ltrim($path, '/'), 'uploads/team/')) {
            $full = public_path(ltrim($path, '/'));
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
