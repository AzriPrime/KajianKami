<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\VerificationStatus;
use App\Http\Controllers\VerificationController;
use App\Models\Organizer;
use App\Support\AuditReason;
use App\Support\VerificationEvidence;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrganizerReviewController
{
    public function index(): View
    {
        return view('super.organizers.index', [
            'organizers' => Organizer::with('user')
                ->where('verification_status', VerificationStatus::Pending->value)
                ->whereNotNull('verification_submitted_at')
                ->orderBy('verification_submitted_at')
                ->paginate(15),
        ]);
    }

    public function show(int $organizer): View
    {
        return view('super.organizers.show', ['organizer' => Organizer::with('user')->findOrFail($organizer)]);
    }

    public function approve(Request $request, int $organizer): RedirectResponse
    {
        $this->transition($organizer, $request, 'approve');
        return $this->back($organizer, 'Organisasi disetujui.');
    }

    public function reject(Request $request, int $organizer): RedirectResponse
    {
        $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $this->transition($organizer, $request, 'reject');
        return $this->back($organizer, 'Pengajuan ditolak.');
    }

    public function suspend(Request $request, int $organizer): RedirectResponse
    {
        $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $this->transition($organizer, $request, 'suspend');
        return $this->back($organizer, 'Organisasi ditangguhkan.');
    }

    public function restore(Request $request, int $organizer): RedirectResponse
    {
        $this->transition($organizer, $request, 'restore');
        return $this->back($organizer, 'Organisasi dipulihkan.');
    }

    public function document(int $organizer, string $type)
    {
        return VerificationController::stream(Organizer::findOrFail($organizer), $type);
    }

    private function transition(int $id, Request $request, string $action): void
    {
        DB::transaction(function () use ($id, $request, $action): void {
            $organizer = Organizer::with('user')->lockForUpdate()->findOrFail($id);
            $status = $organizer->verification_status;
            $submitted = $organizer->verification_submitted_at !== null;
            $complete = VerificationEvidence::isComplete($organizer);

            $allowed = match ($action) {
                'approve' => $status === VerificationStatus::Pending && $submitted && $complete,
                'reject' => $status === VerificationStatus::Pending && $submitted,
                'suspend' => $status === VerificationStatus::Verified,
                'restore' => $status === VerificationStatus::Suspended && $complete,
            };
            abort_unless($allowed, 403);

            $organizer->verification_status = match ($action) {
                'approve', 'restore' => VerificationStatus::Verified,
                'reject' => VerificationStatus::Rejected,
                'suspend' => VerificationStatus::Suspended,
            };
            if (in_array($action, ['approve', 'restore'], true)) {
                $organizer->verified_by = $request->user()->id;
                $organizer->verified_at = now();
                $organizer->verification_notes = null;
            } else {
                $organizer->verified_by = null;
                $organizer->verified_at = null;
                $organizer->verification_notes = $request->input('reason');
                if ($action === 'reject') {
                    $organizer->verification_submitted_at = null;
                }
            }
            $organizer->save();

            Log::info('organizer.verification.transition', array_merge([
                'actor_id' => $request->user()->id,
                'organizer_id' => $organizer->id,
                'action' => $action,
                'at' => now()->toIso8601String(),
            ], AuditReason::metadata($request->input('reason'))));
        });
    }

    private function back(int $id, string $message): RedirectResponse
    {
        return redirect()->route('super.organizers.show', $id)->with('status', $message);
    }
}
