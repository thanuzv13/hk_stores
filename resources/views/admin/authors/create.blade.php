@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.authors.index') }}" style="font-weight: 500;">&larr; Back to Authors</a>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 24px var(--shadow-color); max-width: 700px; margin: 0 auto;">
        <h1 style="border-bottom: 2px solid var(--primary-color); padding-bottom: 8px; margin-bottom: 30px;">Add New Author</h1>

        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 25px;">
                <ul style="list-style: none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.authors.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name">Author Name <span style="color: #c62828;">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g. Srila Bhaktivinoda Thakura" required>
            </div>

            <div class="grid-2" style="gap: 20px; margin-bottom: 20px;">
                <!-- Lifespan -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="lifespan">Lifespan Timeline <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Optional)</span></label>
                    <input type="text" id="lifespan" name="lifespan" value="{{ old('lifespan') }}" class="form-control" placeholder="e.g. 1838 – 1914">
                </div>

                <!-- Profile Photo Upload -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="image_file">Profile Image / Photo <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Optional)</span></label>
                    <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*">
                    <span style="font-size: 0.8rem; color: var(--text-muted);">Max size: 5MB</span>
                </div>
            </div>

            <!-- Short description -->
            <div class="form-group" style="margin-top: 20px;">
                <label for="description">Short Description Summary <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Optional)</span></label>
                <input type="text" id="description" name="description" value="{{ old('description') }}" class="form-control" placeholder="A brief one-line description of the Acharya's contribution...">
            </div>

            <!-- Biography -->
            <div class="form-group">
                <label for="biography">Complete Biography Details <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: normal;">(Optional)</span></label>
                <textarea id="biography" name="biography" class="form-control" placeholder="Write the comprehensive biography details here..." style="min-height: 180px;">{{ old('biography') }}</textarea>
            </div>

            <div style="text-align: center; margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 25px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 40px;">Create Author</button>
            </div>
        </form>
    </div>
@endsection
