<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\AuditReason;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserStatusController
{
    public function index(): View
    {
        return view('super.users.index', [
            'users' => User::where('role', UserRole::OrganizerAdmin->value)->orderBy('name')->paginate(15),
        ]);
    }

    public function update(Request $request, int $user): RedirectResponse
    {
        $input = $request->validate([
            'is_active' => ['required', 'boolean'],
            'reason' => [Rule::requiredIf(! $request->boolean('is_active')), 'nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $user, $input): void {
            $target = User::lockForUpdate()->findOrFail($user);
            abort_if($target->id === $request->user()->id || $target->role !== UserRole::OrganizerAdmin, 403);
            $target->is_active = (bool) $input['is_active'];
            $target->save();
            if (! $target->is_active) {
                DB::table('sessions')->where('user_id', $target->id)->delete();
            }
            Log::info('organizer.account.status', array_merge([
                'actor_id' => $request->user()->id,
                'target_user_id' => $target->id,
                'is_active' => $target->is_active,
                'at' => now()->toIso8601String(),
            ], AuditReason::metadata($input['reason'] ?? null)));
        });

        return redirect()->route('super.users.index')->with('status', 'Status akun diperbarui.');
    }
}
