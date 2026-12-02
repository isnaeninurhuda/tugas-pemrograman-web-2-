<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-3 py-2" href="{{ route('karyawan.index') }}">Kembali</a>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $karyawan->nama }}</h5>
            <p class="card-text"><strong>NIP:</strong> {{ $karyawan->nip }}</p>
            <p class="card-text"><strong>Email:</strong> {{ $karyawan->email }}</p>
            <p class="card-text"><strong>Telepon:</strong> {{ $karyawan->telepon }}</p>
            <p class="card-text"><strong>Jabatan:</strong> {{ $karyawan->jabatan }}</p>
            <p class="card-text"><strong>Gaji:</strong> Rp.{{ number_format($karyawan->gaji, 0, ',', '.') }}</p>
            <p class="card-text"><strong>Tanggal Masuk:</strong> {{ $karyawan->tanggal_masuk }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Toko Tempat Bekerja</h5>
            <p class="card-text"><strong>Nama Toko:</strong> {{ $karyawan->toko->nama }}</p>
            <p class="card-text"><strong>Kota:</strong> {{ $karyawan->toko->kota }}</p>
            <p class="card-text"><strong>Alamat:</strong> {{ $karyawan->toko->alamat }}</p>
            <p class="card-text"><strong>Telepon:</strong> {{ $karyawan->toko->telepon }}</p>
            <a class="btn btn-info btn-sm" href="{{ route('toko.show', $karyawan->toko) }}">Lihat Detail Toko</a>
        </div>
    </div>
</x-app>
