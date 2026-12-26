<?php

namespace App\Http\Controllers;

use App\Enums\VerificationStatus;
use App\Http\Requests\SubmitVerificationRequest;
use App\Models\Organizer;
use App\Support\VerificationEvidence;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class VerificationController
{
    public function show(Request $request): View
    {
        return view('admin.verification', ['organizer' => $request->user()->organizer()->first()]);
    }

    public function submit(SubmitVerificationRequest $request): RedirectResponse
    {
        $new = [];
        foreach (['ktp' => 'ktp', 'sk_takmir' => 'sk'] as $key => $folder) {
            if (config('demo.enabled')) {
                $label = $key === 'ktp' ? 'Kartu Tanda Penduduk' : 'Surat Keputusan Takmir Masjid';
                $path = $folder.'/demo-'.bin2hex(random_bytes(16)).'.txt';
                $contents = "SIMULASI KAJIANKAMI — $label\nContoh untuk demonstrasi. Tidak berlaku sebagai dokumen resmi.";
                abort_unless(Storage::disk('verification')->put($path, $contents), 500);
                $new[$key] = $path;
            } elseif ($request->hasFile($key)) {
                $new[$key] = $request->file($key)->store($folder, 'verification');
            }
        }

        try {
            DB::transaction(function () use ($request, $new): void {
                $organizer = Organizer::where('user_id', $request->user()->id)->lockForUpdate()->firstOrFail();
                Gate::authorize('submitVerification', $organizer);

                $input = $request->safe()->except(['ktp', 'sk_takmir']);
                foreach ($new as $key => $path) {
                    $input[$key.'_path'] = $path;
                }
                $organizer->forceFill($input);
                if (! VerificationEvidence::isComplete($organizer)) {
                    throw ValidationException::withMessages([
                        'evidence' => 'Kartu Tanda Penduduk, Surat Keputusan Takmir Masjid, dan tautan Google Maps wajib lengkap sebelum pengajuan.',
                    ]);
                }

                $organizer->verification_status = VerificationStatus::Pending;
                $organizer->verification_submitted_at = now();
                $organizer->verification_notes = null;
                $organizer->verified_by = null;
                $organizer->verified_at = null;
                $organizer->save();
            });
        } catch (Throwable $error) {
            foreach ($new as $path) {
                Storage::disk('verification')->delete($path);
            }
            throw $error;
        }

        return redirect()->route('admin.verification.show')->with('status', 'Pengajuan verifikasi terkirim.');
    }

    public function document(Request $request, string $type)
    {
        $organizer = $request->user()->organizer()->first();
        abort_unless($organizer instanceof Organizer, 404);
        Gate::authorize('view', $organizer);

        return $this->stream($organizer, $type);
    }

    public static function stream(Organizer $organizer, string $type)
    {
        abort_unless(in_array($type, ['ktp', 'sk_takmir'], true), 404);
        $path = $type === 'ktp' ? $organizer->ktp_path : $organizer->sk_takmir_path;
        abort_unless($path && Storage::disk('verification')->exists($path), 404);
        $extension = pathinfo($path, PATHINFO_EXTENSION);

        return Storage::disk('verification')->download($path, 'dokumen-verifikasi.'.$extension, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
