
<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card bg-dark text-white border-secondary">
                <div class="card-body p-4">

                    <h4 class="fw-bold mb-4">Ubah Data Course</h4>

                    <form method="POST" action="{{ route('courses.update', $course->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Dosen Pengampu --}}
                        <div class="mb-3">
                            <label for="lecturer_id" class="form-label">Dosen Pengampu</label>
                            <select
                                class="form-select text-white bg-dark @error('lecturer_id') is-invalid @enderror"
                                id="lecturer_id"
                                name="lecturer_id">

                                <option value="">Pilih Dosen Pengampu</option>

                                @foreach ($lecturers as $lecturer)
                                    <option value="{{ $lecturer->id }}"
                                        {{ old('lecturer_id', $course->lecturer_id) == $lecturer->id ? 'selected' : '' }}>
                                        {{ $lecturer->nama_dosen }}
                                    </option>
                                @endforeach

                            </select>

                            @error('lecturer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kode Mata Kuliah --}}
                        <div class="mb-3">
                            <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                            <input type="text"
                                class="form-control text-white bg-dark @error('kode_mk') is-invalid @enderror"
                                id="kode_mk"
                                name="kode_mk"
                                value="{{ old('kode_mk', $course->kode_mk) }}"
                                placeholder="Masukkan kode mata kuliah">

                            @error('kode_mk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nama Mata Kuliah --}}
                        <div class="mb-3">
                            <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                            <select
                                class="form-select text-white bg-dark @error('nama_mk') is-invalid @enderror"
                                id="nama_mk"
                                name="nama_mk">

                                <option value="">Pilih Mata Kuliah</option>

                                @foreach ([
                                    'Pemrograman Web 2',
                                    'Jaringan Komputer',
                                    'Sistem Kontrol Mikroprocessor',
                                    'Interaksi Manusia dan Komputer',
                                    'Aljabar Linear',
                                    'Komputer Grafis',
                                    'Bahasa Inggris 3',
                                    'Analisis dan Perancangan Sistem',
                                    'Kecerdasan Buatan',
                                    'Statistika'
                                ] as $mataKuliah)
                                    <option value="{{ $mataKuliah }}"
                                        {{ old('nama_mk', $course->nama_mk) == $mataKuliah ? 'selected' : '' }}>
                                        {{ $mataKuliah }}
                                    </option>
                                @endforeach

                            </select>

                            @error('nama_mk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- SKS --}}
                        <div class="mb-3">
                            <label for="sks" class="form-label">SKS</label>
                            <input type="number"
                                class="form-control text-white bg-dark @error('sks') is-invalid @enderror"
                                id="sks"
                                name="sks"
                                value="{{ old('sks', $course->sks) }}"
                                placeholder="Masukkan jumlah SKS"
                                min="1"
                                max="6">

                            @error('sks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Semester --}}
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="number"
                                class="form-control text-white bg-dark @error('semester') is-invalid @enderror"
                                id="semester"
                                name="semester"
                                value="{{ old('semester', $course->semester) }}"
                                placeholder="Masukkan semester"
                                min="1"
                                max="8">

                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kelas --}}
                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas</label>
                            <input type="text"
                                class="form-control text-white bg-dark @error('kelas') is-invalid @enderror"
                                id="kelas"
                                name="kelas"
                                value="{{ old('kelas', $course->kelas) }}"
                                placeholder="Masukkan kelas">

                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-4">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea
                                class="form-control text-white bg-dark @error('deskripsi') is-invalid @enderror"
                                id="deskripsi"
                                name="deskripsi"
                                rows="3"
                                placeholder="Masukkan deskripsi mata kuliah">{{ old('deskripsi', $course->deskripsi) }}</textarea>

                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a class="btn btn-danger rounded px-4"
                                href="{{ route('courses.index') }}">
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
