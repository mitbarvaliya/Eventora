@if ($message = session('success'))
    <div class="toast" role="status">{{ $message }}</div>
@endif
@if ($message = session('error'))
    <div class="toast" style="border-left-color:#a92f3f" role="alert">{{ $message }}</div>
@endif
@if ($errors->any())
    <div class="toast" style="border-left-color:#a92f3f" role="alert">
        Please check the highlighted fields. {{ $errors->first() }}
    </div>
@endif
