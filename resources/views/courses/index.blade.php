@extends('layouts.main')

@section('content')
    <div class="container py-4">
        {{-- Hero / Header Section --}}
        <div class="row align-items-center mb-5">
            <div class="col-md-7">
                {{-- Tambahkan class 'text-gradient' --}}
                <h1 class="fw-bold display-5 mb-3">
                    <span class="text-gradient">Explore</span> Mata Kuliah
                </h1>
                <p class="text-muted lead fs-6 w-75">
                    Temukan kurikulum terbaik untuk masa depanmu. Pilih mata kuliah yang sesuai dengan minat dan jalur karirmu.
                </p>
            </div>
            <div class="col-md-5">
                <div class="search-container">
                    <i class="bi bi-search search-icon text-primary"></i>
                    <input type="text" id="search" class="form-control form-control-lg search-input border-0 shadow-sm" placeholder="Cari kode, nama, atau dosen..." style="background: #fff;">
                </div>
            </div>
        </div>

        {{-- Grid Card Mata Kuliah --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="course-list">
            @foreach($courses as $index => $course)
            
            {{-- Logika Warna-warni: Ganti warna border setiap 3 kartu --}}
            @php
                $colors = ['border-gradient-blue', 'border-gradient-purple', 'border-gradient-cyan'];
                $randomColor = $colors[$index % 3]; // Loop warna: 0, 1, 2, 0, 1, 2...
            @endphp

            <div class="col">
                {{-- Tambahkan class $randomColor --}}
                <div class="card h-100 course-card {{ $randomColor }} rounded-4 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-start">
                        <div>
                            {{-- Ganti badge jadi Soft Primary --}}
                            <span class="badge badge-soft-primary rounded-pill px-3 py-2 fw-bold font-monospace">
                                {{ $course->course_code }}
                            </span>
                        </div>
                        <span class="text-secondary small fw-bold">
                            {{-- Icon jam warna kuning/warning --}}
                            <i class="bi bi-clock-fill text-warning me-1"></i>{{ $course->sks }} SKS
                        </span>
                    </div>
                    <div class="card-body px-4">
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $course->name }}</h5>
                        <p class="text-secondary small mb-3 fw-medium">
                            {{-- Icon orang warna teal/info --}}
                            <i class="bi bi-person-circle text-info me-2"></i>{{ $course->lecturer }}
                        </p>
                        <p class="card-text text-muted small" style="line-height: 1.6;">
                            {{ Str::limit($course->description, 85) }}
                        </p>
                    </div>
                    <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                        <hr class="text-muted opacity-10 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            {{-- Logic Badge Kategori: Soft Dark (Wajib) vs Soft Warning (Peminatan) --}}
                            <span class="badge rounded-1 {{ $course->category == 'Wajib' ? 'badge-soft-dark' : 'badge-soft-warning' }}">
                                {{ $course->category }}
                            </span>
                            
                            {{-- Tombol Detail Gradient --}}
                            <a href="#" class="btn btn-sm btn-gradient-blue rounded-pill px-4 fw-medium">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination Modern --}}
        <div class="mt-5 d-flex justify-content-center">
            <div class="w-100" style="max-width: 600px;"> 
                {{ $courses->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    {{-- Script JS (Updated HTML String) --}}
    <script>
        const searchInput = document.getElementById('search');
        const courseList = document.getElementById('course-list');
        const originalContent = courseList.innerHTML; 

        searchInput.addEventListener('keyup', function() {
            const query = searchInput.value;

            if (query.length === 0) {
                courseList.innerHTML = originalContent;
                return;
            }

            fetch(`/api/courses/search?q=${query}`)
                .then(response => response.json())
                .then(data => {
                    courseList.innerHTML = '';

                    if (data.length === 0) {
                        courseList.innerHTML = `
                            <div class="col-12 text-center py-5">
                                <i class="bi bi-emoji-frown display-1 text-muted opacity-25"></i>
                                <h5 class="mt-3 text-muted">Tidak ada mata kuliah yang ditemukan.</h5>
                            </div>
                        `;
                        return;
                    }

                    // Loop data API dengan style baru
                    data.forEach((course, index) => {
                        // Logic warna JS (sama seperti PHP di atas)
                        const colors = ['border-gradient-blue', 'border-gradient-purple', 'border-gradient-cyan'];
                        const randomColor = colors[index % 3];

                        const categoryClass = course.category === 'Wajib' ? 'badge-soft-dark' : 'badge-soft-warning';
                        
                        const cardHTML = `
                        <div class="col">
                            <div class="card h-100 course-card ${randomColor} rounded-4 shadow-sm">
                                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="badge badge-soft-primary rounded-pill px-3 py-2 fw-bold font-monospace">
                                            ${course.course_code}
                                        </span>
                                    </div>
                                    <span class="text-secondary small fw-bold">
                                        <i class="bi bi-clock-fill text-warning me-1"></i>${course.sks} SKS
                                    </span>
                                </div>
                                <div class="card-body px-4">
                                    <h5 class="card-title fw-bold text-dark mb-2">${course.name}</h5>
                                    <p class="text-secondary small mb-3 fw-medium">
                                        <i class="bi bi-person-circle text-info me-2"></i> ${course.lecturer}
                                    </p>
                                    <p class="card-text text-muted small" style="line-height: 1.6;">
                                        ${course.description.substring(0, 85)}...
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-0 px-4 pb-4 pt-0">
                                    <hr class="text-muted opacity-10 mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge rounded-1 ${categoryClass}">
                                            ${course.category}
                                        </span>
                                        <a href="#" class="btn btn-sm btn-gradient-blue rounded-pill px-4 fw-medium">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        `;
                        courseList.innerHTML += cardHTML;
                    });
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
@endsection