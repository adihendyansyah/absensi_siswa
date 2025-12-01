<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Absensi Siswa</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f6f7fb;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .content-wrapper {
            padding-top: 20px;
        }
    </style>
</head>
<body>

    <!-- ====================================== -->
    <!--               NAVBAR                   -->
    <!-- ====================================== -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">

            <a class="navbar-brand" href="#">
                Absensi Siswa
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>


            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- MENU KIRI -->
                <ul class="navbar-nav me-auto">

                    @auth
                        {{-- Menu untuk GURU --}}
                        @if(auth()->user()->role === 'guru')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard.guru') }}">Dashboard Guru</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('kelas.index') }}">Data Kelas</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('siswa.index') }}">Data Siswa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('absensi.index') }}">Absensi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('rekap.index') }}">Rekap</a>
                            </li>
                        @endif

                        {{-- Menu untuk SISWA --}}
                        @if(auth()->user()->role === 'siswa')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard.siswa') }}">Dashboard Siswa</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('rekap.siswa') }}">Rekap Saya</a>
                            </li>
                        @endif
                    @endauth

                </ul>


                <!-- MENU KANAN -->
                <ul class="navbar-nav ms-auto">

                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item">
                            <span class="nav-link text-white">
                                {{ auth()->user()->name }} ({{ auth()->user()->role }})
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-light text-dark px-3 ms-2" href="{{ route('logout') }}">
                                Logout
                            </a>
                        </li>
                    @endauth

                </ul>

            </div>

        </div>
    </nav>

    <!-- ====================================== -->
    <!--               MAIN CONTENT             -->
    <!-- ====================================== -->
    <div class="container content-wrapper">
        @yield('content')
    </div>


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
