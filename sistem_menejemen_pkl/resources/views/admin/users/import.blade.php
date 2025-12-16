<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import User</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .container { max-width:720px; margin:32px auto; background:white; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        .form-group { margin-bottom:14px; }
        label { display:block; font-weight:600; margin-bottom:6px; color:#374151; }
        input[type="file"] { width:100%; }
        .btn { padding:10px 14px; border-radius:8px; border:1px solid transparent; font-weight:600; cursor:pointer; }
        .btn-primary { background:#4f46e5; color:white; }
        .btn-secondary { background:white; border-color:#e5e7eb; }
        .note { background:#eef2ff; padding:10px; border-radius:8px; margin-bottom:12px; color:#3730a3; }
        .error { color:#b91c1c; margin-bottom:10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Import User (Langkah 1: Validasi)</h2>
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <div class="note">
            Format wajib: kolom NIS, Nama Lengkap, Email. File CSV atau XLSX. Password awal akan diset sama dengan NIS dan akun otomatis aktif.
        </div>
        <form method="POST" action="{{ route('admin.users.import.preview') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>File</label>
                <input type="file" name="file" required accept=".csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
            </div>
            <div class="form-group" style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Validasi</button>
                <a class="btn btn-secondary" href="{{ route('admin.users.index') }}">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>

