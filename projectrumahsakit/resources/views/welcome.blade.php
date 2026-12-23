<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            display: flex;
            background-color: #eef1f7;
            font-family: 'Poppins', sans-serif;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(135deg, #343a40, #17a2b8);
            color: white;
            padding: 20px;
            transition: all 0.3s;
        }
        .sidebar h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px;
            margin: 5px 0;
            border-radius: 5px;
            transition: background 0.3s, transform 0.2s;
            font-weight: bold;
        }
        .sidebar a:hover {
            background-color: #138496;
            transform: translateX(5px);
        }
        .content {
            flex-grow: 1;
            padding: 20px;
        }
        .card {
            margin: 10px 0;
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }
        .footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3><i class="bi bi-hospital"></i> Dashboard</h3>

        <!-- Menu hanya bisa diakses jika sudah login -->
        <a href="{{ auth()->check() ? url('/') : '#' }}"
           onclick="{{ auth()->check() ? '' : 'return false;'}}">
           <i class="bi bi-house-door"></i> Home
        </a>

        <a href="{{ auth()->check() ? url('/dktr') : '#' }}"
           onclick="{{ auth()->check() ? '' : 'return false;'}}">
           <i class="bi bi-person-bounding-box"></i> Doctors
        </a>

        <a href="{{ auth()->check() ? url('/patients') : '#' }}"
           onclick="{{ auth()->check() ? '' : 'return false;'}}">
           <i class="bi bi-people"></i> Patients
        </a>

        <a href="{{ auth()->check() ? url('/ruangan') : '#' }}"
           onclick="{{ auth()->check() ? '' : 'return false;'}}">
           <i class="bi bi-bar-chart"></i> ruangan
        </a>

        @guest
            <a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a>
        @endguest

        @auth
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               <i class="bi bi-box-arrow-right"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        @endauth
    </div>

    @if(Auth::check())
    <div class="sidebar">
        <h3>{{ Auth::user()->name }}</h3>
        <p>{{ Auth::user()->email }}</p>

        @if(Auth::user()->photo)
            <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Photo" width="100">
        @else
            <img src="{{ asset('default-avatar.png') }}" alt="Default Avatar" width="100">
        @endif
    </div>
@endif


    <div class="content">
        <div class="container mt-4">
            <div class="container p-4 bg-white rounded shadow-sm">
                <h2 class="mb-3 text-primary text-center">Welcome to Our Hospital</h2>
                <p class="text-muted text-center">
                    Our hospital is dedicated to providing high-quality medical care with cutting-edge technology
                    and an expert team of professionals. We prioritize patient safety, efficient treatments, and
                    compassionate healthcare services to ensure the best outcomes for our patients.
                </p>
            </div>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card text-center border-primary">
                        <div class="card-body text-primary">
                            <h5 class="card-title"><i class="bi bi-person-bounding-box"></i> Doctors</h5>
                            <p class="card-text fs-3 fw-bold">250</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center border-success">
                        <div class="card-body text-success">
                            <h5 class="card-title"><i class="bi bi-briefcase-medical"></i> Staff</h5>
                            <p class="card-text fs-3 fw-bold">1200</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center border-danger">
                        <div class="card-body text-danger">
                            <h5 class="card-title"><i class="bi bi-people"></i> Patients</h5>
                            <p class="card-text fs-3 fw-bold">2500</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
