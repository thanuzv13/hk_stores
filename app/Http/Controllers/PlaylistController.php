<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;

class PlaylistController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            // Only protect user actions, showShared is publicly accessible
            new \Illuminate\Routing\Controllers\Middleware('auth', except: ['showShared']),
        ];
    }

    /**
     * Display a listing of user playlists.
     */
    public function index()
    {
        $user = Auth::user();
        $playlists = $user->playlists()->withCount('songs')->orderBy('name', 'asc')->get();

        return view('playlists.index', compact('playlists'));
    }

    /**
     * Display the specified playlist.
     */
    public function show($id)
    {
        $playlist = Playlist::with('songs.author')->findOrFail($id);

        if ($playlist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('playlists.show', compact('playlist'));
    }

    /**
     * Show the edit form for the playlist.
     */
    public function edit($id)
    {
        $playlist = Playlist::findOrFail($id);

        if ($playlist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('playlists.edit', compact('playlist'));
    }

    /**
     * Update the specified playlist.
     */
    public function update(Request $request, $id)
    {
        $playlist = Playlist::findOrFail($id);

        if ($playlist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $playlist->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('playlists.show', $playlist->id)->with('success', 'Playlist updated successfully!');
    }

    /**
     * Display the shared playlist page (public access).
     */
    public function showShared($token)
    {
        $playlist = Playlist::with('songs.author')->where('share_token', $token)->firstOrFail();
        return view('playlists.shared', compact('playlist'));
    }

    /**
     * Store a newly created playlist.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Auth::user()->playlists()->create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('playlists.index')->with('success', 'Playlist created successfully!');
    }

    /**
     * Add a song to a playlist.
     */
    public function addSong(Request $request)
    {
        $request->validate([
            'playlist_id' => 'required|exists:playlists,id',
            'song_id' => 'required|exists:songs,id',
        ]);

        $playlist = Playlist::findOrFail($request->playlist_id);

        if ($playlist->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Attach if not already in playlist
        if (!$playlist->songs()->where('song_id', $request->song_id)->exists()) {
            $playlist->songs()->attach($request->song_id);
            
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Song added to playlist!']);
            }
            return back()->with('success', 'Song added to playlist!');
        }

        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Song is already in this playlist.']);
        }
        return back()->with('info', 'Song is already in this playlist.');
    }

    /**
     * Remove a song from a playlist.
     */
    public function removeSong($playlistId, $songId)
    {
        $playlist = Playlist::findOrFail($playlistId);

        if ($playlist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        $playlist->songs()->detach($songId);

        return back()->with('success', 'Song removed from playlist.');
    }

    /**
     * Remove the specified playlist.
     */
    public function destroy($id)
    {
        $playlist = Playlist::findOrFail($id);

        if ($playlist->user_id !== Auth::id()) {
            abort(403, 'Unauthorized.');
        }

        $playlist->delete();

        return redirect()->route('playlists.index')->with('success', 'Playlist deleted successfully.');
    }
}
