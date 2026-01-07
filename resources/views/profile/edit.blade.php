@extends('layouts.app')

@section('title', 'Ubah Profil')
@section('page_title', 'Ubah Profil')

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
                    <a href="{{ route('profile.password.edit') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-amber-600/60 bg-amber-500/20 px-4 py-2 text-sm font-semibold text-amber-100 transition hover:border-rose-400/70">
                        <i class="fa-solid fa-key text-xs"></i>
                        Ubah password
                    </a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            @if (session('status_profile'))
                <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 px-4 py-3 text-sm text-emerald-100">
                    {{ session('status_profile') }}
                </div>
            @endif

            <form id="profile-form" method="POST" action="{{ route('profile.update') }}"
                class="rounded-2xl border border-violet-800/60 bg-violet-950/80 p-4 sm:p-6 shadow-xl space-y-6">
                @csrf
                @method('PUT')
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-rose-50">Informasi Akun</h3>
                        <p class="text-sm text-rose-200/80">Perbarui nama dan email akun Anda.</p>
                    </div>
                    <span class="rounded-full bg-rose-500/20 px-3 py-1 text-xs font-medium text-rose-100">Data
                        diri</span>
                </div>

                @if ($errors->profile->any())
                    <div class="rounded-xl border border-rose-500/40 bg-rose-500/15 px-4 py-3 text-sm text-rose-100">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->profile->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="space-y-2">
                        <label for="name" class="text-sm text-rose-100/90">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full rounded-lg border border-violet-800/70 bg-violet-950/70 px-4 py-3 text-rose-50 placeholder-rose-200/60 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/40" />
                    </div>
                    <div class="space-y-2">
                        <label for="email" class="text-sm text-rose-100/90">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full rounded-lg border border-violet-800/70 bg-violet-950/70 px-4 py-3 text-rose-50 placeholder-rose-200/60 outline-none focus:border-rose-400 focus:ring-2 focus:ring-rose-400/40" />
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-rose-200/70">Pastikan email aktif untuk pemulihan akun.</p>
                    <button type="button" data-modal-trigger data-modal-target="modal-profile" data-form="profile-form"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-violet-500 via-fuchsia-500 to-rose-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition hover:shadow-fuchsia-500/30 focus:outline-none focus:ring-2 focus:ring-rose-300/60 sm:w-auto">
                        Simpan Data
                    </button>
                </div>
            </form>

            <form id="delete-form" method="POST" action="{{ route('profile.destroy') }}"
                class="rounded-2xl border border-rose-800/70 bg-rose-950/70 p-4 sm:p-6 shadow-xl space-y-4">
                @csrf
                @method('DELETE')
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-rose-50">Hapus Akun</h3>
                        <p class="text-sm text-rose-200/80">Aksi ini akan menghapus akun secara permanen.</p>
                    </div>
                    <span class="rounded-full bg-rose-500/20 px-3 py-1 text-xs font-medium text-rose-100">Risiko</span>
                </div>
                <p class="text-xs text-rose-200/80">Anda akan keluar secara otomatis setelah akun dihapus.</p>
                <div class="flex justify-end">
                    <button type="button" data-modal-trigger data-modal-target="modal-delete" data-form="delete-form"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-rose-500/60 bg-rose-500/20 px-5 py-3 text-sm font-semibold text-rose-50 transition hover:bg-rose-500/30 focus:outline-none focus:ring-2 focus:ring-rose-300/60 sm:w-auto">
                        <i class="fa-solid fa-trash"></i>
                        Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modals --}}
    <div id="modal-profile" data-modal
        class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/70 px-4 py-6 backdrop-blur transition opacity-0 pointer-events-none">
        <div
            class="w-full max-w-md rounded-2xl border border-violet-800/60 bg-violet-950/90 p-6 shadow-2xl shadow-violet-900/50">
            <div class="flex items-start gap-3">
                <span
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-violet-600/30 text-violet-100">
                    <i class="fa-solid fa-floppy-disk"></i>
                </span>
                <div class="flex-1">
                    <h4 class="text-lg font-semibold text-rose-50">Simpan perubahan data diri?</h4>
                    <p class="text-sm text-rose-200/80">Pastikan nama dan email sudah benar sebelum disimpan.</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" data-modal-close
                    class="rounded-lg border border-violet-800/70 bg-violet-900/60 px-4 py-2 text-sm font-semibold text-rose-100 transition hover:border-rose-400/60">Batal</button>
                <button type="button" data-modal-confirm
                    class="rounded-lg bg-gradient-to-r from-violet-500 to-rose-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-rose-500/25 transition hover:shadow-fuchsia-500/30">Ya,
                    simpan</button>
            </div>
        </div>
    </div>

    <div id="modal-delete" data-modal
        class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 px-4 py-6 backdrop-blur transition opacity-0 pointer-events-none">
        <div
            class="w-full max-w-md rounded-2xl border border-rose-700/70 bg-rose-950/90 p-6 shadow-2xl shadow-rose-900/60">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-rose-600/30 text-rose-100">
                    <i class="fa-solid fa-trash"></i>
                </span>
                <div class="flex-1">
                    <h4 class="text-lg font-semibold text-rose-50">Hapus akun ini?</h4>
                    <p class="text-sm text-rose-200/80">Tindakan tidak dapat dibatalkan dan akan menghapus seluruh akses
                        Anda.</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" data-modal-close
                    class="rounded-lg border border-rose-700/70 bg-rose-900/60 px-4 py-2 text-sm font-semibold text-rose-100 transition hover:border-rose-400/70">Batal</button>
                <button type="button" data-modal-confirm
                    class="rounded-lg border border-rose-500/70 bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-rose-500/30 transition hover:bg-rose-500">Ya,
                    hapus</button>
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
