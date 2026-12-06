
<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @session('success')
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endsession

    <h2 class="fw-bold text-white text-center mb-2">
        Daftar Lecturer
    </h2>

    <p class="text-white text-center mb-4">
        Kelola, pantau, dan lihat informasi dosen beserta mata kuliah yang diampu.
    </p>

    {{-- Tombol Tambah Lecturer --}}
    <div class="d-flex justify-content-end mb-3">
        <a class="btn btn-danger rounded-pill px-4"
            href="{{ route('lecturers.create') }}" role="button">
            + Tambah Lecturer
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row row-cols-1 row-cols-md-2 g-3 mb-4">

        {{-- Total Lecturer --}}
        <div class="col">
            <div class="card bg-dark text-white border-info h-100">
                <div class="card-body">
                    <h6 class="text-info">Total Lecturer</h6>
                    <h2 class="fw-bold">{{ $totalLecturer }}</h2>
                    <small class="text-secondary">
                        Seluruh dosen terdaftar
                    </small>
                </div>
            </div>
        </div>

        {{-- Total Course --}}
        <div class="col">
            <div class="card bg-dark text-white border-danger h-100">
                <div class="card-body">
                    <h6 class="text-danger">Total Mata Kuliah</h6>
                    <h2 class="fw-bold">{{ $totalCourse }}</h2>
                    <small class="text-secondary">
                        Mata kuliah yang terdaftar
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Lecturer --}}
    <div class="table-responsive">
        <table id="lecturersTable" class="table table-bordered table-dark table-hover">

            <thead class="text-center">
                <tr class="table-dark">
                    <th scope="col">No.</th>
                    <th scope="col">Nama Dosen</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>

           <tbody class="table-dark">

                @foreach ($lecturers as $lecturer)
                    <tr class="bg-dark text-white">

                        <th scope="row">
                            {{ $loop->iteration }}
                        </th>

                        <td>{{ $lecturer->nama_dosen }}</td>

                        {{-- Tombol Aksi --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                {{-- Tombol Show --}}
                                <a class="fw-bold btn btn-success rounded-pill px-2 btn-sm"
                                    href="{{ route('lecturers.show', $lecturer) }}"
                                    role="button">
                                    Show
                                </a>
                                
                                {{-- Tombol Edit --}}
                                <a class="fw-bold btn btn-info rounded-pill px-2 btn-sm"
                                    href="{{ route('lecturers.edit', $lecturer) }}"
                                    role="button">
                                    Edit
                                </a>


                                {{-- Tombol Delete --}}
                                <form action="{{ route('lecturers.destroy', $lecturer) }}" method="POST" class="d-inline">
                                    @method('DELETE')
                                    @csrf

                                    <button type="submit" class="btn btn-danger rounded-pill px-2 btn-sm" onclick="return confirm('Anda Yakin ?')">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

</x-app>