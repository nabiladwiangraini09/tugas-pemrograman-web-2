<x-app>
    <x-slot:header>Form Tambah Peminjaman</x-slot:header>

    <div class="container py-4">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Anggota -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Anggota</label>
                        <select name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach ($anggotas as $anggota)
                                <option value="{{ $anggota->id }}">{{ $anggota->nama_anggota }}</option>
                            @endforeach
                        </select>
                        @error('anggota_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pilih Buku -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Buku</label>
                        <select name="buku_id" class="form-select @error('buku_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach ($bukus as $buku)
                                <option value="{{ $buku->id }}">{{ $buku->judul_buku }}</option>
                            @endforeach
                        </select>
                        @error('buku_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}"
                            required>
                    </div>

                    <!-- Tanggal Kembali -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" class="form-control" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-danger">Simpan Peminjaman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app>
