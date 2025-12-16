<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah User - Sistem Manajemen PKL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: #f7fafc; min-height: 100vh; }
        .header { background: white; border-bottom: 1px solid #e5e7eb; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }
        .header h1 { color: #1a202c; font-size: 20px; font-weight: 700; }
        .btn { display: inline-block; padding: 10px 14px; border-radius: 8px; border: 1px solid transparent; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #4f46e5; color: white; }
        .btn-primary:hover { background: #4338ca; }
        .btn-secondary { background: white; border-color: #e5e7eb; color: #111827; }
        .btn-secondary:hover { background: #f9fafb; }
        .container { max-width: 900px; margin: 28px auto; padding: 0 24px; }
        .card { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #eef2f7; }
        .card-header { padding: 16px; border-bottom: 1px solid #eef2f7; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .card-header h2 { font-size: 16px; color: #111827; }
        .card-body { padding: 16px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-group label { display: block; font-size: 13px; color: #374151; margin-bottom: 6px; font-weight: 600; }
        .form-control { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid #e5e7eb; background: #fff; font-size: 14px; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 6px; }
        .actions { margin-top: 16px; display: flex; gap: 10px; }
        @media (max-width: 800px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>Tambah User</h1>
        <a class="btn btn-secondary" href="{{ route('admin.users.index') }}">Kembali</a>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Form User Baru</h2>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="grid">
                        <div class="form-group">
                            <label for="nis">NIS</label>
                            <input class="form-control" type="text" id="nis" name="nis" value="{{ old('nis') }}" required>
                            @error('nis')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="full_name">Nama Lengkap</label>
                            <input class="form-control" type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                            @error('full_name')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group" style="grid-column: 1 / -1;">
                            <label for="email">Email (opsional)</label>
                            <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}">
                            @error('email')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="user" @selected(old('role', 'user') === 'user')>User</option>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                            </select>
                            @error('role')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="academic_year_id">Periode (Tahun Ajaran)</label>
                            <select class="form-control" id="academic_year_id" name="academic_year_id">
                                <option value="">- Pilih Periode -</option>
                                @foreach($academicYears as $year)
                                    <option value="{{ $year->id }}" @selected((string) old('academic_year_id') === (string) $year->id)>
                                        {{ $year->name }} ({{ $year->start_date?->format('d/m/Y') }} - {{ $year->end_date?->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="is_active">Status</label>
                            <select class="form-control" id="is_active" name="is_active" required>
                                <option value="1" @selected(old('is_active', '1') === '1')>Aktif</option>
                                <option value="0" @selected(old('is_active') === '0')>Nonaktif</option>
                            </select>
                            @error('is_active')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input class="form-control" type="password" id="password" name="password" required>
                            @error('password')<div class="error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="actions">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                        <a class="btn btn-secondary" href="{{ route('admin.users.index') }}">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
