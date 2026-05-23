@extends('admin.layouts.app')

@section('title', 'New promotion landing')
@section('page-title', 'New promotion landing')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => null],
            ['label' => 'Promotion landings', 'url' => route('admin.promotion_landings.index')],
            ['label' => 'Create', 'url' => null],
        ],
    ])

    @include('admin.promotion_landings._form', [
        'page' => $page,
        'formAction' => route('admin.promotion_landings.store'),
        'formMethod' => 'post',
    ])
</div>
@endsection
