@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid var(--border-color); padding-bottom: 15px; flex-wrap: wrap; gap: 15px;">
        <h1 style="margin-bottom: 0; font-size: 2rem;">VCD Author Management</h1>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.index') }}" class="btn btn-secondary">🎵 Manage Songs</a>
            <a href="{{ route('admin.authors.create') }}" class="btn btn-primary">+ Add New Author</a>
        </div>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 15px var(--shadow-color); overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color);">
                    <th>Name</th>
                    <th>Lifespan</th>
                    <th>Description</th>
                    <th>Photo</th>
                    <th style="text-align: center;">Songs Count</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($authors as $author)
                    <tr style="transition: var(--transition);">
                        <td style="font-weight: 600; min-width: 180px;">
                            <a href="{{ route('authors.show', $author->slug) }}" target="_blank" style="color: var(--text-color);">{{ $author->name }}</a>
                        </td>
                        <td style="color: var(--text-muted);">{{ $author->lifespan ?? 'N/A' }}</td>
                        <td style="color: var(--text-muted); font-size: 0.85rem; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $author->description ?? 'No description.' }}
                        </td>
                        <td>
                            @if($author->image_url)
                                <img src="{{ $author->image_url }}" alt="{{ $author->name }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                            @else
                                <span style="font-size: 1.25rem;">🪷</span>
                            @endif
                        </td>
                        <td style="text-align: center; font-weight: bold;">
                            {{ $author->songs_count }}
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.authors.edit', $author->id) }}" class="btn btn-secondary btn-sm" style="padding: 4px 10px;">Edit</a>
                                <form action="{{ route('admin.authors.destroy', $author->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this author? All their songs will have their author set to Traditional/Unknown.');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-secondary btn-sm" style="color: #c62828; border-color: #ffcdd2; padding: 4px 10px;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Table Pagination -->
        <div style="padding: 20px; display: flex; justify-content: center;">
            {{ $authors->links() }}
        </div>
    </div>
@endsection
