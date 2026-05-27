<section>
    <header class="mb-3">
        <h2 class="h5 text-white">Informasi profil</h2>
        <p class="text-muted-bp small mb-0">Perbarui username, email, alamat pengiriman, dan nomor HP. Alamat dan nomor HP wajib diisi sebelum checkout.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <x-input-label for="username" value="Username" class="text-white" />
            <x-text-input id="username" name="username" type="text" :value="old('username', $user->username)" required autofocus autocomplete="username" />
            <x-input-error class="mt-1" :messages="$errors->get('username')" />
        </div>

        <div class="mb-3">
            <x-input-label for="email" value="Email" class="text-white" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="email" />
            <x-input-error class="mt-1" :messages="$errors->get('email')" />
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label text-white">Alamat pengiriman</label>
            <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat lengkap untuk pengiriman">{{ old('alamat', $user->alamat) }}</textarea>
            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label text-white">Nomor HP</label>
            <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $user->no_hp) }}" class="form-control @error('no_hp') is-invalid @enderror" placeholder="Contoh: 081234567890" autocomplete="tel">
            @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex align-items-center gap-3 flex-wrap">
            <x-primary-button>Simpan</x-primary-button>
            @if (session('status') === 'profile-updated')
                <span class="text-success small">Tersimpan.</span>
            @endif
        </div>
    </form>
</section>
