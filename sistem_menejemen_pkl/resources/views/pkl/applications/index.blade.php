<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan PKL Saya</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .header { background:#111827; color:white; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; }
        .container { max-width:1000px; margin:28px auto; background:white; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; font-size:14px; }
        th { color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; font-size:12px;}
        .badge { padding:4px 10px; border-radius:999px; background:#e0f2fe; color:#0369a1; font-size:12px; font-weight:700; }
        .btn { padding:8px 12px; border-radius:8px; border:1px solid transparent; text-decoration:none; font-weight:600; }
        .btn-primary { background:#4f46e5; color:white; }
        .btn-secondary { background:white; color:#111827; border-color:#e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <strong>Pengajuan PKL Saya</strong>
        <div>
            <a class="btn btn-secondary" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="btn btn-primary" href="{{ route('pkl.applications.create') }}">Ajukan PKL</a>
        </div>
    </div>

    <div class="container">
        <div style="overflow:auto;">
            <table>
                <thead>
                    <tr>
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
                            <td>{{ $app->company->name }}</td>
                            <td>{{ $app->mentor->name }}</td>
                            <td>{{ $app->academicYear->name }}</td>
                            <td>{{ $app->period_start->format('d/m') }} - {{ $app->period_end->format('d/m') }}</td>
                            <td><span class="badge">{{ $app->status }}</span></td>
                            <td><a class="btn btn-secondary" href="{{ route('pkl.applications.show', $app) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:12px;">{{ $applications->links() }}</div>
    </div>
</body>
</html>

