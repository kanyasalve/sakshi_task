<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Poppins', sans-serif; background: #f8fafc; margin: 0; min-height: 100vh; }
    .sidebar { width: 260px; background: linear-gradient(180deg,#1e3c72,#2a5298); color: #e3f2ff; position: fixed; top: 0; left: 0; bottom: 0; padding: 20px 0; display: flex; flex-direction: column; }
    .sidebar h3 { color: #fff; text-align: center; font-size: 1.5rem; margin-bottom: 30px; }
    .nav-link { color: #e3f2ff !important; padding: 12px 25px; display: flex; align-items: center; gap: 10px; border-radius: 8px; transition: 0.3s; }
    .nav-link:hover { background: rgba(77,160,255,0.15); transform: translateX(5px); color: #fff !important; }
    .nav-link.active {  color: #fff !important; }
    .nav-link i { font-size: 1.2rem; width: 22px; text-align: center; }
    .user-info { text-align: center; margin-top: auto; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.2); }
    .user-avatar { width: 50px; height: 50px; border-radius: 50%; background: rgba(255,255,255,0.1); display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:1.5rem; color:#fff; }
    .user-name { font-weight: 600; color: #fff; }
    .user-role { font-size: 0.8rem; color: #a8d0ff; background: rgba(255,255,255,0.1); padding: 3px 10px; border-radius: 20px; display:inline-block; margin-top:3px; }
    .content { margin-left: 260px; padding: 30px; }
    .logout-link .nav-link { color: #ff6b6b !important; background: rgba(255,107,107,0.1); margin-top: 20px; }
    .logout-link .nav-link:hover { background: rgba(255,107,107,0.2); color: #ff4d4d !important; }
</style>
</head>
<body>

<div class="sidebar">
    <h3><i class="bi bi-speedometer2"></i> Dashboard</h3>

    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-house-door"></i> Home
    </a>

    @if(session('role') == 'admin')
    <a href="{{ route('sellers.index') }}" class="nav-link {{ request()->routeIs('sellers.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Sellers
    </a>
    @endif

    <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i> Products
    </a>

    <div class="user-info">
        <div class="user-avatar"><i class="bi bi-person-circle"></i></div>
        <div class="user-name">{{ session('name', 'User') }}</div>
        <div class="user-role">{{ session('role', 'User') }}</div>
    </div>

    <!-- Logout -->
    <div class="logout-link">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
        <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
