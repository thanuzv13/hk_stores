@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 30px; text-align: center;">
        <!-- Search bar (Title only) -->
        <form action="{{ route('songs.index') }}" method="GET" style="max-width: 100%; margin: 0 auto; display: flex; gap: 10px;">
            <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search songs by title..." data-i18n="search_placeholder" aria-label="Search songs" style="padding: 12px 18px; border-radius: 12px; font-size: 1.05rem;">
            <button type="submit" class="btn btn-primary" data-i18n="search" style="border-radius: 12px; padding: 0 24px;">Search</button>
        </form>
    </div>

    @if($songs->count() > 0)
        <div class="songs-list">
            @foreach($songs as $song)
                <div class="song-list-item">
                    <div class="song-list-info">
                        <h3 class="song-list-title">
                            <a href="{{ route('songs.show', $song->slug) }}">{{ $song->title }}</a>
                        </h3>
                        <span class="song-list-author">
                            by {{ $song->author ? $song->author->name : 'Traditional' }}
                        </span>
                    </div>
                    <div class="song-list-action">
                        <a href="{{ route('songs.show', $song->slug) }}" class="btn btn-secondary btn-sm">Read Lyrics &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="margin-top: 50px; display: flex; justify-content: center;">
            {{ $songs->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 60px 20px; background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); max-width: 600px; margin: 40px auto;">
            <span style="font-size: 4rem;">🔍</span>
            <h3 style="margin-top: 20px;">No songs found</h3>
            <p style="color: var(--text-muted); margin-top: 10px;">Try searching for a different song title.</p>
            <a href="{{ route('songs.index') }}" class="btn btn-primary" style="margin-top: 20px;">View All Songs</a>
        </div>
    @endif
@endsection
