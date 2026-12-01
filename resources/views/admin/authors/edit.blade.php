@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.authors.index') }}" style="font-weight: 500;">&larr; Back to Authors</a>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 24px var(--shadow-color); max-width: 700px; margin: 0 auto;">
        <h1 style="border-bottom: 2px solid var(--primary-color); padding-bottom: 8px; margin-bottom: 30px;">Edit Author: {{ $author->name }}</h1>

        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 25px;">
                <ul style="list-style: none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.authors.update', $author->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="form-group">
                <label for="name">Author Name <span style="color: #c62828;">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $author->name) }}" class="form-control" required>
            </div>

            <div class="grid-2" style="gap: 20px; margin-bottom: 20px;">
                <!-- Lifespan -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="lifespan">Lifespan Timeline <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Optional)</span></label>
                    <input type="text" id="lifespan" name="lifespan" value="{{ old('lifespan', $author->lifespan) }}" class="form-control">
                </div>

                <!-- Profile Photo Upload -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="image_file">Profile Image (Replaces current) <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Optional)</span></label>
                    <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*">
                    @if($author->image_url)
                        <div style="margin-top: 8px; display: flex; align-items: center; gap: 8px;">
                            <img src="{{ $author->image_url }}" alt="{{ $author->name }}" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;">
                            <span style="font-size: 0.8rem; color: #2e7d32; font-weight: 600;">Current photo active</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Short description -->
            <div class="form-group" style="margin-top: 20px;">
                <label for="description">Short Description Summary <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Optional)</span></label>
                <input type="text" id="description" name="description" value="{{ old('description', $author->description) }}" class="form-control">
            </div>

            <!-- Biography -->
            <div class="form-group">
                <label for="biography">Complete Biography Details <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Optional)</span></label>
                <textarea id="biography" name="biography" class="form-control" style="min-height: 180px;">{{ old('biography', $author->biography) }}</textarea>
            </div>

            <div style="text-align: center; margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 25px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 40px;">Update Author</button>
                <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary" style="padding: 12px 40px; margin-left: 10px;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
