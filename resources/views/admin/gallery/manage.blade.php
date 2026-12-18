@extends('layouts.admin')

@section('title', 'Manage media - '.$event->title)
@section('heading', 'Manage media')

@section('content')
<div class="page-head">
    <div><h1>{{ $event->title }}</h1><p>Bulk upload, tag and approve photos for this event.</p></div>
    <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary">← Media manager</a>
</div>

<div class="card">
    <div class="card-head"><h3>Add new photos</h3></div>
    <form method="POST" action="{{ route('admin.gallery.store', $event) }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
            <div class="form-group full">
                <label for="images">Select photos (up to 10 at once)</label>
                <input id="images" type="file" name="images[]" accept="image/*" multiple required>
                <div class="form-help">JPG, PNG or WebP, up to 3 MB each.</div>
            </div>
            <div class="form-group full">
                <label for="caption">Common caption (optional)</label>
                <input id="caption" type="text" name="caption" value="{{ old('caption') }}" placeholder="e.g. Mehendi ceremony">
            </div>
            <div class="form-group full">
                <label for="tags">Tags</label>
                <input id="tags" type="text" name="tags" value="{{ old('tags') }}" placeholder="decor, wedding, catering">
                <div class="form-help">Separate multiple tags with commas.</div>
            </div>
            <div class="form-group"><label><input type="checkbox" name="is_approved" value="1" checked> Approve immediately</label></div>
        </div>
        <div class="form-actions"><button type="submit" class="btn btn-primary">Upload photos</button></div>
    </form>
</div>

<div class="card">
    <div class="card-head"><h3>Filters</h3></div>
    <form method="GET" action="{{ route('admin.gallery.manage', $event) }}" class="search-form">
        <select name="tag">
            <option value="">All tags</option>
            @foreach($tags as $tag)<option value="{{ $tag }}" @selected(request('tag') === $tag)>{{ ucfirst($tag) }}</option>@endforeach
        </select>
        <select name="approval">
            <option value="">All approvals</option>
            <option value="approved" @selected(request('approval') === 'approved')>Approved</option>
            <option value="pending" @selected(request('approval') === 'pending')>Pending</option>
        </select>
        <button class="btn btn-primary">Apply</button>
    </form>
</div>

@if($photos->isNotEmpty())
<div class="card">
    <div class="card-head"><h3>Existing photos ({{ $photos->count() }})</h3></div>
    <form method="POST" action="{{ route('admin.gallery.captions', $event) }}">
        @csrf @method('PUT')
        <div class="photo-grid">
            @foreach($photos as $photo)
                <div class="photo-card">
                    <img src="{{ image_url($photo->image) }}" alt="{{ $photo->caption }}">
                    <div class="photo-card-body">
                        <input type="text" name="captions[{{ $photo->id }}]" value="{{ $photo->caption }}" placeholder="Caption">
                        <input type="text" name="tags[{{ $photo->id }}]" value="{{ implode(', ', $photo->tags ?? []) }}" placeholder="Tags">
                        <label class="checkbox-row" style="margin:8px 0"><input type="checkbox" name="approved[{{ $photo->id }}]" value="1" @checked($photo->is_approved)> Approved</label>
                        <div class="actions">
                            <button type="submit" class="btn btn-secondary btn-sm">Save</button>
                            <button type="button" class="btn btn-danger btn-sm" data-confirm="Remove this photo?" onclick="if(confirm('Remove this photo?')){document.getElementById('delete-photo-{{ $photo->id }}').submit()}">Delete</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </form>
    @foreach($photos as $photo)
        <form id="delete-photo-{{ $photo->id }}" method="POST" action="{{ route('admin.gallery.destroy', [$event, $photo]) }}" style="display:none">
            @csrf @method('DELETE')
        </form>
    @endforeach
</div>
@endif
@endsection
