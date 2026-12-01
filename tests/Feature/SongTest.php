<?php

namespace Tests\Feature;

use App\Models\Song;
use App\Models\Author;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SongTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create sample data for testing
        $this->author = Author::create([
            'name' => 'Srila Bhaktivinoda Thakura',
            'slug' => 'srila-bhaktivinoda-thakura',
            'lifespan' => '1838-1914',
            'biography' => 'A famous acharya.',
        ]);

        $this->song = Song::create([
            'title' => 'Ohe Vaisnava Thakura',
            'slug' => 'ohe-vaisnava-thakura',
            'author_id' => $this->author->id,
            'lyrics_english' => 'ohe vaisnava thakura prabhu tomara carana dhari',
            'lyrics_telugu' => 'ఓహే వైష్ణవ ఠాకూర',
            'lyrics_translation' => 'O Vaishnava Thakura, please be merciful.',
        ]);

        $this->approvedUser = User::create([
            'name' => 'Approved User',
            'email' => 'approved@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'is_approved' => true,
        ]);
    }

    /**
     * Test the homepage renders successfully.
     */
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('VCD Vaishnava Songs Book');
        $response->assertSee('Srila Prabhupada on Devotional Music');
    }

    /**
     * Test the library list loads successfully.
     */
    public function test_songs_index_loads(): void
    {
        $response = $this->actingAs($this->approvedUser)->get('/songs');

        $response->assertStatus(200);
        $response->assertSee('Ohe Vaisnava Thakura');
    }

    /**
     * Test the search filter by title.
     */
    public function test_songs_search_returns_correct_results(): void
    {
        // Search for title match
        $response = $this->actingAs($this->approvedUser)->get('/songs?search=Vaisnava');
        $response->assertStatus(200);
        $response->assertSee('Ohe Vaisnava Thakura');

        // Search for non-matching term
        $response = $this->actingAs($this->approvedUser)->get('/songs?search=NonExistentSong');
        $response->assertStatus(200);
        $response->assertDontSee('Ohe Vaisnava Thakura');
        $response->assertSee('No songs found');
    }

    /**
     * Test the lyrics show details view.
     */
    public function test_song_details_page_loads(): void
    {
        $response = $this->actingAs($this->approvedUser)->get('/songs/ohe-vaisnava-thakura');

        $response->assertStatus(200);
        $response->assertSee('Ohe Vaisnava Thakura');
        $response->assertSee('Srila Bhaktivinoda Thakura');
        $response->assertSee('English Lyrics');
    }

    /**
     * Test the text lyrics download endpoint.
     */
    public function test_song_lyrics_text_download(): void
    {
        $response = $this->actingAs($this->approvedUser)->get('/songs/ohe-vaisnava-thakura/download');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertHeader('Content-Disposition', 'attachment; filename="ohe-vaisnava-thakura.txt"');
        $response->assertSee('TITLE: Ohe Vaisnava Thakura');
        $response->assertSee('AUTHOR: Srila Bhaktivinoda Thakura');
        $response->assertSee('ENGLISH LYRICS:');
        $response->assertDontSee('TRANSLITERATION:');
    }

    /**
     * Test public shared playlist loads successfully with auth.
     */
    public function test_shared_playlist_page_loads_with_auth_and_approval(): void
    {
        $playlist = \App\Models\Playlist::create([
            'user_id' => $this->approvedUser->id,
            'name' => 'Kartik Prayers',
            'description' => 'A list of Kartik prayers.',
        ]);

        // Attach song
        $playlist->songs()->attach($this->song->id);

        // Access shared URL as approved user
        $response = $this->actingAs($this->approvedUser)->get('/playlists/shared/' . $playlist->share_token);

        $response->assertStatus(200);
        $response->assertSee('Shared Playlist');
        $response->assertSee('Kartik Prayers');
        $response->assertSee('Ohe Vaisnava Thakura');
    }

    /**
     * Test guests are redirected to login when trying to access songs.
     */
    public function test_guest_cannot_access_songs_without_auth(): void
    {
        $response = $this->get('/songs');
        $response->assertRedirect('/login');
    }
}
