<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Models\Author;
use Illuminate\Http\Request;

class SongController extends Controller
{
    /**
     * Daily quotes from Srila Prabhupada.
     */
    protected $quotes = [
        "Chanting the Hare Krishna mantra is the easiest way to associate with the Supreme Lord.",
        "Books are the basis, preaching is the essence, purity is the force, and utility is the principle.",
        "Kirtan is not an ordinary musical concert. It is a spiritual call to the Supreme Lord.",
        "Simple living and high thinking should be our motto.",
        "To chant the holy name of Lord Krishna is the highest perfection of life.",
        "The sound vibration of the Holy Name has the power to purify the consciousness of the entire world.",
        "Devotional service is the natural activity of the soul, which brings ultimate peace and happiness."
    ];

    /**
     * Display the simple home page.
     */
    public function home()
    {
        // Daily quote based on the day of the year
        $dayOfYear = date('z');
        $quote = $this->quotes[$dayOfYear % count($this->quotes)];

        return view('home', compact('quote'));
    }

    /**
     * Display the library page (search by title).
     */
    public function index(Request $request)
    {
        $query = Song::with('author');

        // Search by title only
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $songs = $query->orderBy('title', 'asc')->paginate(12)->withQueryString();

        return view('songs.index', compact('songs'));
    }

    /**
     * Display song details.
     */
    public function show($slug)
    {
        $song = Song::with('author')->where('slug', $slug)->firstOrFail();
        
        // Find next and previous songs in alphabetical order (wrap around)
        $prevSong = Song::where('title', '<', $song->title)->orderBy('title', 'desc')->first();
        $nextSong = Song::where('title', '>', $song->title)->orderBy('title', 'asc')->first();
        
        if (!$prevSong) {
            $prevSong = Song::orderBy('title', 'desc')->first();
        }
        if (!$nextSong) {
            $nextSong = Song::orderBy('title', 'asc')->first();
        }
        
        return view('songs.show', compact('song', 'prevSong', 'nextSong'));
    }

    /**
     * Download text lyrics.
     */
    public function downloadTxt($slug)
    {
        $song = Song::with('author')->where('slug', $slug)->firstOrFail();
        $authorName = $song->author ? $song->author->name : 'Traditional';

        $content = "VCD VAISHNAVA SONGS BOOK\n";
        $content .= "========================================\n";
        $content .= "TITLE: {$song->title}\n";
        $content .= "AUTHOR: {$authorName}\n";
        if ($song->description) {
            $content .= "DESCRIPTION: {$song->description}\n";
        }
        $content .= "========================================\n\n";
        
        $content .= "ENGLISH LYRICS:\n";
        $content .= "----------------------------------------\n";
        $content .= $song->lyrics_english . "\n\n";

        if ($song->lyrics_telugu) {
            $content .= "TELUGU LYRICS:\n";
            $content .= "----------------------------------------\n";
            $content .= $song->lyrics_telugu . "\n\n";
        }

        if ($song->lyrics_translation) {
            $content .= "MEANING / TRANSLATION:\n";
            $content .= "----------------------------------------\n";
            $content .= $song->lyrics_translation . "\n\n";
        }
        
        $content .= "========================================\n";
        $content .= "Downloaded from VCD Vaishnava Songs Book\n";

        $fileName = $song->slug . '.txt';

        return response($content)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Content-Disposition', "attachment; filename=\"{$fileName}\"");
    }

    /**
     * Open a print-friendly version of the song lyrics.
     */
    public function printLyrics($slug)
    {
        $song = Song::with('author')->where('slug', $slug)->firstOrFail();
        return view('songs.print', compact('song'));
    }

    /**
     * Stream local audio file with support for byte range requests.
     */
    public function streamAudio($path)
    {
        $fullPath = storage_path('app/public/' . $path);

        if (!file_exists($fullPath)) {
            abort(404);
        }

        return response()->file($fullPath, [
            'Accept-Ranges' => 'bytes',
        ]);
    }
}
