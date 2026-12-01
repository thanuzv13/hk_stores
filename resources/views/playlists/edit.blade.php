@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('playlists.show', $playlist->id) }}" style="font-weight: 500;">&larr; Back to Playlist</a>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 24px var(--shadow-color); max-width: 600px; margin: 0 auto;">
        <h1 style="border-bottom: 2px solid var(--primary-color); padding-bottom: 8px; margin-bottom: 30px;">Edit Playlist</h1>

        <form action="{{ route('playlists.update', $playlist->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Playlist Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $playlist->name) }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="description">Description (Optional)</label>
                <textarea id="description" name="description" class="form-control">{{ old('description', $playlist->description) }}</textarea>
            </div>

            <div style="text-align: center; margin-top: 25px;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 30px;">Save Changes</button>
                <a href="{{ route('playlists.show', $playlist->id) }}" class="btn btn-secondary" style="padding: 10px 30px; margin-left: 10px;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
