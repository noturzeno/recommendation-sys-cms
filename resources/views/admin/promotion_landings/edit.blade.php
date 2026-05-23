@extends('admin.layouts.app')

@section('title', 'Edit promotion landing')
@section('page-title', 'Edit promotion landing')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Page', 'url' => null],
            ['label' => 'Promotion landings', 'url' => route('admin.promotion_landings.index')],
            ['label' => $page->title, 'url' => null],
        ],
    ])

    @include('admin.promotion_landings._form', [
        'page' => $page,
        'formAction' => route('admin.promotion_landings.update', $page),
        'formMethod' => 'put',
    ])
</div>
@endsection
