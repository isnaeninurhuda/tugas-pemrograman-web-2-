<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary my-3 py-2" href="{{ route('karyawan.create') }}">Tambah Data Karyawan</a>

    <div class="table-responsive">
        <table class="table table-bordered border table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th>Telepon</th>
                    <th>Gaji</th>
                    <th>Tanggal Masuk</th>
                    <th>Toko</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($karyawans as $karyawan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $karyawan->nama }}</td>
                        <td>{{ $karyawan->nip }}</td>
                        <td>{{ $karyawan->jabatan }}</td>
                        <td>{{ $karyawan->telepon }}</td>
                        <td>Rp.{{ number_format($karyawan->gaji, 0, ',', '.') }}</td>
                        <td>{{ $karyawan->tanggal_masuk }}</td>
                        <td>{{ $karyawan->toko->nama }}</td>
                        <td class="text-nowrap">
                            <div class="d-flex gap-1">
                                <a class="btn btn-warning btn-sm" href="{{ route('karyawan.edit', $karyawan) }}">edit</a>

                                <a class="btn btn-info btn-sm" href="{{ route('karyawan.show', $karyawan) }}">show</a>

                                <form method="POST" action="{{ route('karyawan.destroy', $karyawan) }}">
                                    @csrf
                                    @method('delete')

                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus karyawan ini?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app>
