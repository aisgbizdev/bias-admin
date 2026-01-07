@extends('layouts.app')

@section('title', 'Ubah Password')
@section('page_title', 'Ubah Password')

@section('content')
    @php
        $initials = 'BP';
        if (!empty($user->name)) {
            $nameParts = preg_split('/\s+/', trim($user->name));
            if (count($nameParts) >= 2) {
                $initials = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
            } else {
                $initials = strtoupper(substr($nameParts[0], 0, 2));
            }
        }
    @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-4">
            <div
                class="rounded-2xl border border-violet-800/60 bg-gradient-to-br from-violet-900/80 to-rose-900/70 p-4 sm:p-6 shadow-xl">
                <div class="flex items-center gap-4">
                    <span
                        class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-linear-to-br from-violet-500 to-rose-400 text-lg font-semibold text-white">
                        {{ $initials }}
                    </span>
                    <div>
                        <p class="text-sm text-rose-200/80">Masuk sebagai</p>
                        <h2 class="text-xl font-semibold text-rose-50">{{ $user->name }}</h2>
                        <p class="text-xs text-rose-200/70">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4">
                        <p class="text-xs text-rose-200/70">Role</p>
                        <p class="mt-2 text-lg font-semibold text-rose-50">{{ $user->role ?? 'User' }}</p>
                    </div>
                    <div class="rounded-xl border border-violet-800/60 bg-violet-900/60 p-4">
                        <p class="text-xs text-rose-200/70">Status</p>
                        <p class="mt-2 text-lg font-semibold text-rose-50">Aktif</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-violet-800/60 bg-violet-950/80 p-4 sm:p-5 shadow-xl">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-rose-200/80">Navigasi</h3>
                <div class="mt-3 space-y-2">
                    <a href="{{ route('profile.show') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-violet-800/60 bg-violet-900/60 px-4 py-2 text-sm font-semibold text-rose-50 transition hover:border-rose-400/70">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                        Kembali ke profil
                    </a>
                    <a href="{{ route('profile.edit') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-violet-800/60 bg-violet-900/60 px-4 py-2 text-sm font-semibold text-rose-50 transition hover:border-rose-400/70">
                        <i class="fa-solid fa-user-pen text-xs"></i>
                        Ubah data diri
                    </a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            @if (session('status_password'))
                <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-100">
                    {{ session('status_password') }}
                </div>
            @endif

            <form id="password-form" method="POST" action="{{ route('profile.password') }}"
                class="rounded-2xl border border-violet-800/60 bg-violet-950/80 p-4 sm:p-6 shadow-xl space-y-6">
                @csrf
                @method('PUT')
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-rose-50">Ubah Password</h3>
                        <p class="text-sm text-rose-200/80">Gunakan password kuat untuk keamanan maksimal.</p>
                    </div>
                    <span class="rounded-full bg-amber-500/20 px-3 py-1 text-xs font-medium text-amber-100">Keamanan</span>
                </div>

                @if ($errors->password->any())
                    <div class="rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-100">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->password->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="space-y-2 md:col-span-2">
                        <label for="current_password" class="text-sm text-rose-100/90">Password Sekarang</label>
                        <input type="password" id="current_password" name="current_password" required
                            class="w-full rounded-lg border border-violet-800/70 bg-violet-950/70 px-4 py-3 text-rose-50 placeholder-rose-200/60 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/40" />
                    </div>
                    <div class="space-y-2">
                        <label for="password" class="text-sm text-rose-100/90">Password Baru</label>
                        <input type="password" id="password" name="password" required
                            class="w-full rounded-lg border border-violet-800/70 bg-violet-950/70 px-4 py-3 text-rose-50 placeholder-rose-200/60 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/40" />
                    </div>
                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-sm text-rose-100/90">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full rounded-lg border border-violet-800/70 bg-violet-950/70 px-4 py-3 text-rose-50 placeholder-rose-200/60 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/40" />
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-rose-200/70">Minimal 8 karakter, kombinasikan huruf, angka, dan simbol.</p>
                    <button type="button" data-modal-trigger data-modal-target="modal-password" data-form="password-form"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-amber-500 via-fuchsia-500 to-rose-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition hover:shadow-fuchsia-500/30 focus:outline-none focus:ring-2 focus:ring-rose-300/60 sm:w-auto">
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modals --}}
    <div id="modal-password" data-modal
        class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/70 px-4 py-6 backdrop-blur transition opacity-0 pointer-events-none">
        <div
            class="w-full max-w-md rounded-2xl border border-amber-600/50 bg-violet-950/90 p-6 shadow-2xl shadow-amber-900/40">
            <div class="flex items-start gap-3">
                <span
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-600/25 text-amber-100">
                    <i class="fa-solid fa-key"></i>
                </span>
                <div class="flex-1">
                    <h4 class="text-lg font-semibold text-rose-50">Konfirmasi ubah password?</h4>
                    <p class="text-sm text-rose-200/80">Anda akan keluar dari sesi lain yang aktif.</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" data-modal-close
                    class="rounded-lg border border-violet-800/70 bg-violet-900/60 px-4 py-2 text-sm font-semibold text-rose-100 transition hover:border-rose-400/60">Batal</button>
                <button type="button" data-modal-confirm
                    class="rounded-lg bg-gradient-to-r from-amber-500 to-rose-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition hover:shadow-fuchsia-500/30">Ya,
                    ubah</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleModal = (modal, show) => {
                if (!modal) return;
                modal.classList.toggle('hidden', !show);
                modal.classList.toggle('opacity-0', !show);
                modal.classList.toggle('pointer-events-none', !show);
            };

            document.querySelectorAll('[data-modal-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-modal-target');
                    const formId = btn.getAttribute('data-form');
                    const modal = document.getElementById(targetId);
                    if (!modal) return;
                    modal.dataset.form = formId || '';
                    toggleModal(modal, true);
                });
            });

            document.querySelectorAll('[data-modal-confirm]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const modal = btn.closest('[data-modal]');
                    if (!modal) return;
                    const formId = modal.dataset.form;
                    const form = formId ? document.getElementById(formId) : null;
                    toggleModal(modal, false);
                    form?.submit();
                });
            });

            document.querySelectorAll('[data-modal-close]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const modal = btn.closest('[data-modal]');
                    toggleModal(modal, false);
                });
            });

            document.querySelectorAll('[data-modal]').forEach((modal) => {
                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        toggleModal(modal, false);
                    }
                });
            });

            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    document.querySelectorAll('[data-modal]').forEach((modal) => toggleModal(modal, false));
                }
            });
        });
    </script>
@endpush
