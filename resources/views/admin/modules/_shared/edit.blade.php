@extends('admin.layouts.admin_layout')

@section('title', __('admin.common.edit').' — '.$resourceLabel)
@section('breadcrumb_title', $resourceLabel)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route($route.'.index') }}">{{ $resourceLabel }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('admin.common.edit') }}</li>
@endsection

@section('content')
    @include('admin.modules._partials.form', [
        'route' => $route,
        'fields' => $fields,
        'mode' => 'edit',
        'record' => $record,
        'resourceLabel' => $resourceLabel,
    ])
@endsection
