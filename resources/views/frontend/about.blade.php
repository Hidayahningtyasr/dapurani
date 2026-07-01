@extends('layouts.frontend')

@section('title', 'About Us - Dapurani')

@section('content')
    <!-- Hero Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Tentang Dapurani</h1>
                    <p class="lead mb-4">Kami adalah spesialis seafood catering yang menyajikan hidangan laut segar dan lezat untuk berbagai acara spesial Anda. Dengan pengalaman bertahun-tahun, kami menghadirkan cita rasa seafood terbaik untuk setiap momen istimewa.</p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="bg-white rounded-3 shadow-sm p-4 text-center h-100">
                                <div class="display-4 mb-2 text-primary"><i class="fas fa-fish"></i></div>
                                <h4 class="mb-2">Menu Seafood</h4>
                                <p class="text-muted mb-0">Berbagai pilihan menu seafood segar</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-3 shadow-sm p-4 text-center h-100">
                                <div class="display-4 mb-2 text-primary"><i class="fas fa-users"></i></div>
                                <h4 class="mb-2">Event</h4>
                                <p class="text-muted mb-0">Melayani berbagai acara</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-3 shadow-sm p-4 text-center h-100">
                                <div class="display-4 mb-2 text-primary"><i class="fas fa-award"></i></div>
                                <h4 class="mb-2">Kualitas</h4>
                                <p class="text-muted mb-0">Jaminan mutu terbaik</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-white rounded-3 shadow-sm p-4 text-center h-100">
                                <div class="display-4 mb-2 text-primary"><i class="fas fa-clock"></i></div>
                                <h4 class="mb-2">Pengalaman</h4>
                                <p class="text-muted mb-0"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="mb-4">Cerita Kami</h2>
                    <p class="mb-4">Dapurani berawal dari passion kami terhadap kuliner seafood dan keinginan untuk menghadirkan pengalaman bersantap hidangan laut yang istimewa. Didirikan oleh tim yang berpengalaman dalam industri kuliner, kami berkomitmen untuk menyajikan seafood berkualitas premium untuk berbagai acara.</p>
                    <p>Sejak awal berdiri, kami telah melayani berbagai acara dari pesta pernikahan, gathering perusahaan, hingga perayaan keluarga. Setiap hidangan kami olah dengan hati dan keahlian untuk memastikan kesegaran dan kelezatan yang maksimal. Kepuasan pelanggan adalah prioritas utama kami.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Nilai-Nilai Kami</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-transparent">
                        <div class="card-body text-center">
                            <i class="fas fa-fish fa-3x text-primary mb-3"></i>
                            <h4>Kesegaran</h4>
                            <p>Kami hanya menggunakan seafood segar berkualitas premium yang dipilih langsung dari supplier terpercaya.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-transparent">
                        <div class="card-body text-center">
                            <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                            <h4>Cita Rasa</h4>
                            <p>Setiap hidangan diolah dengan resep spesial dan bumbu pilihan untuk menghadirkan cita rasa terbaik.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 bg-transparent">
                        <div class="card-body text-center">
                            <i class="fas fa-star fa-3x text-primary mb-3"></i>
                            <h4>Pelayanan</h4>
                            <p>Kami berkomitmen memberikan pelayanan profesional dan memuaskan untuk setiap acara Anda.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
