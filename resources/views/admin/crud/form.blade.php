@extends('layouts.admin')

@section('title', ($item ? 'Edit ' : 'Add ').strtolower($title))
@section('heading', $item ? 'Edit '.$title : 'Add '.$title)

@section('content')
<div class="page-head">
    <div><h1>{{ $item ? 'Edit '.$title : 'Add new '.$title }}</h1><p>Fill in the details below and save your changes.</p></div>
    <a href="{{ route($route.'.index') }}" class="btn btn-secondary">← Back to list</a>
</div>

@if($errors->any())
    <div class="alert alert-error"><strong>Please fix the following:</strong><ul style="margin:8px 0 0;padding-left:20px">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if($method !== 'POST')@method($method)@endif
    <div class="card">
        <div class="form-grid">
            @foreach($fields as $field)
                @php
                    $name = $field['name'];
                    $type = $field['type'] ?? 'text';
                    $value = old($name, $item?->{$name} ?? ($field['default'] ?? ''));
                    $isFull = in_array($type, ['textarea', 'checkboxes', 'image']) || !empty($field['full']);
                @endphp
                <div class="form-group {{ $isFull ? 'full' : '' }}">
                    @if($type === 'checkbox')
                        <label class="checkbox-row">
                            <input type="checkbox" name="{{ $name }}" value="1" {{ old($name, $item?->{$name} ?? ($field['default'] ?? false)) ? 'checked' : '' }}>
                            <span>{{ $field['label'] }}</span>
                        </label>
                    @else
                        <label for="field_{{ $name }}">{{ $field['label'] }} @if(!empty($field['required']))<span>*</span>@endif</label>

                        @if($type === 'textarea')
                            <textarea id="field_{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}">{{ old($name, !empty($field['array']) && $item?->{$name} ? implode("\n", $item->{$name}) : ($item?->{$name} ?? '')) }}</textarea>
                        @elseif($type === 'select')
                            <select id="field_{{ $name }}" name="{{ $name }}">
                                @if(isset($field['placeholder']))<option value="">{{ $field['placeholder'] }}</option>@endif
                                @foreach(($field['options'] ?? []) as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" {{ (string) $value === (string) $optionValue ? 'selected' : '' }}>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif($type === 'checkboxes')
                            @php
                                $selected = old($name, []);
                                if (! old($name) && $item) {
                                    $selected = $name === 'roles' || $name === 'permissions'
                                        ? $item->{$name}->pluck('slug')->all()
                                        : (array) ($item->{$name} ?? []);
                                }
                            @endphp
                            <div class="checkbox-grid">
                                @foreach(($field['options'] ?? []) as $optionValue => $optionLabel)
                                    <label><input type="checkbox" name="{{ $name }}[]" value="{{ $optionValue }}" {{ in_array((string) $optionValue, array_map('strval', $selected), true) ? 'checked' : '' }}> {{ $optionLabel }}</label>
                                @endforeach
                            </div>
                        @elseif($type === 'image')
                            <input id="field_{{ $name }}" type="file" name="{{ $name }}" accept="image/*" data-preview="#preview_{{ $name }}">
                            @if($item && $item->{$name})
                                <img id="preview_{{ $name }}" class="image-preview" src="{{ image_url($item->{$name}) }}" alt="Current image">
                            @else
                                <img id="preview_{{ $name }}" class="image-preview" src="{{ asset('images/placeholder.svg') }}" alt="Preview" style="display:none">
                            @endif
                        @else
                            <input id="field_{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $value }}" @if(!empty($field['placeholder'])) placeholder="{{ $field['placeholder'] }}" @endif>
                        @endif

                        @if(!empty($field['help']))<div class="form-help">{{ $field['help'] }}</div>@endif
                    @endif
                </div>
            @endforeach
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $item ? 'Save changes' : 'Create '.$title }}</button>
            <a href="{{ route($route.'.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>
@endsection
