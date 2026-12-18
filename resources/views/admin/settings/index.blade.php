@extends('layouts.admin')

@section('title', 'Website settings')
@section('heading', 'Website settings')

@section('content')
<div class="page-head">
    <div><h1>Website settings</h1><p>Change your site name, photos, contact details, social links and homepage text from here.</p></div>
    <a href="{{ route('home') }}" target="_blank" class="btn btn-secondary">View website</a>
</div>

@if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="settings-tabs">
        @foreach($settings as $group => $items)
            <button type="button" class="settings-tab {{ $loop->first ? 'is-active' : '' }}" data-panel="panel-{{ Str::slug($group) }}">{{ ucfirst(str_replace('_', ' ', $group)) }}</button>
        @endforeach
    </div>

    @foreach($settings as $group => $items)
        <div class="card settings-panel {{ $loop->first ? 'is-active' : '' }}" id="panel-{{ Str::slug($group) }}">
            <div class="card-head"><h3>{{ ucfirst(str_replace('_', ' ', $group)) }} settings</h3></div>
            <div class="form-grid">
                @foreach($items as $setting)
                    <div class="form-group {{ in_array($setting->type, ['textarea', 'image']) ? 'full' : '' }}">
                        <label for="setting_{{ $setting->key }}">{{ $setting->label ?: $setting->key }}</label>
                        @if($setting->type === 'textarea')
                            <textarea id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="4">{{ $setting->value }}</textarea>
                        @elseif($setting->type === 'image')
                            <input id="setting_{{ $setting->key }}" type="file" name="settings[{{ $setting->key }}]" accept="image/*" data-preview="#preview_{{ $setting->key }}">
                            @if($setting->value)
                                <img id="preview_{{ $setting->key }}" class="image-preview" src="{{ image_url($setting->value) }}" alt="Current {{ $setting->label }}">
                                <div class="form-help">Current: {{ $setting->value }}</div>
                            @else
                                <img id="preview_{{ $setting->key }}" class="image-preview" src="{{ asset('images/placeholder.svg') }}" alt="Preview" style="display:none">
                            @endif
                        @else
                            <input id="setting_{{ $setting->key }}" type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <button type="submit" class="btn btn-primary">Save all settings</button>
</form>
@endsection
