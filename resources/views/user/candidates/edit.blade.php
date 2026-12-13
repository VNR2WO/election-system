<x-app-layout title="Edit Candidate" heading="Edit Candidate: {{ $candidate->full_name }}">
    @include('candidates._form', [
        'action' => route('user.candidates.update', $candidate),
        'method' => 'PUT',
        'cancelUrl' => route('user.candidates.show', $candidate),
        'candidate' => $candidate,
        'isAdmin' => false,
    ])
</x-app-layout>
