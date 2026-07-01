@extends('layouts.frontend')

@section('title', 'Contact Us - Dapurani')


@section('content')
    <!-- Contact Header -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-4 fw-bold mb-4">Hubungi Kami</h1>
                    <p class="lead">Kami siap membantu Anda. Silakan hubungi kami melalui form di bawah ini atau melalui kontak yang tersedia.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                <!-- Contact Information -->
               <div class="col-lg-4">
                    <div class="mb-5">
                        <h4 class="mb-4">Informasi Kontak</h4>
                        <ul class="list-unstyled">
                            <li class="mb-4">
                                <div class="d-flex">
                                    <i class="fas fa-map-marker-alt text-primary fa-2x me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Alamat</h5>
                                         <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Marunda+Baru+19,+Jakarta"target="_blank" class="text-dark text-decoration-none">
                                            Jl. Marunda Baru 19, Jakarta
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-4">
                                <div class="d-flex">
                                    <i class="fas fa-phone text-primary fa-2x me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Telepon</h5>
                                        <a href="https://wa.me/6281234567895" target="_blank" class="text-dark text-decoration-none">
                                            (+62) 81234567895
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="mb-4">
                                <div class="d-flex">
                                    <i class="fas fa-envelope text-primary fa-2x me-3"></i>
                                    <div>
                                        <h5 class="mb-1">Email</h5>
                                        <a href="mailto:info@dapurani.com" class="text-dark text-decoration-none">
                                            info@dapurani.com
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="mb-5">
                        <h4 class="mb-4">Jam Operasional</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <strong>Senin - Sabtu :</strong> 08:00 - 15:00
                            </li>
                            <li>
                                <strong>Minggu:</strong> Tutup
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="mb-4">Ikuti Kami</h4>
                        <div class="social-links">
                            <a href="https://www.instagram.com/dapur.mama.ani?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="btn btn-outline-danger me-2">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://wa.me/6281234567895" class="btn btn-outline-success">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="mb-4">Kirim Pesan</h4>

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('contact.send') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name" class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                   id="name" name="name" value="{{ old('name') }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                   id="email" name="email" value="{{ old('email') }}" required>
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="subject" class="form-label">Subjek</label>
                                            <input type="text" class="form-control @error('subject') is-invalid @enderror"
                                                   id="subject" name="subject" value="{{ old('subject') }}" required>
                                            @error('subject')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="message" class="form-label">Pesan</label>
                                            <textarea class="form-control @error('message') is-invalid @enderror"
                                                      id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                                            @error('message')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane me-2"></i>
                                            Kirim Pesan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="ratio ratio-21x9">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.6664672947894!2d106.82496851476882!3d-6.175392395527964!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sMonumen%20Nasional!5e0!3m2!1sen!2sid!4v1635825247844!5m2!1sen!2sid"
                                style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

