@extends('admin.layouts.app')

@section('title', 'New coupon FAQ section')
@section('page-title', 'New coupon FAQ section')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Promote', 'url' => null],
            ['label' => 'Coupons', 'url' => route('admin.simple_coupons.index')],
            ['label' => 'FAQ Sections', 'url' => route('admin.coupon_listing_faq_sections.index')],
            ['label' => 'Create', 'url' => null],
        ],
    ])

    @include('admin.coupon_listing_faq_sections._form', [
        'faqSection' => $faqSection,
        'layoutModes' => $layoutModes,
        'formAction' => route('admin.coupon_listing_faq_sections.store'),
        'formMethod' => 'post',
    ])
</div>
@endsection
