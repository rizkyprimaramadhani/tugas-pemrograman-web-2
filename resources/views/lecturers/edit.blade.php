
<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card bg-dark text-white border-secondary">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">Edit Data Lecturer</h4>

                    <form method="POST" action="{{ route('lecturers.update', $lecturer->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Nama Dosen --}}
                        <div class="mb-3">
                            <label for="nama_dosen" class="form-label">Nama Dosen</label>
                            <input type="text"
                                class="form-control text-white bg-dark @error('nama_dosen') is-invalid @enderror"
                                id="nama_dosen"
                                name="nama_dosen"
                                value="{{ old('nama_dosen', $lecturer->nama_dosen) }}"
                                placeholder="Masukkan nama dosen">

                            @error('nama_dosen')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NIDN --}}
                        <div class="mb-3">
                            <label for="nidn" class="form-label">NIDN</label>
                            <input type="text"
                                class="form-control text-white bg-dark @error('nidn') is-invalid @enderror"
                                id="nidn"
                                name="nidn"
                                value="{{ old('nidn', $lecturer->nidn) }}"
                                placeholder="Masukkan NIDN (10 digit)">

                            @error('nidn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email"
                                class="form-control text-white bg-dark @error('email') is-invalid @enderror"
                                id="email"
                                name="email"
                                value="{{ old('email', $lecturer->email) }}"
                                placeholder="Masukkan email">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- No Telepon --}}
                        <div class="mb-4">
                            <label for="no_telepon" class="form-label">No. Telepon</label>
                            <input type="text"
                                class="form-control text-white bg-dark @error('no_telepon') is-invalid @enderror"
                                id="no_telepon"
                                name="no_telepon"
                                value="{{ old('no_telepon', $lecturer->no_telepon) }}"
                                placeholder="Masukkan nomor telepon">

                            @error('no_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a class="btn btn-danger rounded px-4"
                                href="{{ route('lecturers.index') }}">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-success rounded px-4">
                                Update
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</x-app>
