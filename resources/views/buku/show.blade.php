<x-app>
    <x-slot:header>Detail Buku</x-slot:header>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Judul Buku</th>
                            <td>{{ $buku->judul_buku }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>{{ $buku->kategori }}</td>
                        </tr>
                        <tr>
                            <th>Penulis</th>
                            <td>{{ $buku->penulis }}</td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td>{{ $buku->penerbit }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td>{{ $buku->tahun_terbit }}</td>
                        </tr>
                    </table>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali ke Daftar
                            buku</a>
                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning text-white">Edit buku</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app>
