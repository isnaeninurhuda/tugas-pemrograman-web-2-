<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-3 py-2" href="{{ route('karyawan.index') }}">Kembali</a>

    <form method="POST" action="{{ route('karyawan.update', $karyawan) }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="toko_id" class="form-label">Toko</label>
            <select class="form-select @error('toko_id') is-invalid @enderror" id="toko_id" name="toko_id">
                <option value="">-- Pilih Toko --</option>
                @foreach ($tokos as $toko)
                    <option value="{{ $toko->id }}"
                        {{ old('toko_id', $karyawan->toko_id) == $toko->id ? 'selected' : '' }}>
                        {{ $toko->nama }}
                    </option>
                @endforeach
            </select>
            @error('toko_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                value="{{ old('nama', $karyawan->nama) }}">
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nip" class="form-label">NIP</label>
            <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip"
                value="{{ old('nip', $karyawan->nip) }}">
            @error('nip')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                name="email" value="{{ old('email', $karyawan->email) }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon"
                name="telepon" value="{{ old('telepon', $karyawan->telepon) }}">
            @error('telepon')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="jabatan" class="form-label">Jabatan</label>
            <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan"
                name="jabatan" value="{{ old('jabatan', $karyawan->jabatan) }}">
            @error('jabatan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="gaji" class="form-label">Gaji</label>
            <input type="number" class="form-control @error('gaji') is-invalid @enderror" id="gaji" name="gaji"
                value="{{ old('gaji', $karyawan->gaji) }}">
            @error('gaji')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
            <input type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror" id="tanggal_masuk"
                name="tanggal_masuk" value="{{ old('tanggal_masuk', $karyawan->tanggal_masuk) }}">
            @error('tanggal_masuk')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

</x-app>
