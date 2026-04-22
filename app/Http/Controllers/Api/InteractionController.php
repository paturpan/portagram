<?php

namespace App\Http\Controllers\Api;

use App\Models\Like;
use App\Models\Rating;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class InteractionController extends Controller
{
    public function like(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'posting_id' => 'required|exists:posting_laporan_kerusakan,id',
        ]);
        $like = Like::firstOrCreate([
            'user_id' => $user->id,
            'posting_id' => $request->posting_id,
        ]);
        return response()->json(['status' => 'success', 'data' => $like]);
    }

    public function unlike(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'posting_id' => 'required|exists:posting_laporan_kerusakan,id',
        ]);
        Like::where('user_id', $user->id)->where('posting_id', $request->posting_id)->delete();
        return response()->json(['status' => 'success']);
    }

    public function comment(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'posting_id' => 'required|exists:posting_laporan_kerusakan,id',
            'komentar' => 'required|string',
        ]);
        $comment = Comment::create([
            'user_id' => $user->id,
            'posting_id' => $request->posting_id,
            'komentar' => $request->komentar,
        ]);
        return response()->json(['status' => 'success', 'data' => $comment]);
    }

    public function rating(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'posting_id' => 'required|exists:posting_laporan_kerusakan,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);
        $rating = Rating::updateOrCreate(
            [
                'user_id' => $user->id,
                'posting_id' => $request->posting_id,
            ],
            [
                'rating' => $request->rating,
            ]
        );
        return response()->json(['status' => 'success', 'data' => $rating]);
    }
}
