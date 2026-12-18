@extends('layouts.admin')

@section('title', 'Homepage video')
@section('heading', 'Homepage video')

@php
    $source = setting('home_video_upload') ?: setting('home_video_url');
    $preview = video_embed_url($source);
    $poster = setting('home_video_poster') ? image_url(setting('home_video_poster')) : '';
@endphp

@section('content')
<div class="page-head">
    <div><h1>Homepage video</h1><p>Change the video visitors see on the home page, or upload your own celebration clip.</p></div>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-secondary">View website</a>
</div>

@if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

<div class="card" style="margin-bottom:20px">
    <div class="card-head"><h3>Current video preview</h3></div>
    @if($preview)
        <div class="video-admin-preview">
            @if(is_embed_video($preview))
                <iframe src="{{ $preview }}" title="Homepage video preview" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            @else
                <video src="{{ $preview }}" poster="{{ $poster }}" controls playsinline preload="metadata"></video>
            @endif
        </div>
    @else
        <div class="video-preview-empty">No video added yet. Add a URL or upload a video below.</div>
    @endif
</div>

<form method="POST" action="{{ route('admin.home-video.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="card" style="margin-bottom:20px">
        <div class="card-head"><h3>Video details</h3></div>
        <div class="form-grid">
            <div class="form-group full">
                <label class="checkbox-row">
                    <input type="hidden" name="home_video_enabled" value="0">
                    <input type="checkbox" name="home_video_enabled" value="1" {{ old('home_video_enabled', setting('home_video_enabled', '1')) === '1' ? 'checked' : '' }}>
                    Show this video on the home page
                </label>
            </div>
            <div class="form-group">
                <label for="home_video_title">Video title</label>
                <input id="home_video_title" type="text" name="home_video_title" value="{{ old('home_video_title', setting('home_video_title')) }}" maxlength="150">
            </div>
            <div class="form-group">
                <label for="home_video_credit">Credit</label>
                <input id="home_video_credit" type="text" name="home_video_credit" value="{{ old('home_video_credit', setting('home_video_credit')) }}" maxlength="150">
            </div>
            <div class="form-group full">
                <label for="home_video_description">Description</label>
                <textarea id="home_video_description" name="home_video_description" rows="3" maxlength="500">{{ old('home_video_description', setting('home_video_description')) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:20px">
        <div class="card-head"><h3>Video source</h3></div>
        <div class="form-grid">
            <div class="form-group full">
                <label for="home_video_url">Video URL</label>
                <input id="home_video_url" type="url" name="home_video_url" value="{{ old('home_video_url', setting('home_video_url')) }}" placeholder="https://example.com/wedding-video.mp4">
                <div class="form-help">Paste a direct MP4/WebM URL, a YouTube link or a Vimeo link.</div>
            </div>
            <div class="form-group full">
                <label for="home_video_file">Upload video</label>
                <input id="home_video_file" type="file" name="home_video_file" accept="video/mp4,video/webm,video/ogg,video/quicktime">
                <div class="form-help">Uploaded videos override the URL above. Maximum size: 50 MB.</div>
                @if(setting('home_video_upload'))
                    <div class="form-help">Current upload: {{ setting('home_video_upload') }}</div>
                    <label class="checkbox-row" style="margin-top:7px">
                        <input type="checkbox" name="remove_home_video_upload" value="1">
                        Remove uploaded video and use the URL above
                    </label>
                @endif
            </div>
            <div class="form-group full">
                <label for="home_video_poster_file">Poster image</label>
                <input id="home_video_poster_file" type="file" name="home_video_poster_file" accept="image/*" data-preview="#home_video_poster_preview">
                @if(setting('home_video_poster'))
                    <img id="home_video_poster_preview" class="image-preview" src="{{ image_url(setting('home_video_poster')) }}" alt="Current video poster">
                @else
                    <img id="home_video_poster_preview" class="image-preview" src="{{ asset('images/placeholder.svg') }}" alt="Poster preview" style="display:none">
                @endif
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Save homepage video</button>
</form>
@endsection
