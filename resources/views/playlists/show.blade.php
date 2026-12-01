@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('playlists.index') }}" style="font-weight: 500;">&larr; Back to Playlists</a>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 20px var(--shadow-color); margin-bottom: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
            <div style="flex: 1; min-width: 300px;">
                <span class="song-category" style="background-color: var(--primary-color); color: white;">Playlist Details</span>
                <h1 style="margin-top: 15px; font-size: 2.2rem; color: var(--primary-dark); font-weight: 800;">{{ $playlist->name }}</h1>
                <p style="color: var(--text-muted); font-size: 1.1rem; margin-top: 5px;">{{ $playlist->description ?? 'No description provided.' }}</p>
                <span style="display: inline-block; margin-top: 15px; font-size: 0.85rem; background-color: var(--primary-light); color: var(--primary-dark); padding: 4px 10px; border-radius: 6px; font-weight: 600;">
                    {{ $playlist->songs->count() }} Songs
                </span>
            </div>

            <div style="display: flex; gap: 10px;">
                <a href="{{ route('playlists.edit', $playlist->id) }}" class="btn btn-secondary">✏️ Edit Details</a>
                <form action="{{ route('playlists.destroy', $playlist->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this playlist?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary" style="color: #c62828; border-color: #ffcdd2;">
                        🗑️ Delete
                    </button>
                </form>
            </div>
        </div>

        <!-- Shareable Link Section -->
        <div style="margin-top: 30px; background-color: var(--primary-light); border: 1px solid var(--primary-color); padding: 20px; border-radius: 12px;">
            <strong style="color: var(--primary-dark); font-size: 1.05rem;">🔗 Shareable Playlist Link</strong>
            <p style="font-size: 0.85rem; color: var(--text-color); margin-top: 4px; margin-bottom: 12px;">Devotees can view this playlist without having an account using the link below.</p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" readonly value="{{ route('playlists.shared', $playlist->share_token) }}" class="form-control" id="share-link-input" style="flex: 1; min-width: 250px; padding: 10px; font-size: 0.9rem;">
                <button onclick="navigator.clipboard.writeText(document.getElementById('share-link-input').value); alert('Share link copied to clipboard!');" class="btn btn-primary btn-sm" style="padding: 10px 20px;">Copy Link</button>
            </div>
        </div>
    </div>

    <section>
        <h2 style="font-size: 1.6rem; margin-bottom: 25px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">
            Songs in Playlist
        </h2>

        @if($playlist->songs->count() > 0)
            <div class="grid-2">
                @foreach($playlist->songs as $song)
                    <div class="song-card">
                        <h3><a href="{{ route('songs.show', $song->slug) }}">{{ $song->title }}</a></h3>
                        <p class="song-author">By {{ $song->author ? $song->author->name : 'Traditional' }}</p>
                        <p class="song-desc">{{ $song->description ?? 'No description available.' }}</p>
                        
                        <div class="song-card-footer" style="margin-top: auto;">
                            <span>🪷 {{ $song->author ? $song->author->name : 'Traditional' }}</span>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('songs.show', $song->slug) }}" class="btn btn-primary btn-sm">Read</a>
                                <form action="{{ route('playlists.remove-song', [$playlist->id, $song->id]) }}" method="POST" onsubmit="return confirm('Remove song from playlist?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-secondary btn-sm" style="color: #c62828; border-color: #ffcdd2;">Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="padding: 60px; text-align: center; background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color);">
                <span style="font-size: 3rem;">🎵</span>
                <h3 style="margin-top: 15px;">Your playlist is empty</h3>
                <p style="color: var(--text-muted); margin-top: 5px;">Add songs directly from their respective lyric details pages.</p>
                <a href="{{ route('songs.index') }}" class="btn btn-primary" style="margin-top: 20px;">Browse Songs</a>
            </div>
        @endif
    </section>
@endsection
