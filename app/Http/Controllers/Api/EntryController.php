<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Entry;
use App\Models\EntryMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EntryController extends Controller
{
    public function index()
    {
        $entries = Entry::with(['media', 'comments'])->orderBy('entry_date', 'desc')->get();
        return response()->json($entries);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'entry_date' => 'required|date',
            'story' => 'required|string',
            'media' => 'nullable|array',
            'media.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,mov|max:20480',
        ]);

        $entry = Entry::create($request->only('title', 'entry_date', 'story'));

        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $path = $file->store('media', 'public');
                $entry->media()->create([
                    'image_path' => $path,
                    'media_type' => str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image',
                ]);
            }
        }
        
        return response()->json($entry->load('media'), 201);
    }

    public function update(Request $request, Entry $entry)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'entry_date' => 'required|date',
            'story' => 'required|string',
            'media_to_delete' => 'nullable|array',
            'media_to_delete.*' => 'string',
            'new_media' => 'nullable|array',
            'new_media.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,mov|max:20480',
        ]);
        
        // 1. Update text fields
        $entry->update($request->only('title', 'entry_date', 'story'));

        // 2. Delete media marked for removal
        if ($request->has('media_to_delete')) {
            foreach ($request->input('media_to_delete') as $path) {
                EntryMedia::where('image_path', $path)->where('entry_id', $entry->id)->delete();
                Storage::disk('public')->delete($path);
            }
        }

        // 3. Add any new media files
        if ($request->hasFile('new_media')) {
            foreach ($request->file('new_media') as $file) {
                $path = $file->store('media', 'public');
                $entry->media()->create([
                    'image_path' => $path,
                    'media_type' => str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image',
                ]);
            }
        }
        
        return response()->json($entry->load('media'));
    }

    public function destroy(Entry $entry)
    {
        $entry->delete();
        return response()->json(null, 204);
    }
}