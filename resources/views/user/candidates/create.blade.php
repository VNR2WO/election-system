<x-app-layout title="Encode Candidate" heading="Encode New Candidate">
    @include('candidates._form', [
        'action' => route('user.candidates.store'),
        'method' => 'POST',
        'cancelUrl' => route('user.candidates.index'),
        'isAdmin' => false,
    ])
</x-app-layout>
