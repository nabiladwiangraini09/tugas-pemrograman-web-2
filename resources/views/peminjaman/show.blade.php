<x-app>
    <x-slot:header>Detail Peminjaman</x-slot:header>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <table class="table table-bordered align-middle mb-4">
                        <tr>
                            <th width="30%" class="bg-light">Nama Anggota</th>
                            <td>{{ $peminjaman->anggota->nama_anggota ?? 'Tidak Ditemukan' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Judul Buku</th>
                            <td>{{ $peminjaman->buku->judul_buku ?? 'Tidak Ditemukan' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tanggal Pinjam</th>
                            <td>{{ $peminjaman->tanggal_pinjam }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tanggal Kembali</th>
                            <td>{{ $peminjaman->tanggal_kembali }}</td>
                        </tr>
                    </table>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali ke Daftar
                            Peminjaman</a>
                        <a href="{{ route('peminjaman.edit', $peminjaman->id) }}"
                            class="btn btn-warning text-white">Edit Peminjaman</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>
