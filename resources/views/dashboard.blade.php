
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventaris Barang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #1e293b;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 12px;
            margin: 25px 10px 12px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .topbar p {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 14px;
            box-shadow: 0 2px 8px #00000008;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .card h2 {
            font-size: 30px;
        }

        .card small {
            display: block;
            color: #64748b;
            margin-top: 8px;
        }

        .content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000008;
        }

        .panel h3 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 14px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        th {
            color: #64748b;
        }

        .status {
            background: #fef3c7;
            color: #92400e;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .quick-link {
            display: block;
            text-decoration: none;
            color: #1e293b;
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .quick-link:hover {
            background: #dbeafe;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }

            table {
                min-width: 500px;
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

    @include('partials.sidebar')

    <main class="main-content">

        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di Sistem Informasi Inventaris Barang</p>
            </div>

            
<div style="display: flex; align-items: center; gap: 10px;">

    @guest
        <a href="{{ route('login') }}"
           style="padding: 10px 20px; background: white; color: #1e293b; border-radius: 8px; text-decoration: none; font-weight: 600;">
            Masuk
        </a>

        <a href="{{ route('register') }}"
           style="padding: 10px 20px; background: #2563eb; color: white; border-radius: 8px; text-decoration: none; font-weight: 600;">
            Daftar
        </a>
    @endguest

    @auth
        <span style="font-weight: 600;">
            {{ auth()->user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                style="padding: 10px 20px; background: #dc2626; color: white; border: none; border-radius: 8px; cursor: pointer;">
                Keluar
            </button>
        </form>
    @endauth

</div>

        </header>

        <section class="cards">
            <div class="card">
                <p>Total Barang</p>
                <h2>{{ $itemCount }}</h2>
                <small>Barang terdaftar</small>
            </div>

            <div class="card">
                <p>Kategori Barang</p>
                <h2>{{ $categoryCount }}</h2>
                <small>Kategori tersedia</small>
            </div>

            <div class="card">
                <p>Peminjaman Aktif</p>
                 <h2>{{ $activeLoanCount }}</h2>
                <small>Barang sedang dipinjam</small>
            </div>

        </section>

        <section class="content">

            <div class="panel">
                <h3>Aktivitas Peminjaman Terbaru</h3>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Peminjam</th>
                                <th>Barang</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tbody>
    @forelse ($recentLoans as $loan)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $loan->borrower_name }}</td>

            <td>
                @foreach ($loan->details as $detail)
                    <div>
                        {{ $detail->item->name ?? 'Barang tidak ditemukan' }}
                        ({{ $detail->quantity }})
                    </div>
                @endforeach
            </td>

            <td>{{ $loan->loan_date->format('d-m-Y') }}</td>

            <td>
                <span class="status">
                    {{ ucfirst($loan->status) }}
                </span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" style="text-align:center; color:#64748b;">
                Belum ada data peminjaman.
            </td>
        </tr>
    @endforelse
</tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <h3>Akses Cepat</h3>

                <a href="{{ route('items.index') }}" class="quick-link">📦 Kelola Data Barang</a>
                <a href="{{ route('categories.index') }}" class="quick-link">🗂️ Kelola Kategori</a>
                <a href="{{ route('loans.index') }}" class="quick-link">📋 Lihat Peminjaman</a>
                <a href="{{ route('returns.index') }}" class="quick-link">↩️ Proses Pengembalian</a>
            </div>

        </section>

    </main>

</body>
</html>
