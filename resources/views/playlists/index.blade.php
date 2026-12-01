@extends('layouts.app')

@section('content')
    <h1 class="section-title">My Playlists</h1>

    <div class="song-detail-grid">
        <!-- Playlists List -->
        <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 30px; box-shadow: 0 4px 15px var(--shadow-color);">
            @if($playlists->count() > 0)
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 15px;">
                    @foreach($playlists as $playlist)
                        <li style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">
                            <div>
                                <h3 style="font-size: 1.25rem; margin-bottom: 4px;">
                                    <a href="{{ route('playlists.show', $playlist->id) }}" style="color: var(--primary-color);">{{ $playlist->name }}</a>
                                </h3>
                                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 8px;">{{ $playlist->description ?? 'No description.' }}</p>
                                <span style="font-size: 0.8rem; background-color: var(--primary-light); color: var(--primary-dark); padding: 3px 8px; border-radius: 6px; font-weight: 600;">
                                    {{ $playlist->songs_count }} Songs
                                </span>
                            </div>
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('playlists.show', $playlist->id) }}" class="btn btn-secondary btn-sm">View</a>
                                <a href="{{ route('playlists.edit', $playlist->id) }}" class="btn btn-secondary btn-sm" style="border-color: var(--border-color);">Edit</a>
                                <form action="{{ route('playlists.destroy', $playlist->id) }}" method="POST" onsubmit="return confirm('Delete this playlist?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-secondary btn-sm" style="color: #c62828; border-color: #ffcdd2;">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div style="text-align: center; padding: 40px 20px;">
                    <span style="font-size: 3rem;">🗂️</span>
                    <h3 style="margin-top: 15px;">No playlists found</h3>
                    <p style="color: var(--text-muted); margin-top: 5px;">Use the panel on the right to create your first devotional playlist.</p>
                </div>
            @endif
        </div>

        <!-- Sidebar form to create Playlist -->
        <aside>
            <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 30px; box-shadow: 0 4px 15px var(--shadow-color); position: sticky; top: 100px;">
                <h3 style="border-bottom: 2px solid var(--primary-color); padding-bottom: 8px; margin-bottom: 20px;">New Playlist</h3>
                
                <form action="{{ route('playlists.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="playlist-name">Playlist Name</label>
                        <input type="text" id="playlist-name" name="name" class="form-control" placeholder="e.g. Kartik Bhajans" required>
                    </div>

                    <div class="form-group">
                        <label for="playlist-desc">Description (Optional)</label>
                        <textarea id="playlist-desc" name="description" class="form-control" placeholder="Describe the purpose of this playlist..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Create Playlist</button>
                </form>
            </div>
        </aside>
    </div>
@endsection
