@extends('admin.layouts.app')

@section('title', 'Edit coupon')
@section('page-title', 'Edit coupon')

@section('content')
<div class="p-6">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'Promote', 'url' => null],
            ['label' => 'Coupons', 'url' => route('admin.simple_coupons.index')],
            ['label' => $coupon->title ?: 'Coupon #'.$coupon->id, 'url' => null],
        ],
    ])

    @include('admin.simple_coupons._form', [
        'coupon' => $coupon,
        'formAction' => route('admin.simple_coupons.update', $coupon),
        'formMethod' => 'put',
    ])
</div>
@endsection
