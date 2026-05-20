<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::with('category')->latest()->get();

        if (Auth::user()->role === 'admin') {
            return view('admin.videos.index', compact('videos'));
        }

        return view('customer.videos.index', compact('videos'));
    }

    public function show(Video $video)
    {
        $userRequest = $video->requests()
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('videos.show', compact('video', 'userRequest'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'video_file' => ['required', 'file', 'mimes:mp4,mkv,avi', 'max:51200']
        ]);

        if ($request->hasFile('video_file')) {
            $filePath = $request->file('video_file')->store('videos', 'public');

            Video::create([
                'title' => $request->title,
                'category_id' => $request->category_id,
                'description' => $request->description,
                'file_path' => $filePath,
            ]);

            return redirect()->back()->with('success', 'Video berhasil diunggah!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah video.');
    }

    public function update(Request $request, Video $video)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,mkv,avi', 'max:51200'],
        ]);

        $data = [
            'title' => $request->title,
            'category_id' => $request->category_id,
            'description' => $request->description,
        ];

        if ($request->hasFile('video_file')) {
            if (Storage::disk('public')->exists($video->file_path)) {
                Storage::disk('public')->delete($video->file_path);
            }

            $data['file_path'] = $request->file('video_file')->store('videos', 'public');
        }

        $video->update($data);

        return redirect()->back()->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(Video $video)
    {
        if (Storage::disk('public')->exists($video->file_path)) {
            Storage::disk('public')->delete($video->file_path);
        }

        $video->delete();

        return redirect()->back()->with('success', 'Video berhasil dihapus.');
    }
}
