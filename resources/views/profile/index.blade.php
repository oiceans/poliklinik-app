<x-layouts.app title="Profile & Keamanan Akun">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Profile Pengguna</h2>
        <p class="mt-1 text-sm text-slate-500">Informasi akun dan pengaturan keamanan password Anda.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Kartu Informasi Profile --}}
        <div class="card rounded-2xl border border-slate-200 bg-base-100 shadow-md">
            <div class="card-body p-6">
                <div class="mb-4 flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div style="background-color: #2d4499; color: #ffffff;"
                        class="flex h-12 w-12 items-center justify-center rounded-xl text-lg font-bold">
                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">{{ $user->nama }}</h3>
                        <span class="inline-block rounded-md bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold uppercase text-[#2d4499]">
                            {{ $user->role }}
                        </span>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div>
                        <span class="block text-xs text-slate-500">Email</span>
                        <span class="font-medium text-slate-800">{{ $user->email }}</span>
                    </div>

                    @if($user->role === 'pasien' && $user->no_rm)
                        <div>
                            <span class="block text-xs text-slate-500">No. Rekam Medis</span>
                            <span class="font-medium text-slate-800">{{ $user->no_rm }}</span>
                        </div>
                    @endif

                    @if($user->role === 'dokter')
                        <div>
                            <span class="block text-xs text-slate-500">Poli</span>
                            <span class="font-medium text-slate-800">{{ $user->poli->nama_poli ?? '-' }}</span>
                        </div>
                    @endif

                    <div>
                        <span class="block text-xs text-slate-500">No. KTP</span>
                        <span class="font-medium text-slate-800">{{ $user->no_ktp ?? '-' }}</span>
                    </div>

                    <div>
                        <span class="block text-xs text-slate-500">No. HP</span>
                        <span class="font-medium text-slate-800">{{ $user->no_hp ?? '-' }}</span>
                    </div>

                    <div>
                        <span class="block text-xs text-slate-500">Alamat</span>
                        <span class="font-medium text-slate-800">{{ $user->alamat ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kartu Form Ganti Password --}}
        <div class="card rounded-2xl border border-slate-200 bg-base-100 shadow-md lg:col-span-2">
            <div class="card-body p-6 md:p-7">
                <h3 class="mb-1 text-lg font-bold text-slate-800">Ganti Password</h3>
                <p class="mb-5 text-sm text-slate-500">Pastikan password baru minimal 6 karakter dan mudah Anda ingat.</p>

                {{-- Pesan Sukses --}}
                @if(session('success'))
                    <div style="background-color: #d1fae5; border: 1px solid #6ee7b7; color: #065f46;"
                        class="mb-5 flex items-center gap-2.5 rounded-xl px-4 py-3 text-sm font-semibold">
                        <i class="fas fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ $passwordActionRoute }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Kolom 1: Password Lama --}}
                    <div class="mb-5">
                        <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="current_password" name="current_password"
                                placeholder="Masukkan password lama Anda"
                                style="@error('current_password') border-color: #dc2626; @enderror"
                                class="input input-bordered w-full rounded-lg pr-10 text-sm @error('current_password') input-error @enderror"
                                required>
                            <button type="button" data-toggle-password="current_password"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
                                tabindex="-1">
                                <i class="fas fa-eye text-xs"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p style="color: #dc2626;" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium">
                                <i class="fas fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Kolom 2: Password Baru --}}
                    <div class="mb-5">
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password"
                                placeholder="Masukkan password baru (minimal 6 karakter)"
                                style="@error('password') border-color: #dc2626; @enderror"
                                class="input input-bordered w-full rounded-lg pr-10 text-sm @error('password') input-error @enderror"
                                required>
                            <button type="button" data-toggle-password="password"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
                                tabindex="-1">
                                <i class="fas fa-eye text-xs"></i>
                            </button>
                        </div>
                        @error('password')
                            <p style="color: #dc2626;" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium">
                                <i class="fas fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Kolom 3: Konfirmasi Password Baru --}}
                    <div class="mb-6">
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Ulangi password baru Anda"
                                style="@error('password_confirmation') border-color: #dc2626; @enderror"
                                class="input input-bordered w-full rounded-lg pr-10 text-sm @error('password_confirmation') input-error @enderror"
                                required>
                            <button type="button" data-toggle-password="password_confirmation"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
                                tabindex="-1">
                                <i class="fas fa-eye text-xs"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p style="color: #dc2626;" class="mt-1.5 flex items-center gap-1.5 text-xs font-medium">
                                <i class="fas fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit"
                            style="background-color: #2d4499; color: #ffffff;"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#2d4499] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1e2d6b]">
                            <i class="fas fa-key"></i>
                            Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.togglePassword);
                const icon = button.querySelector('i');
                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
            });
        });
    </script>
    @endpush
</x-layouts.app>