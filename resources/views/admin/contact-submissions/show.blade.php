@extends('admin.layouts.app')
@section('title', 'Contact Submission')
@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-900">Contact Submission</h1>
    <p class="text-gray-600">{{ $submission->name }} &lt;{{ $submission->email }}&gt;</p>
    <div class="mt-4 p-4 bg-gray-50 rounded">{{ $submission->message }}</div>
</div>
@endsection
