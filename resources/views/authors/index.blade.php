@extends('layouts.app')

@section('content')
    <h1 class="section-title" data-i18n="authors">Vaishnava Acharyas</h1>
    <p style="text-align: center; color: var(--text-muted); max-width: 600px; margin: -20px auto 40px auto;">
        Explore biographies and compositions of historical Gaudiya Vaishnava spiritual teachers, saints, and scholars.
    </p>

    <div class="author-grid">
        @foreach($authors as $author)
            <article class="author-card">
                <div class="author-img">
                    @if($author->image_url)
                        <img src="{{ $author->image_url }}" alt="{{ $author->name }}">
                    @else
                        <span style="font-size: 5rem;">🪷</span>
                    @endif
                </div>
                <div class="author-info">
                    <div style="font-size: 0.85rem; color: var(--primary-color); font-weight: 700; margin-bottom: 8px;">
                        {{ $author->lifespan }}
                    </div>
                    <h3 style="font-size: 1.35rem; color: var(--text-color); margin-bottom: 10px;">
                        <a href="{{ route('authors.show', $author->slug) }}">{{ $author->name }}</a>
                    </h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.4; margin-bottom: 20px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $author->description ?? $author->biography }}
                    </p>
                    <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: 15px; font-size: 0.85rem;">
                        <span style="font-weight: 500; color: var(--text-muted);">
                            📖 {{ $author->songs_count }} Songs
                        </span>
                        <a href="{{ route('authors.show', $author->slug) }}" style="font-weight: bold; color: var(--primary-color);">
                            Biography &rarr;
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endsection
