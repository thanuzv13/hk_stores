@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.index') }}" style="font-weight: 500;">&larr; Back to Management</a>
    </div>

    <div style="background-color: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color); padding: 40px; box-shadow: 0 6px 24px var(--shadow-color); max-width: 800px; margin: 0 auto;">
        <h1 style="border-bottom: 2px solid var(--primary-color); padding-bottom: 10px; margin-bottom: 30px;">Add New Song</h1>

        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 25px;">
                <ul style="list-style: none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Title -->
            <div class="form-group">
                <label for="title">Song Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control" placeholder="e.g. Sri Gurvastakam" required>
            </div>

            <div class="grid-2" style="gap: 20px; margin-bottom: 20px;">
                <!-- Author -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="author_id">Author / Composer</label>
                    <select id="author_id" name="author_id" class="form-control">
                        <option value="">Traditional / Unknown</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- YouTube URL -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="youtube_url">YouTube Video URL (Optional)</label>
                    <input type="url" id="youtube_url" name="youtube_url" value="{{ old('youtube_url') }}" class="form-control" placeholder="https://youtube.com/watch?v=...">
                </div>
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">Short Description / Purpose</label>
                <textarea id="description" name="description" class="form-control" placeholder="Explain when this song is sung or its devotional context..." style="min-height: 80px;">{{ old('description') }}</textarea>
            </div>

            <!-- Upload Fields -->
            <div class="grid-2" style="gap: 20px; margin-bottom: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="audio_file">Upload Audio File (MP3/WAV/M4A)</label>
                    <input type="file" id="audio_file" name="audio_file" class="form-control" accept="audio/*">
                    <span style="font-size: 0.8rem; color: var(--text-muted);">Max size: 50MB</span>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="pdf_file">Upload PDF Sheet Music</label>
                    <input type="file" id="pdf_file" name="pdf_file" class="form-control" accept="application/pdf">
                    <span style="font-size: 0.8rem; color: var(--text-muted);">Max size: 10MB</span>
                </div>
            </div>

            <!-- English Lyrics -->
            <div class="form-group" style="margin-top: 30px;">
                <label for="lyrics_english">English / Romanized Lyrics (Primary)</label>
                <textarea id="lyrics_english" name="lyrics_english" class="form-control" placeholder="Enter lyrics in Romanized English script..." style="min-height: 200px;" required>{{ old('lyrics_english') }}</textarea>
            </div>

            <!-- Telugu Lyrics -->
            <div class="form-group">
                <label for="lyrics_telugu">Telugu Lyrics (Optional)</label>
                <textarea id="lyrics_telugu" name="lyrics_telugu" class="form-control" placeholder="Enter lyrics in Telugu script..." style="min-height: 200px;">{{ old('lyrics_telugu') }}</textarea>
            </div>

            <!-- Translation -->
            <div class="form-group">
                <label for="lyrics_translation">English Meaning / Translation</label>
                <textarea id="lyrics_translation" name="lyrics_translation" class="form-control" placeholder="Enter translation line by line..." style="min-height: 200px;">{{ old('lyrics_translation') }}</textarea>
            </div>

            <div style="text-align: center; margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 25px;">
                <button type="submit" class="btn btn-primary" style="padding: 12px 40px;">Create Song</button>
            </div>
        </form>
    </div>
@endsection
