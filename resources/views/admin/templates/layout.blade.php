<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - OurWedding Admin</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f8f5f1;
            color: #51433f;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            background: #eee5dc;
            border-right: 1px solid #e5d8cd;
        }

        .brand {
            font-family: Georgia, serif;
            font-size: 25px;
            color: #9b6570;
            margin: 5px 12px 35px;
        }

        .menu-title {
            font-size: 11px;
            color: #a58c83;
            margin: 20px 12px 10px;
            letter-spacing: 1.5px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #705d57;
            padding: 12px 14px;
            margin: 5px 0;
            border-radius: 10px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #d9bdbe;
            color: #71434d;
        }

        .main {
            margin-left: 245px;
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .topbar h2 {
            font-family: Georgia, serif;
            font-weight: 500;
            color: #76535a;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(90, 60, 50, .05);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .page-heading h3 {
            font-family: Georgia, serif;
            font-size: 24px;
            color: #76535a;
        }

        .muted {
            color: #9b8982;
            font-size: 13px;
            margin-top: 6px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 9px;
            background: #a96f7b;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            background: #8d5965;
        }

        .btn-light {
            background: #eee5dc;
            color: #705d57;
        }

        .btn-danger {
            background: #b65c5c;
        }

        .btn-small {
            padding: 7px 10px;
            font-size: 12px;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 9px;
            background: #f1e7e2;
            color: #79534f;
            font-size: 14px;
        }

        .alert.error {
            background: #fbe8e7;
            color: #a33f3f;
        }

        .search {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #e6dcd5;
            border-radius: 8px;
            outline: none;
            font: inherit;
            font-size: 14px;
            background: #fff;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #b9858e;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #f0e9e4;
            font-size: 13px;
        }

        th {
            color: #98747a;
            background: #fbf8f5;
        }

        .thumb {
            width: 75px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
            background: #eee5dc;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #e7f2e8;
            color: #46734e;
        }

        .status.off {
            background: #f5e8e6;
            color: #a45b57;
        }

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
        }

        .pagination {
            margin-top: 20px;
        }

        .check-row {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .check-row input {
            width: auto;
        }

        .form-actions {
            display: flex;
            gap: 9px;
            margin-top: 20px;
        }

        @media(max-width: 800px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
            }

            .menu-title {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">OurWedding</div>

    <div class="menu">
        <div class="menu-title">MENU ADMIN</div>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.customers.index') }}">Kelola Customer</a>
        <a href="{{ route('admin.invitations.index') }}">Kelola Undangan</a>
        <a href="{{ route('admin.templates.index') }}" class="active">Kelola Template</a>
    </div>
</aside>

<main class="main">
    <div class="topbar">
        <h2>@yield('heading', 'Kelola Template')</h2>
        <span>Administrator</span>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <strong>Periksa kembali data:</strong>
            <ul style="margin:8px 0 0 20px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="content">
        @yield('content')
    </section>
</main>

</body>
</html>
