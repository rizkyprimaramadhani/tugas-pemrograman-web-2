<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card bg-dark text-white border-secondary">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">Detail Lecturer</h4>

                    <div class="mb-3">
                        <label class="form-label text-info">Nama Dosen</label>
                        <p>{{ $lecturer->nama_dosen }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-info">NIDN</label>
                        <p>{{ $lecturer->nidn }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-info">Email</label>
                        <p>{{ $lecturer->email }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-info">No. Telepon</label>
                        <p>{{ $lecturer->no_telepon }}</p>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('lecturers.index') }}"
                            class="btn btn-danger rounded px-4">
                            Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app>