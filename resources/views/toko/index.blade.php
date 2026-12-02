<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    <a class="btn btn-primary my-3 py-2" href="{{ route('toko.create') }}">Tambah Data Toko</a>

    <table class="table table-bordered border table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kota</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Jumlah Karyawan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tokos as $toko)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $toko->nama }}</td>
                    <td>{{ $toko->kota }}</td>
                    <td>{{ $toko->alamat }}</td>
                    <td>{{ $toko->telepon }}</td>
                    <td>{{ $toko->email }}</td>
                    <td>{{ $toko->karyawans_count }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-warning btn-sm" href="{{ route('toko.edit', $toko) }}">edit</a>
                        <form method="POST" action="{{ route('toko.destroy', $toko) }}" class="d-inline">
                            @csrf
                            @method('delete')

                            <a class="btn btn-info btn-sm" href="{{ route('toko.show', $toko) }}">show</a>

                            <button type="submit" class="btn btn-danger btn-sm d-inline"
                                onclick="return confirm('Yakin ingin menghapus toko ini? Semua karyawan di toko ini juga akan terhapus.')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-app>
