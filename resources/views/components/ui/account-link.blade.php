@php
    $user = auth()->user();
    $super = $user->role === \App\Enums\UserRole::SuperAdmin;
    $verify = !$super && !$user->hasVerifiedEmail();
    $target = $super ? 'super.dashboard' : ($verify ? 'verification.notice' : 'admin.dashboard');
@endphp
<a class="pill" href="{{ route($target) }}">
    <x-ui.icon name="user-round"/>
    {{ $verify ? 'Verifikasi email' : 'Dasbor' }}
</a>
