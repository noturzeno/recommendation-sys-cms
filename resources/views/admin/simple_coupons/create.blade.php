@extends('admin.layouts.app')

@section('title', 'New coupon')
@section('page-title', 'New coupon')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Promote', 'url' => null],
            ['label' => 'Coupons', 'url' => route('admin.simple_coupons.index')],
            ['label' => 'Create', 'url' => null],
        ],
    ])

    @include('admin.simple_coupons._form', [
        'coupon' => $coupon,
        'formAction' => route('admin.simple_coupons.store'),
        'formMethod' => 'post',
    ])
</div>
@endsection
