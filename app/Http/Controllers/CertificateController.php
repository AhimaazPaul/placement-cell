<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;

class CertificateController extends Controller
{
    // =========================
    // CERTIFICATE LIST
    // =========================
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $certificates = Certificate::with('user')
            ->latest()
            ->get();

        return view(
            'admin.certificates.index',
            compact('certificates')
        );
    }

    // =========================
    // APPROVE
    // =========================
    public function approve($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $certificate = Certificate::findOrFail($id);

        $certificate->status = 'approved';

        $certificate->save();

        return back()->with(
            'success',
            'Certificate approved successfully'
        );
    }

    // =========================
    // REJECT
    // =========================
    public function reject($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $certificate = Certificate::findOrFail($id);

        $certificate->status = 'rejected';

        $certificate->save();

        return back()->with(
            'success',
            'Certificate rejected successfully'
        );
    }
}