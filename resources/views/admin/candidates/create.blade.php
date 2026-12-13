<x-app-layout title="Create Candidate" heading="Create Candidate Profile">
    @include('candidates._form', [
        'action' => route('admin.candidates.store'),
        'method' => 'POST',
        'cancelUrl' => route('admin.candidates.index'),
        'isAdmin' => true,
    ])
</x-app-layout>
