<x-app-layout title="Edit Candidate" heading="Edit Candidate: {{ $candidate->full_name }}">
    @include('candidates._form', [
        'action' => route('admin.candidates.update', $candidate),
        'method' => 'PUT',
        'cancelUrl' => route('admin.candidates.show', $candidate),
        'candidate' => $candidate,
        'isAdmin' => true,
    ])
</x-app-layout>
