
<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @session('success')
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endsession

    <h2 class="fw-bold text-white text-center mb-2">
        Daftar Course
    </h2>

    <p class="text-white text-center mb-4">
        Kelola, pantau, dan lihat informasi mata kuliah beserta dosen pengampunya.
    </p>

    {{-- Tombol Tambah Course --}}
    <div class="d-flex justify-content-end mb-3">
        <a class="btn btn-danger rounded-pill px-4" href="{{ route('courses.create') }}" role="button">
            + Tambah Course
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">

        {{-- Total Course --}}
        <div class="col">
            <div class="card bg-dark text-white border-info h-100">
                <div class="card-body">
                    <h6 class="text-info">Total Course</h6>
                    <h2 class="fw-bold">{{ $courses->count() }}</h2>
                    <small class="text-secondary">
                        Seluruh mata kuliah terdaftar
                    </small>
                </div>
            </div>
        </div>

        {{-- Total Lecturer --}}
        <div class="col">
            <div class="card bg-dark text-white border-danger h-100">
                <div class="card-body">
                    <h6 class="text-danger">Total Lecturer</h6>
                    <h2 class="fw-bold">{{ $totalLecturer }}</h2>
                    <small class="text-secondary">
                        Dosen pengampu mata kuliah
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Course --}}
    <div class="table-responsive">
        <table id="coursesTable" class="table table-bordered table-dark table-hover">

            <thead class="text-center">
                <tr class="table-dark">
                    <th scope="col">No.</th>
                    <th scope="col">Kode MK</th>
                    <th scope="col">Nama Mata Kuliah</th>
                    <th scope="col">Dosen Pengampu</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

            <tbody class="table-dark">

                @foreach ($courses as $course)
                    <tr class="bg-dark text-white">

                        <th scope="row">
                            {{ $loop->iteration }}
                        </th>

                        <td>{{ $course->kode_mk }}</td>

                        <td>{{ $course->nama_mk }}</td>

                        <td>{{ $course->lecturer->nama_dosen }}</td>

                       <td class="text-center">

                            <a href="{{ route('courses.show', $course->id) }}"
                                class="btn btn-success btn-sm rounded-pill px-3">
                                Show
                            </a>

                            <a href="{{ route('courses.edit', $course->id) }}"
                                class="btn btn-info btn-sm rounded-pill px-3">
                                Edit
                            </a>

                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data Course ini?')">
                                    Hapus
                                </button>
                            </form>

                        </td>

                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>


</x-app>
