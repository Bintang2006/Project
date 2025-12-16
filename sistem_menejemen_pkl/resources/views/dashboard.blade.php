<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Sistem Manajemen PKL</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f7fafc;
            min-height: 100vh;
        }

        .header {
            background: white;
            border-bottom: 1px solid #e5e7eb;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #1a202c;
            font-size: 24px;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-info span {
            color: #4a5568;
            font-size: 14px;
        }

        .btn-logout {
            padding: 8px 16px;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background: #dc2626;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .welcome-card {
            background: white;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .welcome-card h2 {
            color: #1a202c;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .welcome-card p {
            color: #718096;
            font-size: 16px;
            margin-bottom: 16px;
        }

        .user-details {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e5e7eb;
        }

        .user-details p {
            color: #4a5568;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-admin {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-user {
            background: #dbeafe;
            color: #1e40af;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sistem Manajemen PKL</h1>
        <div class="user-info">
            <span>{{ Auth::user()->full_name }} ({{ Auth::user()->nis }})</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>Selamat Datang, {{ Auth::user()->full_name }}!</h2>
            <p>Kelola aktivitas PKL Anda melalui ringkasan berikut.</p>
            
            <div class="user-details">
                <p><strong>NIS:</strong> {{ Auth::user()->nis }}</p>
                @if(Auth::user()->email)
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                @endif
                <p><strong>Role:</strong> 
                    <span class="badge {{ Auth::user()->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                        {{ Auth::user()->role }}
                    </span>
                </p>
            </div>

            @if(isset($latestApplication))
                <div class="user-details">
                    <p><strong>Pengajuan Terakhir:</strong> {{ $latestApplication->company->name }} ({{ $latestApplication->academicYear->name }})</p>
                    <p><strong>Status:</strong> {{ $latestApplication->status }}</p>
                    @if($latestApplication->assessment)
                        <p><strong>Nilai:</strong> {{ $latestApplication->assessment->score }}</p>
                    @endif
                    <p>
                        <a href="{{ route('pkl.applications.show', $latestApplication) }}" style="color:#4f46e5; font-weight:600;">Lihat detail</a>
                    </p>
                </div>
            @else
                <div class="user-details">
                    <p>Belum ada pengajuan PKL. <a href="{{ route('pkl.applications.create') }}" style="color:#4f46e5; font-weight:600;">Ajukan sekarang</a></p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>

