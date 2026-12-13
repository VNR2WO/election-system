<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CandidatePhotoController extends Controller
{
    public function __invoke(Candidate $candidate): StreamedResponse
    {
        Gate::authorize('view', $candidate);

        if (! $candidate->photo || ! Storage::disk('local')->exists($candidate->photo)) {
            abort(404);
        }

        return Storage::disk('local')->response(
            $candidate->photo,
            null,
            ['X-Content-Type-Options' => 'nosniff'],
        );
    }
}
