@extends('admin.layouts.app')

@section('title', 'New FAQ item')
@section('page-title', 'New FAQ item')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'FAQ items', 'url' => route('admin.faq.items.index')],
            ['label' => 'Create', 'url' => null],
        ],
    ])

    @include('admin.faq.items._form', [
        'faqItem' => $faqItem,
        'categories' => $categories,
        'layoutModes' => $layoutModes,
        'formAction' => route('admin.faq.items.store'),
        'formMethod' => 'post',
    ])
</div>
@endsection
