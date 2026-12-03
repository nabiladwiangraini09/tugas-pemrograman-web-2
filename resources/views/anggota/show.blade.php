<x-app>
    <x-slot:header>Detail Anggota</x-slot:header>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama Anggota</th>
                                <td>{{ $anggota->nama_anggota }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $anggota->alamat }}</td>
                            </tr>
                            <tr>
                                <th>No Telepon</th>
                                <td>{{ $anggota->telepon }}</td>
                            </tr>
                        </table>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali ke Daftar Anggota</a>
                            <a href="{{ url('/anggota/' . $anggota->id . '/edit') }}"
                                class="btn btn-warning text-white">Edit
                                Anggota</a>
                        </div>
                </div>
            </div>
        </div>
    </div>
</x-app>
