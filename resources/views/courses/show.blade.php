
<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card bg-dark text-white border-secondary">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">Detail Course</h4>

                    <div class="mb-3">
                        <label class="text-secondary">Kode Mata Kuliah</label>
                        <p class="fw-semibold">{{ $course->kode_mk }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary">Nama Mata Kuliah</label>
                        <p class="fw-semibold">{{ $course->nama_mk }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary">Dosen Pengampu</label>
                        <p class="fw-semibold">{{ $course->lecturer->nama_dosen }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary">SKS</label>
                        <p class="fw-semibold">{{ $course->sks }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary">Semester</label>
                        <p class="fw-semibold">{{ $course->semester }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary">Kelas</label>
                        <p class="fw-semibold">{{ $course->kelas }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="text-secondary">Deskripsi</label>
                        <p class="fw-semibold">{{ $course->deskripsi }}</p>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                    <a href="{{ route('courses.index') }}"
                        class="btn btn-danger rounded-pill px-4">
                        Kembali
                    </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</x-app>
