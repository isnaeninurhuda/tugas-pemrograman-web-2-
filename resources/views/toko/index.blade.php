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

    <div class="table-responsive">
        <table id="example" class="table table-bordered border table-hover">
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
                            <div class="d-flex gap-1">
                                <a class="btn btn-warning btn-sm" href="{{ route('toko.edit', $toko) }}">edit</a>

                                <a class="btn btn-info btn-sm" href="{{ route('toko.show', $toko) }}">show</a>

                                <form method="POST" action="{{ route('toko.destroy', $toko) }}">
                                    @csrf
                                    @method('delete')

                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus toko ini? Semua karyawan di toko ini juga akan terhapus.')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#tabel-data').DataTable({
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json'
                    },
                    columnDefs: [{
                        orderable: false,
                        targets: -1
                    }]
                });
            });
        </script>
    @endpush
</x-app>
