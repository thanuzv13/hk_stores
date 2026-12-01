@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid var(--border-color); padding-bottom: 15px; flex-wrap: wrap; gap: 15px;">
        <h1 style="margin-bottom: 0; font-size: 2rem;">VCD User Management</h1>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.index') }}" class="btn btn-secondary">🎵 Manage Songs</a>
            <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">✍️ Manage Authors</a>
        </div>
    </div>

    <!-- Search Form -->
    <div style="margin-bottom: 25px;">
        <form action="{{ route('admin.users.index') }}" method="GET" style="display: flex; gap: 10px; max-width: 500px;">
            <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search users by name or email..." aria-label="Search users" style="padding: 10px 15px; border-radius: 8px;">
            <button type="submit" class="btn btn-primary" style="border-radius: 8px; padding: 0 20px;">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="border-radius: 8px; display: flex; align-items: center; justify-content: center; padding: 0 15px;">Clear</a>
            @endif
        </form>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 15px var(--shadow-color); overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color);">
                    <th>Name</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th>Joined Date</th>
                    <th style="text-align: center;">Approval Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($users->count() > 0)
                    @foreach($users as $user)
                        <tr style="transition: var(--transition);">
                            <td style="font-weight: 600; min-width: 150px;">
                                {{ $user->name }}
                            </td>
                            <td style="color: var(--text-color); min-width: 180px;">
                                {{ $user->email }}
                            </td>
                            <td style="min-width: 100px;">
                                <span style="display: inline-block; padding: 3px 8px; border-radius: 6px; font-size: 0.8rem; font-weight: 600; {{ $user->isAdmin() ? 'background-color: #ffebdf; color: #d84315;' : 'background-color: var(--primary-light); color: var(--text-color);' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td style="color: var(--text-muted); font-size: 0.85rem; min-width: 120px;">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td style="text-align: center; min-width: 140px;">
                                @if($user->isAdmin() || $user->is_approved)
                                    <span style="color: #2e7d32; background-color: #e8f5e9; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; border: 1px solid #c8e6c9;">
                                        Approved
                                    </span>
                                @else
                                    <span style="color: #c62828; background-color: #ffebee; padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; border: 1px solid #ffcdd2;">
                                        Pending Approval
                                    </span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    @if(!$user->isAdmin())
                                        @if(!$user->is_approved)
                                            <form action="{{ route('admin.users.approve', $user->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-primary btn-sm" style="background-color: #2e7d32; border-color: #2e7d32; padding: 4px 10px;">
                                                    Approve
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.users.disapprove', $user->id) }}" method="POST" onsubmit="return confirm('Revoke approval for this user? They will immediately lose access to songs, authors, and playlists.');" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-secondary btn-sm" style="color: #c62828; border-color: #ffcdd2; padding: 4px 10px;">
                                                    Revoke
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span style="color: var(--text-muted); font-size: 0.85rem; font-style: italic; padding: 4px 10px;">System Admin</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            No users found.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

        <!-- Table Pagination -->
        <div style="padding: 20px; display: flex; justify-content: center;">
            {{ $users->links() }}
        </div>
    </div>
@endsection
