@extends('layouts.app')

@section('content')
    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 20px var(--shadow-color); margin-bottom: 40px; text-align: center;">
        <span class="song-category" style="background-color: var(--primary-color); color: white;">Shared Playlist</span>
        <h1 style="margin-top: 15px; font-size: 2.2rem; color: var(--primary-dark); font-weight: 800;">{{ $playlist->name }}</h1>
        <p style="color: var(--text-muted); font-size: 1.1rem; margin-top: 5px;">{{ $playlist->description ?? 'No description provided.' }}</p>
        <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 15px;">
            Created by: <strong>{{ $playlist->user->name }}</strong> &bull; Contains <strong>{{ $playlist->songs->count() }} Songs</strong>
        </p>
    </div>

    <section>
        <h2 style="font-size: 1.6rem; margin-bottom: 25px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">
            Songs List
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
                            <a href="{{ route('songs.show', $song->slug) }}" class="btn btn-primary btn-sm">Read Lyrics</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="padding: 40px; text-align: center; background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color);">
                <p style="color: var(--text-muted);">This playlist is currently empty.</p>
            </div>
        @endif
    </section>
@endsection
