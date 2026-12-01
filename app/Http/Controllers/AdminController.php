<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware;

class AdminController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            // Admin authorization check
            function ($request, $next) {
                if (!auth()->check() || !auth()->user()->isAdmin()) {
                    abort(403, 'Unauthorized access. Admins only.');
                }
                return $next($request);
            }
        ];
    }

    /**
     * Display a listing of songs for management.
     */
    public function index()
    {
        $songs = Song::with('author')->orderBy('title', 'asc')->paginate(15);
        return view('admin.index', compact('songs'));
    }

    /**
     * Show the form for creating a new song.
     */
    public function create()
    {
        $authors = Author::orderBy('name', 'asc')->get();
        return view('admin.create', compact('authors'));
    }

    /**
     * Store a newly created song in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'nullable|exists:authors,id',
            'description' => 'nullable|string',
            'lyrics_english' => 'required|string',
            'lyrics_telugu' => 'nullable|string',
            'lyrics_translation' => 'nullable|string',
            'audio_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a,mpga,mpeg|max:51200',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'youtube_url' => 'nullable|url',
        ]);

        $audioUrl = null;
        if ($request->hasFile('audio_file')) {
            $path = $request->file('audio_file')->store('audios', 'public');
            $audioUrl = '/storage/' . $path;
        }

        $pdfUrl = null;
        if ($request->hasFile('pdf_file')) {
            $path = $request->file('pdf_file')->store('pdfs', 'public');
            $pdfUrl = '/storage/' . $path;
        }

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (Song::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        Song::create([
            'title' => $request->title,
            'slug' => $slug,
            'author_id' => $request->author_id,
            'description' => $request->description,
            'lyrics_english' => $request->lyrics_english,
            'lyrics_telugu' => $request->lyrics_telugu,
            'lyrics_translation' => $request->lyrics_translation,
            'audio_url' => $audioUrl,
            'pdf_url' => $pdfUrl,
            'youtube_url' => $request->youtube_url,
        ]);

        return redirect()->route('admin.index')->with('success', 'Song created successfully.');
    }

    /**
     * Show the form for editing the specified song.
     */
    public function edit($id)
    {
        $song = Song::findOrFail($id);
        $authors = Author::orderBy('name', 'asc')->get();
        return view('admin.edit', compact('song', 'authors'));
    }

    /**
     * Update the specified song in storage.
     */
    public function update(Request $request, $id)
    {
        $song = Song::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'nullable|exists:authors,id',
            'description' => 'nullable|string',
            'lyrics_english' => 'required|string',
            'lyrics_telugu' => 'nullable|string',
            'lyrics_translation' => 'nullable|string',
            'audio_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a,mpga,mpeg|max:51200',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'youtube_url' => 'nullable|url',
        ]);

        $audioUrl = $song->audio_url;
        if ($request->hasFile('audio_file')) {
            // Delete old file if exists
            if ($song->audio_url && str_starts_with($song->audio_url, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $song->audio_url));
            }
            $path = $request->file('audio_file')->store('audios', 'public');
            $audioUrl = '/storage/' . $path;
        }

        $pdfUrl = $song->pdf_url;
        if ($request->hasFile('pdf_file')) {
            // Delete old file if exists
            if ($song->pdf_url && str_starts_with($song->pdf_url, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $song->pdf_url));
            }
            $path = $request->file('pdf_file')->store('pdfs', 'public');
            $pdfUrl = '/storage/' . $path;
        }

        $slug = $song->slug;
        if ($song->title !== $request->title) {
            $slug = Str::slug($request->title);
            $originalSlug = $slug;
            $count = 1;
            while (Song::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
        }

        $song->update([
            'title' => $request->title,
            'slug' => $slug,
            'author_id' => $request->author_id,
            'description' => $request->description,
            'lyrics_english' => $request->lyrics_english,
            'lyrics_telugu' => $request->lyrics_telugu,
            'lyrics_translation' => $request->lyrics_translation,
            'audio_url' => $audioUrl,
            'pdf_url' => $pdfUrl,
            'youtube_url' => $request->youtube_url,
        ]);

        return redirect()->route('admin.index')->with('success', 'Song updated successfully.');
    }

    /**
     * Remove the specified song from storage.
     */
    public function destroy($id)
    {
        $song = Song::findOrFail($id);

        // Delete uploaded files
        if ($song->audio_url && str_starts_with($song->audio_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $song->audio_url));
        }
        if ($song->pdf_url && str_starts_with($song->pdf_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $song->pdf_url));
        }

        $song->delete();

        return redirect()->route('admin.index')->with('success', 'Song deleted successfully.');
    }

    /* ----------------------------------------------------
     * AUTHOR CRUD ACTIONS
     * ---------------------------------------------------- */

    /**
     * List all authors for management.
     */
    public function authorsIndex()
    {
        $authors = Author::withCount('songs')->orderBy('name', 'asc')->paginate(15);
        return view('admin.authors.index', compact('authors'));
    }

    /**
     * Show form to create author.
     */
    public function authorCreate()
    {
        return view('admin.authors.create');
    }

    /**
     * Store a newly created author in storage.
     */
    public function authorStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'lifespan' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:255',
            'biography' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('authors', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (Author::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        Author::create([
            'name' => $request->name,
            'slug' => $slug,
            'lifespan' => $request->lifespan,
            'description' => $request->description,
            'biography' => $request->biography,
            'image_url' => $imageUrl,
        ]);

        return redirect()->route('admin.authors.index')->with('success', 'Author created successfully.');
    }

    /**
     * Show form to edit author.
     */
    public function authorEdit($id)
    {
        $author = Author::findOrFail($id);
        return view('admin.authors.edit', compact('author'));
    }

    /**
     * Update the specified author in storage.
     */
    public function authorUpdate(Request $request, $id)
    {
        $author = Author::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'lifespan' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:255',
            'biography' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $imageUrl = $author->image_url;
        if ($request->hasFile('image_file')) {
            // Delete old image if exists
            if ($author->image_url && str_starts_with($author->image_url, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $author->image_url));
            }
            $path = $request->file('image_file')->store('authors', 'public');
            $imageUrl = '/storage/' . $path;
        }

        $slug = $author->slug;
        if ($author->name !== $request->name) {
            $slug = Str::slug($request->name);
            $originalSlug = $slug;
            $count = 1;
            while (Author::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
        }

        $author->update([
            'name' => $request->name,
            'slug' => $slug,
            'lifespan' => $request->lifespan,
            'description' => $request->description,
            'biography' => $request->biography,
            'image_url' => $imageUrl,
        ]);

        return redirect()->route('admin.authors.index')->with('success', 'Author updated successfully.');
    }

    /**
     * Remove the specified author from storage.
     */
    public function authorDestroy($id)
    {
        $author = Author::findOrFail($id);

        // Delete photo if exists
        if ($author->image_url && str_starts_with($author->image_url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $author->image_url));
        }

        $author->delete();

        return redirect()->route('admin.authors.index')->with('success', 'Author deleted successfully.');
    }

    /**
     * List all users for approval management.
     */
    public function usersIndex(Request $request)
    {
        $query = \App\Models\User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Approve the user.
     */
    public function userApprove($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->update(['is_approved' => true]);

        return redirect()->back()->with('success', "User '{$user->name}' approved successfully.");
    }

    /**
     * Disapprove the user.
     */
    public function userDisapprove($id)
    {
        if ($id == auth()->id()) {
            return redirect()->back()->with('error', "You cannot disapprove your own account.");
        }

        $user = \App\Models\User::findOrFail($id);
        $user->update(['is_approved' => false]);

        return redirect()->back()->with('success', "Approval revoked for user '{$user->name}'.");
    }
}
