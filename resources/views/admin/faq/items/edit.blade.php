@extends('admin.layouts.app')

@section('title', 'Edit FAQ item')
@section('page-title', 'Edit FAQ item')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'FAQ items', 'url' => route('admin.faq.items.index')],
            ['label' => \Illuminate\Support\Str::limit($faqItem->question, 40), 'url' => null],
        ],
    ])

    @include('admin.faq.items._form', [
        'faqItem' => $faqItem,
        'categories' => $categories,
        'layoutModes' => $layoutModes,
        'formAction' => route('admin.faq.items.update', $faqItem),
        'formMethod' => 'put',
    ])
</div>
@endsection
