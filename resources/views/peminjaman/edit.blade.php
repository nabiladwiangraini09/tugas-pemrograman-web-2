<x-app>
    <x-slot:header>Edit Peminjaman</x-slot:header>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="anggota_id" class="form-label">Pilih Anggota</label>
                            <select name="anggota_id" id="anggota_id"
                                class="form-select @error('anggota_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach ($anggotas as $anggota)
                                    <option value="{{ $anggota->id }}"
                                        {{ old('anggota_id', $peminjaman->anggota_id) == $anggota->id ? 'selected' : '' }}>
                                        {{ $anggota->nama_anggota }}
                                    </option>
                                @endforeach
                            </select>
                            @error('anggota_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="buku_id" class="form-label">Pilih Buku</label>
                            <select name="buku_id" id="buku_id"
                                class="form-select @error('buku_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach ($bukus as $buku)
                                    <option value="{{ $buku->id }}"
                                        {{ old('buku_id', $peminjaman->buku_id) == $buku->id ? 'selected' : '' }}>
                                        {{ $buku->judul_buku }}
                                    </option>
                                @endforeach
                            </select>
                            @error('buku_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                id="tanggal_pinjam" name="tanggal_pinjam"
                                value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" required>
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                id="tanggal_kembali" name="tanggal_kembali"
                                value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}" required>
                            @error('tanggal_kembali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-danger">Perbarui Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app>
