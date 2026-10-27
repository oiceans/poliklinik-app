<x-layouts.app title="Tambah Dokter">
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('dokter.index') }}"
            class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600 transition hover:bg-slate-200"
            aria-label="Kembali ke data dokter">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Tambah Dokter</h2>
    </div>

    <div class="card rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-6 md:p-8">
            @if($polis->isEmpty())
                <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Belum ada poli. Tambahkan Poli Umum atau Poli Gigi terlebih dahulu sebelum mendaftarkan dokter.
                </div>
            @endif

            <form action="{{ route('dokter.store') }}" method="POST">
                @csrf

                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="nama" class="mb-1 block text-sm font-semibold text-slate-700">
                            Nama Dokter <span class="text-red-500">*</span>
                        </label>
                        <input id="nama" type="text" name="nama" value="{{ old('nama') }}"
                            placeholder="Masukkan nama dokter..." required
                            class="w-full rounded-lg border-2 px-4 py-2 focus:border-primary focus:outline-none @error('nama') border-red-500 @enderror">
                        @error('nama')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            placeholder="Masukkan email..." required
                            class="w-full rounded-lg border-2 px-4 py-2 focus:border-primary focus:outline-none @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_ktp" class="mb-1 block text-sm font-semibold text-slate-700">
                            No. KTP <span class="text-red-500">*</span>
                        </label>
                        <input id="no_ktp" type="text" name="no_ktp" value="{{ old('no_ktp') }}"
                            maxlength="16" placeholder="Masukkan No. KTP..." required
                            class="w-full rounded-lg border-2 px-4 py-2 focus:border-primary focus:outline-none @error('no_ktp') border-red-500 @enderror">
                        @error('no_ktp')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_hp" class="mb-1 block text-sm font-semibold text-slate-700">
                            No. HP <span class="text-red-500">*</span>
                        </label>
                        <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}"
                            maxlength="15" placeholder="Masukkan No. HP..." required
                            class="w-full rounded-lg border-2 px-4 py-2 focus:border-primary focus:outline-none @error('no_hp') border-red-500 @enderror">
                        @error('no_hp')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label for="alamat" class="mb-1 block text-sm font-semibold text-slate-700">
                        Alamat <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat..." required
                        class="w-full rounded-lg border-2 px-4 py-2 focus:border-primary focus:outline-none @error('alamat') border-red-500 @enderror">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="id_poli" class="mb-1 block text-sm font-semibold text-slate-700">
                        Poli Dokter <span class="text-red-500">*</span>
                    </label>
                    <select id="id_poli" name="id_poli" required @disabled($polis->isEmpty())
                        class="w-full rounded-lg border-2 bg-white px-4 py-2 focus:border-primary focus:outline-none @error('id_poli') border-red-500 @enderror">
                        <option value="">-- Pilih Poli Dokter --</option>
                        @foreach($polis as $poli)
                            <option value="{{ $poli->id }}" @selected((string) old('id_poli') === (string) $poli->id)>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-500">
                        Pilih poli tempat dokter bertugas. Pasien akan menemukan dokter ini saat memilih poli tersebut.
                    </p>
                    @error('id_poli')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8">
                    <label for="password" class="mb-1 block text-sm font-semibold text-slate-700">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input id="password" type="password" name="password" required
                        placeholder="Minimal 6 karakter..."
                        class="w-full rounded-lg border-2 px-4 py-2 focus:border-primary focus:outline-none @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" @disabled($polis->isEmpty())
                        class="inline-flex items-center gap-2 rounded-lg bg-primary px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-50">
                        <i class="fas fa-save"></i>
                        Simpan Dokter
                    </button>
                    <a href="{{ route('dokter.index') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-slate-100 px-6 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
