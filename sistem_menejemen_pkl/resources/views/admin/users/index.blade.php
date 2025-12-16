<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen User - Sistem Manajemen PKL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: #f7fafc; min-height: 100vh; }
        .header { background: white; border-bottom: 1px solid #e5e7eb; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        .header h1 { color: #1a202c; font-size: 20px; font-weight: 700; }
        .header .meta { display: flex; align-items: center; gap: 12px; }
        .header .meta span { color: #4a5568; font-size: 14px; }
        .btn { display: inline-block; padding: 10px 14px; border-radius: 8px; border: 1px solid transparent; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #4f46e5; color: white; }
        .btn-primary:hover { background: #4338ca; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-secondary { background: white; border-color: #e5e7eb; color: #111827; }
        .btn-secondary:hover { background: #f9fafb; }
        .container { max-width: 1200px; margin: 28px auto; padding: 0 24px; }
        .card { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #eef2f7; }
        .card-header { padding: 16px; border-bottom: 1px solid #eef2f7; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .card-header h2 { font-size: 16px; color: #111827; }
        .card-body { padding: 16px; }
        .filters { display: grid; grid-template-columns: 1fr 180px 180px auto; gap: 12px; align-items: end; }
        .form-group label { display: block; font-size: 13px; color: #374151; margin-bottom: 6px; font-weight: 600; }
        .form-control { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid #e5e7eb; background: #fff; font-size: 14px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { text-align: left; padding: 12px; border-bottom: 1px solid #eef2f7; font-size: 14px; vertical-align: top; }
        .table th { color: #374151; font-size: 13px; letter-spacing: 0.02em; text-transform: uppercase; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .badge-admin { background: #fef3c7; color: #92400e; }
        .badge-user { background: #dbeafe; color: #1e40af; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .actions form { display: inline; }
        .pagination { margin-top: 16px; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 10px; }
        @media (max-width: 900px) { .filters { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>Manajemen User</h1>
        <div class="meta">
            <span>{{ Auth::user()->full_name }} ({{ Auth::user()->nis }})</span>
            <a class="btn btn-primary" href="{{ route('admin.users.create') }}">Tambah User</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Daftar User</h2>
                <a class="btn btn-secondary" href="{{ route('dashboard') }}">Dashboard</a>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif

                <form method="GET" action="{{ route('admin.users.index') }}" style="margin-bottom: 16px;">
                    <div class="filters">
                        <div class="form-group">
                            <label for="q">Pencarian</label>
                            <input class="form-control" type="text" id="q" name="q" value="{{ $q }}" placeholder="Cari NIS / Nama / Email">
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select class="form-control" id="role" name="role">
                                <option value="">Semua</option>
                                <option value="admin" @selected($role === 'admin')>Admin</option>
                                <option value="user" @selected($role === 'user')>User</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="">Semua</option>
                                <option value="active" @selected($status === 'active')>Aktif</option>
                                <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                            </select>
                        </div>
                        <div>
                            <button class="btn btn-primary" type="submit">Terapkan</button>
                        </div>
                    </div>
                </form>

                <div style="overflow:auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->nis }}</td>
                                    <td>{{ $user->full_name }}</td>
                                    <td>{{ $user->email ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">{{ $user->role }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $user->is_active ? 'aktif' : 'nonaktif' }}</span>
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a class="btn btn-secondary" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                            <a class="btn btn-secondary" href="{{ route('admin.users.password.edit', $user) }}">Reset Password</a>

                                            <form method="POST" action="{{ route('admin.users.status.update', $user) }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                                                <button type="submit" class="btn btn-secondary">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
