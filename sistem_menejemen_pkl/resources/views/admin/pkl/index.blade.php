<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen PKL</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .header { background:#111827; color:white; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; }
        .container { max-width:1100px; margin:28px auto; background:white; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; font-size:14px; }
        th { color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; font-size:12px;}
        .badge { padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; background:#e0f2fe; color:#0369a1; text-transform:uppercase; }
        .filters { display:flex; gap:8px; margin-bottom:12px; }
        select { padding:10px; border-radius:8px; border:1px solid #e5e7eb; }
        .btn { padding:8px 12px; border-radius:8px; border:1px solid transparent; text-decoration:none; font-weight:600; }
        .btn-secondary { background:white; color:#111827; border-color:#e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <strong>Manajemen PKL</strong>
        <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>

    <div class="container">
        <form method="GET" class="filters">
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['submitted','reviewed','approved','rejected','ongoing','completed'] as $state)
                    <option value="{{ $state }}" @selected($status === $state)>{{ ucfirst($state) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
        </form>
        <div style="overflow:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Perusahaan</th>
                        <th>Guru</th>
                        <th>Tahun Ajaran</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        <tr>
                            <td>{{ $app->user->full_name }} ({{ $app->user->nis }})</td>
                            <td>{{ $app->company->name }}</td>
                            <td>{{ $app->mentor->name }}</td>
                            <td>{{ $app->academicYear->name }}</td>
                            <td>{{ $app->period_start->format('d/m') }} - {{ $app->period_end->format('d/m') }}</td>
                            <td><span class="badge">{{ $app->status }}</span></td>
                            <td><a class="btn btn-secondary" href="{{ route('admin.pkl.show', $app) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:12px;">{{ $applications->links() }}</div>
    </div>
</body>
</html>

