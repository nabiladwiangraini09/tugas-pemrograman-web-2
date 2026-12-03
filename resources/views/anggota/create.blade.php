<x-app>
    <x-slot:header>Form Tambah Anggota</x-slot:header>

    <div class="container py-4">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('anggota.store') }}" method="POST">
                    @csrf

                    <!-- Nama Anggota -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Anggota</label>
                        <input type="text" name="nama_anggota"
                            class="form-control @error('nama_anggota') is-invalid @enderror"
                            value="{{ old('nama_anggota') }}" placeholder="Masukkan nama lengkap..." required>
                        @error('nama_anggota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3"
                            placeholder="Masukkan alamat lengkap..." required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- No Telepon -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">No Telepon</label>
                        <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror"
                            value="{{ old('telepon') }}" placeholder="Contoh: 081234567890" required>
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-danger">Simpan Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app>
