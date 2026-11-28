<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->name }} | Portofolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top navbar-blue">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#home">Portofolio Fikri Al Ghifari</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            
           
        </div>
    </nav>

    {{-- HERO --}}
    <header id="home" class="hero d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-7 text-white">
                    <p class="mb-1 opacity-75">Perkenalkan, Nama saya</p>
                    <h1 class="display-4 fw-bold">FIKRI AL GHIFARI</h1>
                    <h4 class="fw-light">Mahasiswa Non Reguler </h4>
                    <p class="lead mt-3">Universitas Muhammadiyah Sukabumi</p>
                    <a href="/admin" class="btn btn-light btn-lg me-2">LOGIN</a>
                    @if($profile->cv_url)
                    <a href="{{ $profile->cv_url }}" class="btn btn-outline-light btn-lg" target="_blank">Unduh CV</a>
                    @endif
                </div>
                <div class="col-md-5 text-center">
                    @if($profile->photo)
                    <img src="{{ asset('images/FIKII.jpeg') }}" alt="{{ $profile->name }}" class="hero-photo">
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- TENTANG --}}
    <section id="about" class="py-5">
        <div class="container">
            <h2 class="section-title">Tentang Saya</h2>
            <p class="fs-5 text-secondary">Saya Adalah Seorang Mahasiswa Teknik Informatika Non Reguler Universitas Muhammadiyah Sukabumi</p>
        </div>
    </section>

    {{-- PENDIDIKAN --}}
    <section id="education" class="py-5 bg-soft">
        <div class="container">
            <h2 class="section-title">Riwayat Pendidikan</h2>
            <div class="timeline">
                @forelse($profile->educations as $edu)
                <div class="timeline-item">
                    <span class="badge badge-blue">{{ $edu->start_year }} - {{ $edu->end_year ?? "Sekarang" }}</span>
                    <h5 class="mt-2 mb-0">{{ $edu->institution }}</h5>
                    <small class="text-primary">{{ $edu->level }}{{ $edu->major ? " . " .$edu->major : "" }}{{ $edu->gpa ? " . IPK "  .$edu->gpa : "" }}</small>
                    @if($edu->description)<p class="mb-0 mt-1 text-secondary">{{ $edu->description }}</p>@endif
                </div>
                @empty
                <p class="text-muted">Belum ada data pendidikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PENGALAMAN --}}
    <section id="experience" class="py-5">
        <div class="container">
            <h2 class="section-title">Pengalaman Organisasi</h2>
            <div class="row g-4">
                @forelse($profile->experiences as $exp)
                <div class="col-md-6">
                    <div class="card card-blue h-100">
                        <div class="card-body">
                            <span class="badge badge-blue text-capitalize">{{ $exp->type }}</span>
                            <h5 class="mt-2 mb-0">{{ $exp->position }}</h5>
                            <p class="text-primary mb-1">{{ $exp->organization }}</p>
                            <small class="text-muted">{{ $exp->start_year }} – {{ $exp->end_year ?? "Sekarang" }}</small>
                            @if($exp->description)<p class="mt-2 mb-0 text-secondary">{{ $exp->description }}</p>@endif
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted">Belum ada data pengalaman.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- SKILL --}}
    <section id="skills" class="py-5 bg-soft">
        <div class="container">
            <h2 class="section-title">Keahlian</h2>
            <div class="row g-4">
                @foreach($profile->skills->groupBy("category") as $category => $items)
                <div class="col-md-6">
                    <h5 class="text-primary">{{ $category }}</h5>
                    @foreach($items as $skill)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>{{ $skill->name }}</span><small>{{ $skill->level }}%</small>
                        </div>
                        <div class="progress" style="height:10px">
                            <div class="progress-bar bar-blue" style="width: {{ $skill->level }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PENCAPAIAN --}}
    <section id="achievements" class="py-5">
        <div class="container">
            <h2 class="section-title">Pencapaian</h2>
            <div class="row g-4">
                @forelse($profile->achievements as $a)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-blue h-100">
                        <div class="card-body">
                            <i class="bi bi-trophy-fill fs-3 text-primary"></i>
                            <h5 class="mt-2">{{ $a->title }}</h5>
                            <p class="mb-1 text-primary">{{ $a->issuer }} · {{ $a->year }}</p>
                            @if($a->description)<small class="text-secondary">{{ $a->description }}</small>@endif
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-muted">Belum ada data pencapaian.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PROYEK --}}
    <section id="projects" class="py-5 bg-soft">
        <div class="container">
            <h2 class="section-title">Proyek</h2>
            <div class="row g-4">
                @forelse($profile->projects as $p)
                <div class="col-md-6 col-lg-4">
                    <div class="card card-blue h-100">
                        <div class="card-body">
                            <h5>{{ $p->title }}</h5>
                            <p class="text-secondary">{{ $p->description }}</p>
                            @foreach($p->skills as $s)
                            <span class="badge badge-blue me-1">{{ $s->name }}</span>
                            @endforeach
                        </div>
                        @if($p->project_url)
                        <div class="card-footer bg-white border-0">
                            <a href="{{ $p->project_url }}" target="_blank" class="btn btn-sm btn-primary">Lihat Proyek</a>
                        </div>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted">Belum ada proyek.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- KONTAK --}}
    <section id="contact" class="py-5">
        <div class="container text-center">
            <h2 class="section-title">Kontak</h2>
            <p class="mb-1"><i class="bi bi-envelope-fill text-primary"></i> {{ $profile->email }}</p>
            @if($profile->phone)<p class="mb-1"><i class="bi bi-telephone-fill text-primary"></i> {{ $profile->phone }}</p>@endif
            @if($profile->address)<p><i class="bi bi-geo-alt-fill text-primary"></i> {{ $profile->address }}</p>@endif
            <div class="mt-3">
                @foreach($profile->socialLinks as $link)
                <a href="{{ $link->url }}" target="_blank" class="social-btn" title="{{ $link->platform }}">
                    <i class="bi {{ $link->icon }}"></i>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="footer-blue text-center py-3">
        <small>&copy; {{ date("Y") }} {{ $profile->name }}. All rights reserved.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>