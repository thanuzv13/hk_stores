@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid var(--border-color); padding-bottom: 15px; flex-wrap: wrap; gap: 15px;">
        <h1 style="margin-bottom: 0; font-size: 2rem;">VCD Song Management</h1>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">✍️ Manage Authors</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">👥 Manage Users</a>
            <a href="{{ route('admin.create') }}" class="btn btn-primary">+ Add New Song</a>
        </div>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 15px var(--shadow-color); overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color);">
                    <th>Title</th>
                    <th>Author</th>
                    <th>Description Summary</th>
                    <th>Audio Upload</th>
                    <th>PDF Sheet</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($songs as $song)
                    <tr style="transition: var(--transition);">
                        <td style="font-weight: 600; min-width: 180px;">
                            <a href="{{ route('songs.show', $song->slug) }}" target="_blank" style="color: var(--text-color);">{{ $song->title }}</a>
                        </td>
                        <td style="color: var(--text-muted); min-width: 150px;">
                            {{ $song->author ? $song->author->name : 'Traditional' }}
                        </td>
                        <td style="color: var(--text-muted); font-size: 0.85rem; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $song->description ?? 'No description.' }}
                        </td>
                        <td>
                            @if($song->audio_url)
                                <span style="color: #2e7d32; font-weight: 600; font-size: 0.85rem;">✅ Uploaded</span>
                            @else
                                <span style="color: var(--text-muted); font-size: 0.85rem;">None</span>
                            @endif
                        </td>
                        <td>
                            @if($song->pdf_url)
                                <a href="{{ $song->pdf_url }}" download style="font-weight: 600; font-size: 0.85rem;">📄 PDF</a>
                            @else
                                <span style="color: var(--text-muted); font-size: 0.85rem;">None</span>
                            @endif
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.edit', $song->id) }}" class="btn btn-secondary btn-sm" style="padding: 4px 10px;">Edit</a>
                                <form action="{{ route('admin.destroy', $song->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this song? This is permanent.');" style="display:inline;">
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
            {{ $songs->links() }}
        </div>
    </div>
@endsection
