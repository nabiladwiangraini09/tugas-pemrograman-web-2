<x-app>
    <x-slot:header>Peminjaman</x-slot:header>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Peminjaman</h2>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-danger">+ Create Peminjaman</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjamans as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->anggota->nama_anggota ?? 'Tidak Ditemukan' }}</td>
                                <td>{{ $item->buku->judul_buku ?? 'Tidak Ditemukan' }}</td>
                                <td>{{ $item->tanggal_pinjam }}</td>
                                <td>{{ $item->tanggal_kembali }}</td>
                                <td>
                                    <a href="{{ route('peminjaman.show', $item->id) }}"
                                        class="btn btn-info btn-sm text-white">Detail</a>
                                    <a href="{{ route('peminjaman.edit', $item->id) }}"
                                        class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app>
