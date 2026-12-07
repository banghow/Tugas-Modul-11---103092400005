<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Session Mahasiswa - Laravel')</title>
    <style>
        :root {
            --bg: #f1f5f9;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #475569;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --success-bg: #ecfdf5;
            --success-border: #a7f3d0;
            --success-text: #065f46;
            --info-bg: #eff6ff;
            --info-border: #bfdbfe;
            --info-text: #1e40af;
            --warn-bg: #fffbeb;
            --warn-border: #fde68a;
            --warn-text: #92400e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #eff6ff 0%, #f1f5f9 55%, #e2e8f0 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            line-height: 1.5;
        }

        .wrapper {
            width: 100%;
            max-width: 560px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .card-header {
            padding: 24px 28px 18px;
            border-bottom: 1px solid var(--border);
            background: var(--surface-soft);
        }

        .badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            background: #dbeafe;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .card-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 14px;
            color: var(--muted);
        }

        .tabs {
            display: flex;
            gap: 8px;
            margin-top: 16px;
        }

        .tab-link {
            flex: 1;
            text-align: center;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid var(--border);
            color: var(--muted);
            background: var(--surface);
            transition: all 0.15s ease;
        }

        .tab-link:hover {
            border-color: #cbd5e1;
            color: var(--text);
        }

        .tab-link.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }

        .card-body {
            padding: 26px 28px 28px;
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 18px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: var(--success-bg);
            border-color: var(--success-border);
            color: var(--success-text);
        }

        .alert-info {
            background: var(--info-bg);
            border-color: var(--info-border);
            color: var(--info-text);
        }

        .alert-warn {
            background: var(--warn-bg);
            border-color: var(--warn-border);
            color: var(--warn-text);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--text);
        }

        input[type="text"] {
            width: 100%;
            padding: 11px 14px;
            font-size: 15px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: var(--surface);
            color: var(--text);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .error-text {
            margin-top: 6px;
            font-size: 13px;
            color: var(--danger);
            font-weight: 500;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
            flex: 1;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-secondary {
            background: var(--surface-soft);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn-danger {
            background: #fee2e2;
            color: var(--danger);
            border: 1px solid #fecaca;
        }

        .btn-danger:hover {
            background: var(--danger);
            border-color: var(--danger);
            color: #ffffff;
        }

        .data-box {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--surface-soft);
            overflow: hidden;
        }

        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
        }

        .data-row:last-child {
            border-bottom: none;
        }

        .data-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
        }

        .data-value {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            text-align: right;
            word-break: break-word;
        }

        .empty-state {
            text-align: center;
            padding: 20px 12px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 16px;
        }

        .footer-note {
            text-align: center;
            margin-top: 14px;
            font-size: 12px;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="card-header">
                <span class="badge">Modul 11 &bull; MVC &amp; Session Laravel</span>
                <h1>@yield('heading')</h1>
                <p>@yield('subheading')</p>

                <nav class="tabs" aria-label="Navigasi Halaman">
                    <a href="{{ route('mahasiswa.form') }}" class="tab-link {{ request()->routeIs('mahasiswa.form') ? 'active' : '' }}">
                        1. Form Input
                    </a>
                    <a href="{{ route('mahasiswa.tampil') }}" class="tab-link {{ request()->routeIs('mahasiswa.tampil') ? 'active' : '' }}">
                        2. Tampilan Session
                    </a>
                </nav>
            </div>

            <div class="card-body">
                @yield('content')
            </div>
        </div>

        <p class="footer-note">
            Data disimpan sementara menggunakan Session Laravel ({{ config('session.driver') }} driver).
        </p>
    </div>
</body>
</html>
