@extends('admin.layouts.app')
@section('title', 'Contact Submissions')
@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold text-gray-900">Contact Submissions</h1>
    <p class="text-gray-600 mt-1">View and manage contact form submissions.</p>
    @if($submissions->isEmpty())
        <p class="text-gray-500 mt-4">No submissions yet.</p>
    @else
        <ul class="mt-4 divide-y divide-gray-200">
            @foreach($submissions as $s)
                <li class="py-2"><a href="{{ route('admin.content.contact-submissions.show', $s) }}" class="text-orange-600 hover:underline">{{ $s->name }} &mdash; {{ $s->email }}</a></li>
            @endforeach
        </ul>
        {{ $submissions->appends(request()->query())->links() }}
    @endif
</div>
@endsection
