<x-app>
    <x-slot:header>Form Tambah Buku</x-slot:header>

    <div class="container py-4">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('buku.store') }}" method="POST">
                    @csrf

                    <!-- Judul Buku -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Buku</label>
                        <input type="text" name="judul_buku"
                            class="form-control @error('judul_buku') is-invalid @enderror"
                            value="{{ old('judul_buku') }}" placeholder="Masukkan judul buku..." required>
                        @error('judul_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <input type="text" name="kategori"
                            class="form-control @error('kategori') is-invalid @enderror" value="{{ old('kategori') }}"
                            placeholder="Masukkan kategori buku..." required>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Penulis -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penulis</label>
                        <input type="text" name="penulis" class="form-control @error('penulis') is-invalid @enderror"
                            value="{{ old('penulis') }}" placeholder="Masukkan nama penulis..." required>
                        @error('penulis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Penerbit -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penerbit</label>
                        <input type="text" name="penerbit"
                            class="form-control @error('penerbit') is-invalid @enderror" value="{{ old('penerbit') }}"
                            placeholder="Masukkan nama penerbit..." required>
                        @error('penerbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tahun Terbit -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit"
                            class="form-control @error('tahun_terbit') is-invalid @enderror"
                            value="{{ old('tahun_terbit') }}" placeholder="Contoh: 2024" required>
                        @error('tahun_terbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-danger">Simpan Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app>
