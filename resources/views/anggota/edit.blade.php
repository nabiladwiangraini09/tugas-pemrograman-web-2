<x-app>
    <x-slot:header>Edit Anggota</x-slot:header>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_anggota" class="form-label">Nama Anggota</label>
                            <input type="text" class="form-control @error('nama_anggota') is-invalid @enderror"
                                id="nama_anggota" name="nama_anggota"
                                value="{{ old('nama_anggota', $anggota->nama_anggota) }}" required>
                            @error('nama_anggota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3"
                                required>{{ old('alamat', $anggota->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telepon" class="form-label">No Telepon</label>
                            <input type="text" class="form-control @error('telepon') is-invalid @enderror"
                                id="telepon" name="telepon" value="{{ old('telepon', $anggota->telepon) }}" required>
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-danger">Perbarui Anggota</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app>
