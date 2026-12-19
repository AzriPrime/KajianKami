<?php

namespace App\Http\Controllers;

use App\Enums\VerificationStatus;
use App\Http\Requests\StoreOrganizerRequest;
use App\Http\Requests\UpdateOrganizerRequest;
use App\Models\Organizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class OrganizerController
{
    public function show(Request $request): View
    {
        return view('admin.organizer', ['organizer' => $request->user()->organizer]);
    }

    public function store(StoreOrganizerRequest $request): RedirectResponse
    {
        $input = $request->safe()->except(['logo']);
        $newLogo = $request->file('logo')?->store('public-candidates/logos', 'media');

        try {
            DB::transaction(function () use ($request, $input, $newLogo): void {
                abort_if(Organizer::where('user_id', $request->user()->id)->exists(), 403);
                $name = $input['name'];
                (new Organizer())->forceFill(array_merge($input, [
                    'user_id' => $request->user()->id,
                    'slug' => Str::slug($name).'-'.Str::lower(Str::random(8)),
                    'logo_path' => $newLogo,
                ]))->save();
            });
        } catch (Throwable $error) {
            if ($newLogo) {
                Storage::disk('media')->delete($newLogo);
            }
            throw $error;
        }

        return redirect()->route('admin.organizer.show')->with('status', 'Profil organisasi dibuat.');
    }

    public function update(UpdateOrganizerRequest $request): RedirectResponse
    {
        $input = $request->safe()->except(['logo', 'ktp', 'sk_takmir']);
        $new = [];
        foreach (['logo' => ['media', 'public-candidates/logos'], 'ktp' => ['verification', 'ktp'], 'sk_takmir' => ['verification', 'sk']] as $key => [$disk, $folder]) {
            if ($request->hasFile($key)) {
                $new[$key] = [$disk, $request->file($key)->store($folder, $disk)];
            }
        }

        try {
            DB::transaction(function () use ($request, $input, $new): void {
                $organizer = Organizer::where('user_id', $request->user()->id)->lockForUpdate()->firstOrFail();
                Gate::authorize('update', $organizer);

                $protected = ['name', 'type', 'province', 'city', 'district', 'address', 'latitude', 'longitude', 'google_maps_url'];
                $changed = isset($new['ktp']) || isset($new['sk_takmir']);
                foreach ($protected as $key) {
                    if (array_key_exists($key, $input)
                        && $this->normalizedProtectedValue($key, $organizer->{$key})
                        !== $this->normalizedProtectedValue($key, $input[$key])) {
                        $changed = true;
                    }
                }

                foreach ($new as $key => [, $path]) {
                    $input[$key === 'logo' ? 'logo_path' : $key.'_path'] = $path;
                }
                if ($changed) {
                    if ($organizer->verification_status === VerificationStatus::Verified) {
                        $input['verification_status'] = VerificationStatus::Pending->value;
                        $input['verified_by'] = null;
                        $input['verified_at'] = null;
                    }
                    $input['verification_submitted_at'] = null;
                }
                $organizer->forceFill($input)->save();
            });
        } catch (Throwable $error) {
            foreach ($new as [$disk, $path]) {
                Storage::disk($disk)->delete($path);
            }
            throw $error;
        }

        return redirect()->route('admin.organizer.show')->with('status', 'Profil organisasi diperbarui.');
    }

    private function normalizedProtectedValue(string $key, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (in_array($key, ['latitude', 'longitude'], true)) {
            return number_format((float) $value, 6, '.', '');
        }

        return (string) $value;
    }
}
