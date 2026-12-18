@extends('layouts.admin')

@section('title', 'My profile')
@section('heading', 'My profile')

@section('content')
<div class="dashboard-grid">
    <div class="card">
        <div class="card-head"><h3>Profile details</h3></div>
        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid">
                <div class="form-group"><label for="name">Full name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
                <div class="form-group"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
                <div class="form-group"><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                <div class="form-group"><label for="avatar">Profile photo</label><input id="avatar" type="file" name="avatar" accept="image/*" data-preview="#avatar-preview"></div>
                <div class="form-group full">
                    @if($user->avatar)<img id="avatar-preview" class="image-preview" src="{{ image_url($user->avatar) }}" alt="">@else<img id="avatar-preview" class="image-preview" src="{{ asset('images/placeholder.svg') }}" alt="" style="display:none">@endif
                </div>
            </div>
            <div class="form-help" style="margin-bottom:14px">Roles: {{ $user->roleNames() }}</div>
            <button class="btn btn-primary" type="submit">Save profile</button>
        </form>
    </div>

    <div class="card">
        <div class="card-head"><h3>Change password</h3></div>
        <form method="POST" action="{{ route('admin.password.update') }}">
            @csrf @method('PUT')
            <div class="form-group"><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" required></div>
            <div class="form-group"><label for="password">New password</label><input id="password" type="password" name="password" required minlength="8"></div>
            <div class="form-group"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"></div>
            <button class="btn btn-primary" type="submit">Update password</button>
        </form>
    </div>
</div>
@endsection
