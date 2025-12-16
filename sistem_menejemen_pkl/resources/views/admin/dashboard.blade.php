<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin - Sistem Manajemen PKL</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', Tahoma, sans-serif; background: #f3f4f6; color: #111827; }
        .layout { display: grid; grid-template-columns: 260px 1fr; min-height: 100vh; }
        .sidebar { background: #0f172a; color: #e2e8f0; padding: 20px; display: flex; flex-direction: column; gap: 16px; transition: all 0.25s ease; overflow: hidden; }
        .sidebar .brand { font-weight: 700; font-size: 18px; display: flex; align-items: center; justify-content: space-between; gap: 8px; color: #fff; }
        .sidebar .user { font-size: 13px; color: #cbd5e1; line-height: 1.4; padding: 12px; border: 1px solid #1e293b; border-radius: 10px; background: #111827; }
        .nav-group { margin-top: 8px; }
        .nav-title { font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; color: #94a3b8; margin: 12px 0 8px; }
        .nav-link { display: flex; justify-content: space-between; align-items: center; padding: 10px 12px; border-radius: 10px; color: #e2e8f0; text-decoration: none; border: 1px solid transparent; }
        .nav-link:hover { background: #1e293b; border-color: #1e293b; }
        .nav-link.active { background: #1d4ed8; border-color: #1d4ed8; color: #fff; box-shadow: 0 10px 40px rgba(37,99,235,0.25); }
        .nav-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 6px; }
        .nav-action { display: block; text-decoration: none; padding: 8px 10px; background: #111827; color: #cbd5e1; border-radius: 10px; border: 1px solid #1e293b; font-size: 13px; text-align: center; }
        .nav-action:hover { background: #0b1223; }
        .sidebar-toggle { border-radius: 999px; border: 1px solid #1d4ed8; background: #1d4ed8; color: #e5e7eb; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; cursor: pointer; }
        .sidebar-toggle:hover { background: #1e40af; }
        .sidebar-toggle-floating { position: fixed; left: 12px; top: 16px; z-index: 40; border-radius: 999px; border: 1px solid #1d4ed8; background: #1d4ed8; color: white; width: 40px; height: 40px; display: none; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 10px 25px rgba(15,23,42,0.5); }
        .logout-btn { margin-top: auto; }
        .logout-btn form { display: flex; }
        .btn { padding: 10px 12px; border-radius: 10px; border: 1px solid transparent; font-weight: 600; cursor: pointer; width: 100%; font-size: 14px; }
        .btn-danger { background: #ef4444; color: #fff; border-color: #ef4444; }
        .btn-danger:hover { background: #dc2626; }
        .content { padding: 28px; transition: padding 0.25s ease; }
        .page-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        .page-title { font-size: 24px; font-weight: 800; color: #0f172a; }
        .meta { color: #475569; font-size: 14px; }
        .grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); gap:12px; }
        .card { background: white; border-radius: 14px; padding: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border:1px solid #e5e7eb;}
        .card h3 { margin:0 0 6px; font-size:14px; color:#4b5563; text-transform:uppercase; letter-spacing:0.05em;}
        .card .value { font-size:30px; color:#111827; font-weight:800; }
        .section { margin-top:24px; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:10px; border-bottom:1px solid #e5e7eb; font-size:14px; text-align:left; }
        th { color:#6b7280; text-transform:uppercase; letter-spacing:0.04em; }
        .badge { padding:4px 10px; border-radius:999px; background:#e0e7ff; color:#3730a3; font-size:12px; font-weight:700; }
        .layout.collapsed { grid-template-columns: 0 1fr; }
        .layout.collapsed .sidebar { padding: 0; border: none; }
        .layout.collapsed .sidebar > * { opacity: 0; pointer-events: none; }
        .layout.collapsed + .sidebar-toggle-floating { display: inline-flex; }

        @media (max-width: 960px) {
            .layout { grid-template-columns: 1fr; }
            .sidebar { position: relative; flex-direction: row; flex-wrap: wrap; }
            .sidebar .brand { width: 100%; }
            .nav-actions { grid-template-columns: 1fr; }
            .logout-btn { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="layout" id="adminLayout">
        <aside class="sidebar">
            <div class="brand">
                <span>Sistem Manajemen PKL</span>
                <button type="button" class="sidebar-toggle" id="sidebarToggle" title="Sembunyikan sidebar">&laquo;</button>
            </div>
            <div class="user">
                <div>Admin: {{ Auth::user()->full_name ?? '-' }}</div>
                <div>NIS: {{ Auth::user()->nis ?? '-' }}</div>
            </div>

            <div class="nav-group">
                <div class="nav-title">Navigasi</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            </div>

            <div class="nav-group">
                <div class="nav-title">User</div>
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    Kelola User
                </a>
                <div class="nav-actions">
                    <a class="nav-action" href="{{ route('admin.users.index') }}">List</a>
                    <a class="nav-action" href="{{ route('admin.users.create') }}">Tambah</a>
                    <a class="nav-action" href="{{ route('admin.users.import.create') }}">Import</a>
                </div>
            </div>

            <div class="nav-group">
                <div class="nav-title">Perusahaan</div>
                <a class="nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}" href="{{ route('admin.companies.index') }}">
                    Kelola Perusahaan
                </a>
                <div class="nav-actions">
                    <a class="nav-action" href="{{ route('admin.companies.index') }}">List</a>
                    <a class="nav-action" href="{{ route('admin.companies.create') }}">Tambah</a>
                </div>
            </div>

            <div class="nav-group">
                <div class="nav-title">Guru Pembimbing</div>
                <a class="nav-link {{ request()->routeIs('admin.mentors.*') ? 'active' : '' }}" href="{{ route('admin.mentors.index') }}">
                    Kelola Guru
                </a>
                <div class="nav-actions">
                    <a class="nav-action" href="{{ route('admin.mentors.index') }}">List</a>
                    <a class="nav-action" href="{{ route('admin.mentors.create') }}">Tambah</a>
                </div>
            </div>

            <div class="nav-group">
                <div class="nav-title">Tahun Ajaran</div>
                <a class="nav-link {{ request()->routeIs('admin.academic-years.*') ? 'active' : '' }}" href="{{ route('admin.academic-years.index') }}">
                    Kelola Tahun Ajaran
                </a>
                <div class="nav-actions">
                    <a class="nav-action" href="{{ route('admin.academic-years.index') }}">List</a>
                    <a class="nav-action" href="{{ route('admin.academic-years.create') }}">Tambah</a>
                </div>
            </div>

            <div class="nav-group">
                <div class="nav-title">PKL</div>
                <a class="nav-link {{ request()->routeIs('admin.pkl.*') ? 'active' : '' }}" href="{{ route('admin.pkl.index') }}">
                    Monitoring PKL
                </a>
            </div>

            <div class="nav-group">
                <div class="nav-title">Audit</div>
                <a class="nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}" href="{{ route('admin.audit-logs.index') }}">
                    Audit Log
                </a>
            </div>

            <div class="logout-btn">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </aside>

        <main class="content">
            <div class="page-header">
                <div>
                    <div class="page-title">Dashboard Admin</div>
                    <div class="meta">Ringkasan data dan akses cepat CRUD setiap fitur admin</div>
                </div>
            </div>

            <div class="grid">
                <div class="card">
                    <h3>Total User</h3>
                    <div class="value">{{ $userCount }}</div>
                </div>
                <div class="card">
                    <h3>User Aktif</h3>
                    <div class="value">{{ $activeUsers }}</div>
                </div>
                <div class="card">
                    <h3>Pengajuan Menunggu</h3>
                    <div class="value">{{ $pendingApplications }}</div>
                </div>
                <div class="card">
                    <h3>PKL Berjalan</h3>
                    <div class="value">{{ $ongoingApplications }}</div>
                </div>
            </div>

            <div class="section card" style="margin-top:20px;">
                <h3>Aktivitas Terbaru</h3>
                <div style="overflow:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Actor</th>
                                <th>Aksi</th>
                                <th>Subjek</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs as $log)
                                <tr>
                                    <td>{{ $log->created_at }}</td>
                                    <td>{{ $log->actor_nis ?? '-' }}</td>
                                    <td><span class="badge">{{ $log->action }}</span></td>
                                    <td>{{ $log->subject_type }} #{{ $log->subject_id ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4">Belum ada aktivitas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <button type="button" class="sidebar-toggle-floating" id="sidebarToggleFloating" title="Tampilkan sidebar">&raquo;</button>

    <script>
        (function () {
            const layout = document.getElementById('adminLayout');
            const toggle = document.getElementById('sidebarToggle');
            const toggleFloating = document.getElementById('sidebarToggleFloating');

            if (!layout || !toggle || !toggleFloating) return;

            const toggleSidebar = () => {
                const isCollapsed = layout.classList.toggle('collapsed');
                // Saat collapsed, sembunyikan tombol di dalam sidebar, tampilkan tombol mengambang
                toggle.style.display = isCollapsed ? 'none' : 'inline-flex';
                toggleFloating.style.display = isCollapsed ? 'inline-flex' : 'none';
            };

            toggle.addEventListener('click', toggleSidebar);
            toggleFloating.addEventListener('click', toggleSidebar);
        })();
    </script>
</body>
</html>
