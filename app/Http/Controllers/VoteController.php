<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\UserVote;


class VoteController extends Controller {

    public function vote(Request $request) {

        $request->validate([
            'post_id' => 'required|integer',
            'type'    => 'required|in:up,down',
        ]);

        $userId = Auth::id();
        $postId = $request->post_id;
        $type   = $request->type;

        $existingVote = UserVote::where('user_id', $userId)
            ->where('post_id', $postId)
            ->first();

        ///// No vote yet → ADD vote
        if (!$existingVote) {

            UserVote::create([
                'user_id' => $userId,
                'post_id' => $postId,
                'vote'    => $type,
            ]);

            Http::post(env('WP_API') . '/pv/v1/vote', [
                'post_id' => $postId,
                'type'    => $type,
                'action'  => 'add',
            ]);
        }
        ///// Same vote clicked → REMOVE vote
        elseif ($existingVote->vote === $type) {

            $existingVote->delete();
            Http::post(env('WP_API') . '/pv/v1/vote', [
                'post_id' => $postId,
                'type'    => $type,
                'action'  => 'remove',
            ]);
        }
        ///// Opposite vote → SWITCH
        else {

            ///// Remove old vote
            Http::post(env('WP_API') . '/pv/v1/vote', [
                'post_id' => $postId,
                'type'    => $existingVote->vote,
                'action'  => 'remove',
            ]);

            ///// Update DB
            $existingVote->update(['vote' => $type]);
            Http::post(env('WP_API') . '/pv/v1/vote', [
                'post_id' => $postId,
                'type'    => $type,
                'action'  => 'add',
            ]);
        }

        ////// Apply current vote change in WordPress
        $latest = Http::get(env('WP_API') . '/wp/v2/posts/' . $postId)->json();

        return response()->json([
            'upvotes'   => $latest['votes']['upvotes'] ?? 0,
            'downvotes' => $latest['votes']['downvotes'] ?? 0,
        ]);
    }
}
