<?php

namespace App\Http\Controllers;

use App\Models\VideoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VideoRequestController extends Controller
{
    public function index()
    {
        $requests = VideoRequest::with(['user', 'video'])->latest()->get();

        return view('admin.requests.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'video_id' => ['required', 'exists:videos,id']
        ]);

        $existingRequest = VideoRequest::where('user_id', Auth::id())
            ->where('video_id', $request->video_id)
            ->where(function($query) {
                $query->where('status', 'pending')
                    ->orWhere(function($q) {
                        $q->where('status', 'approved')
                            ->where('expires_at', '>', Carbon::now());
                    });
            })->first();

        if ($existingRequest) {
            return redirect()->back()->with('error', 'Anda sudah memiliki akses atau request yang sedang diproses untuk video ini.');
        }

        VideoRequest::create([
            'user_id' => Auth::id(),
            'video_id' => $request->video_id,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Request berhasil dikirim. Menunggu persetujuan Admin.');
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'expires_at' => ['required', 'date', 'after:now'],
        ]);

        $videoRequest = VideoRequest::findOrFail($id);

        $videoRequest->update([
            'status' => 'approved',
            'expires_at' => Carbon::parse($request->expires_at),
        ]);

        return redirect()->back()->with('success', 'Akses video disetujui.');
    }

    public function reject($id)
    {
        $videoRequest = VideoRequest::findOrFail($id);

        $videoRequest->update([
            'status' => 'rejected'
        ]);

        return redirect()->back()->with('success', 'Request ditolak.');
    }
}
