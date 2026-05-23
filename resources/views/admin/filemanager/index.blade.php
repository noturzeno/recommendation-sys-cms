@extends('admin.layouts.app')

@section('title', 'File Manager')
@section('page-title', 'File Manager')

@section('content')
<div class="space-y-4">
    @include('admin.partials.breadcrumb', [
        'items' => [
            ['label' => 'File Manager'],
        ],
    ])
    <div
        class="rounded-[12px] border border-black/10 overflow-hidden bg-white shadow-[0px_4px_18px_rgba(0,0,0,0.04)]"
        style="height: min(85vh, calc(100vh - 11rem));">
        <iframe src="{{ $lfmUrl }}" class="w-full h-full border-0 block bg-white" title="File Manager"></iframe>
    </div>
</div>
@endsection
