@extends('templates.york.blades.layouts.user')

@section('content')
    @php
        $hasUsername = !empty($user->getRawOriginal('username'));
        $photoUrl = $user->photo ? asset($user->photo) : null;
        $initials = strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1));
        $emailVerified = !is_null($user->email_verified_at);
    @endphp

    <div class="relative min-h-screen pb-12">
        <div class="pointer-events-none fixed right-0 top-0 -z-0 h-[38rem] w-[38rem] -translate-y-1/3 translate-x-1/3 rounded-full bg-amber-500/[0.04] blur-[140px]"></div>
        <div class="relative z-10 mx-auto max-w-7xl space-y-4">
            <header class="rounded-2xl border border-white/[0.08] bg-[#111318] p-5 sm:p-6"><div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between"><div><div class="mb-2 flex items-center gap-2 text-[9px] font-bold uppercase tracking-[0.2em] text-amber-400"><span class="h-1.5 w-1.5 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(247,166,0,.75)]"></span>{{ __('Account settings') }}</div><h1 class="font-heading text-2xl font-black tracking-tight text-white sm:text-3xl">{{ __('Profile Settings') }}</h1><p class="mt-1.5 max-w-2xl text-xs leading-5 text-slate-400">{{ __('Manage your profile image, permanent account identity, username, and preferred language.') }}</p></div>@include('templates.york.blades.user.account.partials.sidebar')</div></header>

            <form id="profile-update-form" action="{{ route('user.account.profile.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                @csrf
                <aside class="space-y-4">
                    <section class="rounded-2xl border border-white/[0.08] bg-[#111318] p-5">
                        <div class="text-center"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Profile Photo') }}</p><label for="profile-photo" class="group relative mx-auto mt-4 block h-28 w-28 cursor-pointer overflow-hidden rounded-2xl border border-amber-400/20 bg-amber-400/[0.05]">
                            <img id="profile-photo-preview" src="{{ $photoUrl ?? '' }}" alt="{{ __('Profile photo') }}" class="h-full w-full object-cover {{ $photoUrl ? '' : 'hidden' }}">
                            <span id="profile-photo-placeholder" class="flex h-full w-full items-center justify-center text-2xl font-black text-amber-400 {{ $photoUrl ? 'hidden' : '' }}">{{ $initials }}</span>
                            <span class="absolute inset-0 flex items-center justify-center bg-black/70 text-[9px] font-black uppercase tracking-wider text-white opacity-0 transition group-hover:opacity-100">{{ __('Change Photo') }}</span>
                        </label><input id="profile-photo" type="file" name="photo" accept="image/jpeg,image/png,image/gif" class="sr-only"><h2 class="mt-4 text-sm font-black text-white">{{ $user->first_name }} {{ $user->last_name }}</h2><p class="mt-1 break-all font-mono text-[9px] text-slate-600">{{ $user->email }}</p><button type="button" id="choose-profile-photo" class="mt-4 rounded-lg border border-white/[0.09] px-4 py-2 text-[9px] font-bold uppercase text-slate-400 transition hover:bg-white/[0.04] hover:text-white">{{ __('Choose Image') }}</button><p id="profile-photo-name" class="mt-2 truncate text-[8px] text-slate-700">{{ __('JPG, PNG, or GIF · Maximum 2 MB') }}</p></div>
                    </section>

                    <section class="rounded-2xl border border-white/[0.08] bg-[#111318] p-5"><h2 class="text-sm font-black text-white">{{ __('Account Overview') }}</h2><dl class="mt-4 divide-y divide-white/[0.06]">
                        <div class="flex items-center justify-between gap-4 py-3"><dt class="text-[10px] text-slate-500">{{ __('Email') }}</dt><dd><span class="rounded-full border px-2 py-1 text-[8px] font-black uppercase {{ $emailVerified ? 'border-emerald-400/15 bg-emerald-400/[0.07] text-emerald-400' : 'border-amber-400/15 bg-amber-400/[0.07] text-amber-400' }}">{{ $emailVerified ? __('Verified') : __('Unverified') }}</span></dd></div>
                        <div class="flex items-center justify-between gap-4 py-3"><dt class="text-[10px] text-slate-500">{{ __('Member Since') }}</dt><dd class="font-mono text-[10px] font-bold text-slate-300">{{ $user->created_at?->format('M Y') ?? __('N/A') }}</dd></div>
                        <div class="flex items-center justify-between gap-4 py-3"><dt class="text-[10px] text-slate-500">{{ __('Referral Code') }}</dt><dd class="font-mono text-[10px] font-bold text-amber-400">{{ $user->referral_code ?? __('N/A') }}</dd></div>
                    </dl></section>
                </aside>

                <section class="overflow-hidden rounded-2xl border border-white/[0.08] bg-[#111318] lg:col-span-2"><div class="border-b border-white/[0.07] p-4 sm:p-5"><h2 class="text-sm font-black text-white">{{ __('Personal Information') }}</h2><p class="mt-1 text-[10px] text-slate-500">{{ __('Verified identity fields are locked to protect your account.') }}</p></div>
                    <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 sm:p-5">
                        <div class="sm:col-span-2"><label for="profile-username" class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Username') }}</label><input id="profile-username" type="text" name="username" value="{{ old('username', $user->getRawOriginal('username')) }}" placeholder="{{ __('Set your username') }}" @readonly($hasUsername) autocomplete="username" class="mt-2 h-11 w-full rounded-xl border border-white/[0.09] bg-[#0b0e11] px-3 font-mono text-xs text-white outline-none placeholder:text-slate-700 focus:border-amber-400/60 disabled:opacity-50 {{ $hasUsername ? 'cursor-not-allowed opacity-60' : '' }}">@if ($hasUsername)<p class="mt-2 text-[9px] text-slate-600">{{ __('Your username is permanent and cannot be changed.') }}</p>@else<p class="mt-2 text-[9px] text-slate-600">{{ __('Use 3–255 letters, numbers, dashes, or underscores. This can only be set once.') }}</p>@endif</div>
                        <div><label for="profile-first-name" class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('First Name') }}</label><input id="profile-first-name" type="text" value="{{ $user->getRawOriginal('first_name') }}" readonly class="mt-2 h-11 w-full cursor-not-allowed rounded-xl border border-white/[0.07] bg-[#0b0e11] px-3 text-xs text-slate-500 outline-none"></div>
                        <div><label for="profile-last-name" class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Last Name') }}</label><input id="profile-last-name" type="text" value="{{ $user->getRawOriginal('last_name') }}" readonly class="mt-2 h-11 w-full cursor-not-allowed rounded-xl border border-white/[0.07] bg-[#0b0e11] px-3 text-xs text-slate-500 outline-none"></div>
                        <div class="sm:col-span-2"><label for="profile-email" class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Email Address') }}</label><input id="profile-email" type="email" value="{{ $user->getRawOriginal('email') }}" readonly class="mt-2 h-11 w-full cursor-not-allowed rounded-xl border border-white/[0.07] bg-[#0b0e11] px-3 font-mono text-xs text-slate-500 outline-none"></div>
                        <div class="sm:col-span-2"><label for="profile-language" class="text-[9px] font-bold uppercase tracking-wider text-slate-500">{{ __('Preferred Language') }}</label><select id="profile-language" name="lang" required class="mt-2 h-11 w-full rounded-xl border border-white/[0.09] bg-[#0b0e11] px-3 text-xs text-white outline-none focus:border-amber-400/60">@foreach (config('languages') as $code => $lang)<option value="{{ $code }}" @selected(old('lang', $user->lang) === $code)>{{ $lang['name'] }}</option>@endforeach</select><p class="mt-2 text-[9px] text-slate-600">{{ __('This controls the language used for your account experience.') }}</p></div>
                    </div>
                    <div class="flex flex-col-reverse gap-3 border-t border-white/[0.07] p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5"><p class="text-[9px] text-slate-600">{{ __('Changes apply after the profile is saved.') }}</p><button type="submit" class="min-h-11 w-full rounded-xl bg-amber-400 px-6 text-[10px] font-black uppercase tracking-wider text-black transition hover:bg-amber-300 sm:w-auto">{{ __('Save Profile') }}</button></div>
                </section>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('profile-photo');
            document.getElementById('choose-profile-photo').addEventListener('click', () => input.click());
            input.addEventListener('change', function() {
                const file = this.files?.[0];
                if (!file) return;
                if (!['image/jpeg', 'image/png', 'image/gif'].includes(file.type) || file.size > 2 * 1024 * 1024) { this.value = ''; if (typeof toastNotification === 'function') toastNotification({{ Illuminate\Support\Js::from(__('Choose a JPG, PNG, or GIF image no larger than 2 MB.')) }}, 'error'); return; }
                const preview = document.getElementById('profile-photo-preview'); preview.src = URL.createObjectURL(file); preview.classList.remove('hidden'); document.getElementById('profile-photo-placeholder').classList.add('hidden'); document.getElementById('profile-photo-name').textContent = file.name;
            });
        });
    </script>
@endpush
