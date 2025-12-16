<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perusahaan</title>
    <style>
        body { font-family:'Segoe UI', Tahoma, sans-serif; background:#f7fafc; margin:0; }
        .container { max-width:640px; margin:32px auto; background:white; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.08); }
        .form-group { margin-bottom:14px; }
        label { display:block; font-weight:600; margin-bottom:6px; color:#374151; }
        input, textarea { width:100%; padding:10px; border:1px solid #e5e7eb; border-radius:8px; }
        .actions { display:flex; gap:10px; margin-top:12px; }
        .btn { padding:10px 14px; border-radius:8px; border:1px solid transparent; font-weight:600; cursor:pointer; }
        .btn-primary { background:#4f46e5; color:white; }
        .btn-secondary { background:white; border-color:#e5e7eb; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Perusahaan</h2>
        @if($errors->any())
            <div style="color:#b91c1c; margin-bottom:12px;">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.companies.update', $company) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="{{ old('name', $company->name) }}" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address" rows="2">{{ old('address', $company->address) }}</textarea>
            </div>
            <div class="form-group">
                <label>Kontak Person</label>
                <input type="text" name="contact_person" value="{{ old('contact_person', $company->contact_person) }}">
            </div>
            <div class="form-group">
                <label>Nomor Telp</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $company->contact_phone) }}">
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a class="btn btn-secondary" href="{{ route('admin.companies.index') }}">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>

