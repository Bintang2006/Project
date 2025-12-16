<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Import User</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .container { max-width:900px; margin:28px auto; background:white; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; }
        th { color:#6b7280; text-transform:uppercase; letter-spacing:0.05em; font-size:12px; }
        .actions { display:flex; gap:10px; margin-top:12px; }
        .btn { padding:10px 14px; border-radius:8px; border:1px solid transparent; font-weight:600; cursor:pointer; }
        .btn-primary { background:#4f46e5; color:white; }
        .btn-secondary { background:white; border-color:#e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Preview Import (Langkah 2: Eksekusi)</h2>
        <p>{{ count($rows) }} baris siap diimport. Pastikan data sudah benar.</p>
        <div style="overflow:auto;">
            <table>
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td>{{ $row['nis'] }}</td>
                            <td>{{ $row['full_name'] }}</td>
                            <td>{{ $row['email'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <form method="POST" action="{{ route('admin.users.import.execute') }}" class="actions">
            @csrf
            <button type="submit" class="btn btn-primary">Eksekusi Import</button>
            <a class="btn btn-secondary" href="{{ route('admin.users.import.create') }}">Batal</a>
        </form>
    </div>
</body>
</html>

