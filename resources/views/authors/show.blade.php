@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('authors.index') }}" style="font-weight: 500;">&larr; Back to Authors</a>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 24px var(--shadow-color); margin-bottom: 40px;">
        <div style="display: flex; gap: 40px; align-items: flex-start; flex-wrap: wrap;">
            <!-- Profile Image -->
            <div style="width: 240px; height: 240px; border-radius: 50%; overflow: hidden; background-color: var(--primary-light); display: flex; align-items: center; justify-content: center; border: 4px solid var(--primary-color); box-shadow: 0 4px 15px rgba(0,0,0,0.08); flex-shrink: 0; margin: 0 auto;">
                @if($author->image_url)
                    <img src="{{ $author->image_url }}" alt="{{ $author->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <span style="font-size: 6rem;">🪷</span>
                @endif
            </div>

            <!-- Bio Texts -->
            <div style="flex: 1; min-width: 300px;">
                <span class="song-category" style="background-color: var(--primary-color); color: white;">Author Biography</span>
                <h1 style="margin-top: 15px; font-size: 2.2rem; color: var(--primary-dark); font-weight: 800;">{{ $author->name }}</h1>
                <p style="font-weight: 700; color: var(--primary-color); margin-bottom: 10px; font-size: 1.1rem;">Lifespan: {{ $author->lifespan }}</p>
                @if($author->description)
                    <p style="font-style: italic; color: var(--text-muted); margin-bottom: 20px; font-size: 1.05rem; border-left: 3px solid var(--primary-color); padding-left: 15px;">
                        {{ $author->description }}
                    </p>
                @endif
                <div style="color: var(--text-color); line-height: 1.8; font-size: 1.05rem; white-space: pre-line;">
                    {{ $author->biography }}
                </div>
            </div>
        </div>
    </div>

    <!-- Compositions List -->
    <section>
        <h2 style="font-size: 1.7rem; margin-bottom: 25px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">
            Songs Composed by {{ $author->name }}
        </h2>

        @if($author->songs->count() > 0)
            <div class="grid-2">
                @foreach($author->songs as $song)
                    <div class="song-card">
                        <h3><a href="{{ route('songs.show', $song->slug) }}">{{ $song->title }}</a></h3>
                        <p class="song-desc">{{ $song->description ?? 'No description available.' }}</p>
                        
                        <div class="song-card-footer" style="margin-top: auto;">
                            <span>🪷 {{ $author->name }}</span>
                            <a href="{{ route('songs.show', $song->slug) }}" style="font-weight: bold; color: var(--primary-color);">Read Lyrics &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="padding: 40px; text-align: center; background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color);">
                <p style="color: var(--text-muted);">No songs currently added for this author.</p>
            </div>
        @endif
    </section>
@endsection
