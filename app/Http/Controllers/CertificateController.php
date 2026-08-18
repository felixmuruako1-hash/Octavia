<?php

namespace App\Http\Controllers;

use App\Domain\Certificates\Models\Certificate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $certificates = $request->user()->certificates()->with('course')->latest('issued_at')->get();

        return view('certificates.index', ['certificates' => $certificates]);
    }

    public function download(Request $request, Certificate $certificate): RedirectResponse
    {
        abort_unless($certificate->user_id === $request->user()->id, 403);
        abort_unless($certificate->media, 404, 'Certificate is still being generated.');

        return redirect()->away($certificate->media->temporaryUrl());
    }
}
