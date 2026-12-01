@extends('layouts.app')

@section('content')


    <!-- Exit Fullscreen Button (Controlled by JS) -->
    <button id="exit-fullscreen-btn" class="exit-fullscreen-btn" data-i18n="exit_fullscreen">Exit Full Screen</button>

    <!-- Centered Lyrics Panel Layout -->
    <div class="song-lyrics-centered-layout">
        <article class="song-lyrics-container">
            <header style="margin-bottom: 30px; text-align: center;">
                <h1 class="song-detail-title">{{ $song->title }}</h1>
                <p class="song-detail-author" style="font-style: italic; color: var(--text-muted); font-size: 1.1rem; margin-bottom: 15px;">
                    By 
                    @if($song->author)
                        <a href="{{ route('authors.show', $song->author->slug) }}" style="font-weight: 600; color: var(--primary-color);">{{ $song->author->name }}</a>
                    @else
                        <span style="font-weight: 600;">Traditional</span>
                    @endif
                </p>

            </header>

            <!-- Text Size Controls -->
            <div class="text-size-controls" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 25px;">
                <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Text Size:</span>
                <button id="decrease-text-btn" class="btn btn-secondary btn-sm" style="padding: 4px 10px; font-size: 0.85rem; font-weight: bold; border-radius: 6px; cursor: pointer; border: 1px solid var(--border-color);" title="Decrease text size">A-</button>
                <span id="current-text-size" style="font-size: 0.9rem; font-weight: bold; color: var(--text-color); min-width: 45px; text-align: center;">100%</span>
                <button id="increase-text-btn" class="btn btn-secondary btn-sm" style="padding: 4px 10px; font-size: 0.85rem; font-weight: bold; border-radius: 6px; cursor: pointer; border: 1px solid var(--border-color);" title="Increase text size">A+</button>
            </div>

            <!-- Tabs: English, Telugu, Translation -->
            <div class="lyrics-tabs" style="justify-content: center;">
                <button class="tab-btn active" data-tab="english" data-i18n="lyrics_english">English Lyrics</button>
                @if($song->lyrics_telugu)
                    <button class="tab-btn" data-tab="telugu" data-i18n="lyrics_telugu">Telugu Lyrics</button>
                @endif
                @if($song->lyrics_translation)
                    <button class="tab-btn" data-tab="translation" data-i18n="lyrics_translation">Translation</button>
                @endif
            </div>

            <!-- Tab Content Panels -->
            <div id="lyrics-english" class="lyrics-content active">
                <h3 class="fullscreen-lyrics-title" style="display: none;">English Lyrics</h3>
                {{ $song->lyrics_english }}
            </div>

            @if($song->lyrics_telugu)
                <div id="lyrics-telugu" class="lyrics-content" style="line-height: 2; font-size: 1.35rem;">
                    <h3 class="fullscreen-lyrics-title" style="display: none;">Telugu Lyrics</h3>
                    {{ $song->lyrics_telugu }}
                </div>
            @endif

            @if($song->lyrics_translation)
                <div id="lyrics-translation" class="lyrics-content" style="font-size: 1.15rem; line-height: 1.75;">
                    <h3 class="fullscreen-lyrics-title" style="display: none;">Translation</h3>
                    {{ $song->lyrics_translation }}
                </div>
            @endif
        </article>
    </div>

    <!-- Hidden Audio Player element -->
    @if($song->audio_url)
        <audio id="audio-element" src="{{ str_starts_with($song->audio_url, '/storage/') ? route('audio.stream', ['path' => str_replace('/storage/', '', $song->audio_url)]) : $song->audio_url }}" preload="none"></audio>
    @endif

    <!-- Slide-up YouTube Video Drawer -->
    @if($song->youtube_url)
        @php
            $youtubeId = '';
            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/||user/(?:[^/]+)/)|youtu\.be/)([^"&?/ ]{11})%i', $song->youtube_url, $match)) {
                $youtubeId = $match[1];
            }
        @endphp
        <div id="youtube-drawer" class="youtube-drawer">
            <div class="drawer-header" style="background-color: var(--primary-color); color: white; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; font-weight: bold; font-family: 'Cinzel', serif;">
                <span>Watch Kirtan Video</span>
                <button id="close-youtube-btn" style="background: transparent; border: none; color: white; font-size: 1.25rem; cursor: pointer;">&times;</button>
            </div>
            <div style="padding: 10px;">
                @if($youtubeId)
                    <div class="video-responsive">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/{{ $youtubeId }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                @else
                    <div style="padding: 20px; text-align: center;">
                        <a href="{{ $song->youtube_url }}" target="_blank" class="btn btn-secondary" style="width: 100%;">Watch on YouTube 📺</a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Add to Playlist Overlay Popover -->
    <div id="playlist-popover" class="player-popover">
        <div class="popover-header" style="font-weight: bold; margin-bottom: 10px; font-size: 0.95rem; border-bottom: 1px solid var(--border-color); padding-bottom: 5px; color: var(--text-color);">Add to Playlist</div>
        @auth
            @php
                $userPlaylists = Auth::user()->playlists;
            @endphp
            @if($userPlaylists->count() > 0)
                <form action="{{ route('playlists.add-song') }}" method="POST">
                    @csrf
                    <input type="hidden" name="song_id" value="{{ $song->id }}">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <select name="playlist_id" class="form-control" style="padding: 6px 10px; font-size: 0.85rem;">
                            @foreach($userPlaylists as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-secondary btn-sm" style="padding: 6px; font-size: 0.8rem; width: 100%;">+ Add</button>
                    </div>
                </form>
            @else
                <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0; line-height: 1.3;">
                    No playlists found. <a href="{{ route('playlists.index') }}" style="font-weight: 600;">Create one</a> to start adding.
                </p>
            @endif
        @else
            <p style="font-size: 0.8rem; color: var(--text-muted); margin: 0; text-align: center;">
                <a href="{{ route('login') }}" style="font-weight: 600; color: var(--primary-color);">Log in</a> to add playlists.
            </p>
        @endauth
    </div>

    <!-- Download Options Overlay Popover -->
    <div id="download-popover" class="player-popover">
        <div class="popover-header" style="font-weight: bold; margin-bottom: 10px; font-size: 0.95rem; border-bottom: 1px solid var(--border-color); padding-bottom: 5px; color: var(--text-color);">Download Options</div>
        <div style="display: flex; flex-direction: column; gap: 8px;">
            @if($song->pdf_url)
                <a href="{{ $song->pdf_url }}" download class="btn btn-secondary btn-sm" style="text-align: left; padding: 8px 12px; font-size: 0.85rem; width: 100%;">
                    📥 Download PDF Sheet
                </a>
            @else
                <a href="{{ route('songs.print', $song->slug) }}" target="_blank" class="btn btn-secondary btn-sm" style="text-align: left; padding: 8px 12px; font-size: 0.85rem; width: 100%;">
                    🖨️ Print / Save PDF
                </a>
            @endif
            <a href="{{ route('songs.download', $song->slug) }}" class="btn btn-secondary btn-sm" style="text-align: left; padding: 8px 12px; font-size: 0.85rem; width: 100%;">
                📝 Download Text Lyrics
            </a>
        </div>
    </div>

    <!-- More Options Popover -->
    <div id="more-popover" class="player-popover">
        <div class="popover-header" style="font-weight: bold; margin-bottom: 10px; font-size: 0.95rem; border-bottom: 1px solid var(--border-color); padding-bottom: 5px; color: var(--text-color);">Options</div>
        <div style="display: flex; flex-direction: column; gap: 8px;">
            <button id="fullscreen-btn" class="btn btn-secondary btn-sm" style="text-align: left; padding: 8px 12px; font-size: 0.85rem; width: 100%;">
                🖥️ Full Screen Mode
            </button>
            @if($song->youtube_url)
                <button id="toggle-youtube-btn" class="btn btn-secondary btn-sm" style="text-align: left; padding: 8px 12px; font-size: 0.85rem; width: 100%;">
                    📺 Watch YouTube Kirtan
                </button>
            @endif
        </div>
    </div>

    <!-- Sticky Footer Media Player -->
    <footer class="sticky-player-footer">
        <!-- Progress bar across full width -->
        <div class="player-timeline-row">
            <span id="current-time">0:00</span>
            <div id="progress-container" class="player-slider-container">
                <div id="progress-bar" class="player-slider-bar"></div>
            </div>
            <span id="duration">0:00</span>
        </div>

        <!-- Metadata and Play Controls -->
        <div class="player-metadata">
            {{ $song->author ? $song->author->name : 'Traditional' }}
        </div>

        <div class="player-controls-row">
            <!-- Back to Library -->
            <a href="{{ route('songs.index') }}" class="player-btn" title="Back to Library">📚</a>

            <!-- Add to Playlist -->
            <button id="open-playlist-btn" class="player-btn" title="Add to Playlist">👤</button>

            <!-- Repeat / Loop -->
            <button id="loop-btn" class="player-btn" title="Toggle Repeat">🔁</button>

            <!-- Previous Song -->
            <a href="{{ route('songs.show', $prevSong->slug) }}" class="player-btn" title="Previous Song">⏮</a>

            <!-- Play / Pause -->
            <button id="play-btn" class="player-btn" style="background-color: #2563eb; font-size: 1.4rem;" title="Play/Pause">▶</button>

            <!-- Next Song -->
            <a href="{{ route('songs.show', $nextSong->slug) }}" class="player-btn" title="Next Song">⏭</a>

            <!-- Download -->
            <button id="open-download-btn" class="player-btn" title="Download options">☁</button>

            <!-- More Options -->
            <button id="open-more-btn" class="player-btn" title="More Options">•••</button>
        </div>
    </footer>
@endsection
