<section>
    <header class="mb-3">
        <h2 class="h5 text-danger">Hapus akun</h2>
        <p class="text-muted-bp small mb-0">
            Setelah akun dihapus, semua data terkait akan dihapus permanen. Sebelum menghapus, unduh data yang ingin Anda simpan.
        </p>
    </header>

    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
        Hapus akun
    </button>

    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="modal-header">
                        <h2 class="modal-title h5" id="confirmUserDeletionModalLabel">Yakin ingin menghapus akun?</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-secondary small">
                            Tindakan ini tidak dapat dibatalkan. Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.
                        </p>
                        <div class="mb-0">
                            <label for="delete_account_password" class="form-label visually-hidden">Kata sandi</label>
                            <input
                                id="delete_account_password"
                                name="password"
                                type="password"
                                class="form-control {{ $errors->userDeletion->has('password') ? 'is-invalid' : '' }}"
                                placeholder="Kata sandi"
                            />
                            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <x-danger-button>Hapus akun</x-danger-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($errors->userDeletion->isNotEmpty())
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var el = document.getElementById('confirmUserDeletionModal');
                    if (el && window.bootstrap) {
                        new bootstrap.Modal(el).show();
                    }
                });
            </script>
        @endpush
    @endif
</section>
