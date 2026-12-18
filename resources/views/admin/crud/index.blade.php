@extends('layouts.admin')

@section('title', $title.' management')
@section('heading', Str::plural($title))

@section('content')
<div class="page-head">
    <div><h1>{{ Str::plural($title) }}</h1><p>Manage your {{ strtolower(Str::plural($title)) }} from one place.</p></div>
    <a href="{{ route($route.'.create') }}" class="btn btn-primary">+ Add {{ strtolower($title) }}</a>
</div>

<div class="card">
    <div class="card-head">
        <h3>All {{ strtolower(Str::plural($title)) }} <span style="color:var(--admin-muted);font-weight:400;font-size:.85rem">({{ $items->total() }})</span></h3>
        <form class="search-form" method="GET" action="{{ route($route.'.index') }}">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search...">
            <button class="btn btn-secondary" type="submit">Search</button>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    @foreach($columns as $column)<th>{{ $column['label'] }}</th>@endforeach
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        @foreach($columns as $column)
                            <td>{!! table_cell($item, $column) !!}</td>
                        @endforeach
                        <td>
                            <div class="actions" style="justify-content:flex-end">
                                @if(!empty($hasShow))<a href="{{ route($route.'.show', $item->getKey()) }}" class="btn btn-secondary btn-sm">View</a>@endif
                                <a href="{{ route($route.'.edit', $item->getKey()) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route($route.'.destroy', $item->getKey()) }}" class="inline-form" data-confirm="Delete this {{ strtolower($title) }}? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns) + 1 }}" style="text-align:center;padding:40px;color:var(--admin-muted)">No records found. Add your first {{ strtolower($title) }} to get started.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
