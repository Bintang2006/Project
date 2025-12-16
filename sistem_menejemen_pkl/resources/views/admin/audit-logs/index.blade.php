<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Log</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .header { background:#111827; color:white; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; }
        .btn { padding:8px 12px; border-radius:8px; border:1px solid transparent; text-decoration:none; font-weight:600; }
        .btn-secondary { background:white; color:#111827; border-color:#e5e7eb; }
        .container { max-width:1100px; margin:28px auto; background:white; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; font-size:14px;}
        th { color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; font-size:12px;}
        .filters { display:grid; grid-template-columns:1fr 1fr auto; gap:8px; margin-bottom:12px; }
        input { padding:10px; border:1px solid #e5e7eb; border-radius:8px; }
    </style>
</head>
<body>
    <div class="header">
        <strong>Audit Log</strong>
        <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Dashboard</a>
    </div>

    <div class="container">
        <form method="GET" class="filters">
            <input type="text" name="action" placeholder="Filter aksi" value="{{ $action }}">
            <input type="text" name="actor" placeholder="Filter NIS actor" value="{{ $actor }}">
            <button type="submit" class="btn btn-secondary">Terapkan</button>
        </form>

        <div style="overflow:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Actor</th>
                        <th>Aksi</th>
                        <th>Subjek</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at }}</td>
                            <td>{{ $log->actor_nis ?? '-' }}</td>
                            <td>{{ $log->action }}</td>
                            <td>{{ $log->subject_type }} #{{ $log->subject_id ?? '-' }}</td>
                            <td>{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:12px;">{{ $logs->links() }}</div>
    </div>
</body>
</html>

