@extends('admin.layouts.admin_layout')

@section('title', $resourceLabel)
@section('breadcrumb_title', $resourceLabel)

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ $resourceLabel }}</li>
@endsection

@section('content')
    @include('admin.modules._partials.datatable', [
        'columns' => $columns,
        'route' => $route,
        'resourceLabel' => $resourceLabel,
    ])
@endsection
