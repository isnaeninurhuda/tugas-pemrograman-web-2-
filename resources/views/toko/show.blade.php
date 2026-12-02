<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-3 py-2" href="{{ route('toko.index') }}">Kembali</a>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $toko->nama }}</h5>
            <p class="card-text"><strong>Kota:</strong> {{ $toko->kota }}</p>
            <p class="card-text"><strong>Alamat:</strong> {{ $toko->alamat }}</p>
            <p class="card-text"><strong>Telepon:</strong> {{ $toko->telepon }}</p>
            <p class="card-text"><strong>Email:</strong> {{ $toko->email }}</p>
            <p class="card-text"><strong>Jumlah Karyawan:</strong> {{ $toko->karyawans->count() }}</p>
        </div>
    </div>

    <h5>Daftar Karyawan</h5>
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Jabatan</th>
                <th>Telepon</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($toko->karyawans as $karyawan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $karyawan->nama }}</td>
                    <td>{{ $karyawan->nip }}</td>
                    <td>{{ $karyawan->jabatan }}</td>
                    <td>{{ $karyawan->telepon }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada karyawan di toko ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-app>
