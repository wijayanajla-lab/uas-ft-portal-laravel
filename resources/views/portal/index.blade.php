<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Fakultas Teknik</title>
    <style>
        :root {
            --bg: #f6f2fb;
            --surface: #ffffff;
            --plum: #3b1d5e;
            --purple: #6d28d9;
            --lilac: #ede4fa;
            --border: #ddd0f2;
            --text: #221433;
            --muted: #65537d;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        header {
            background: linear-gradient(135deg, var(--plum), var(--purple));
            color: #fff;
            padding: 2.25rem 1.5rem;
        }
        .container {
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .admin-btn {
            display: inline-flex;
            align-items: center;
            padding: 0.65rem 1.1rem;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.36);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            white-space: nowrap;
        }
        .admin-btn:hover {
            background: rgba(255, 255, 255, 0.26);
        }
        h1 { margin: 0 0 0.4rem; font-size: 1.85rem; }
        .subtitle { margin: 0; opacity: 0.9; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin: -1.25rem auto 1.75rem;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.25rem;
        }
        .stat-num { font-size: 1.75rem; font-weight: 700; color: var(--purple); }
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }
        input, select, button {
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            font-size: 0.95rem;
        }
        input, select { background: #fff; color: var(--text); flex: 1 1 220px; }
        button {
            background: var(--purple);
            color: #fff;
            border: none;
            font-weight: 600;
            cursor: pointer;
        }
        .reset-link {
            display: inline-flex;
            align-items: center;
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            background: var(--lilac);
            color: var(--plum);
            text-decoration: none;
            font-weight: 600;
        }
        section { margin-bottom: 2rem; }
        h2 { margin: 0 0 1rem; color: var(--plum); font-size: 1.25rem; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 1rem;
        }
        .badge {
            display: inline-block;
            background: var(--lilac);
            color: var(--plum);
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }
        th, td {
            padding: 0.85rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        th { background: var(--lilac); color: var(--plum); font-size: 0.9rem; }
        .muted { color: var(--muted); font-size: 0.9rem; }
    </style>
</head>
<body>
    <header>
        <div class="container header-inner">
            <div>
                <h1>Portal Fakultas Teknik</h1>
                <p class="subtitle">Direktori Laboratorium, Jadwal Praktikum, dan Pengumuman Akademik</p>
            </div>
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" class="admin-btn">
                {{ auth()->check() ? 'Dashboard Admin' : 'Login Admin' }}
            </a>
        </div>
    </header>

    <main class="container">
        <div class="stats">
            <div class="card">
                <div class="muted">Total Laboratorium</div>
                <div class="stat-num">{{ $stats['labs'] }}</div>
            </div>
            <div class="card">
                <div class="muted">Jadwal Praktikum</div>
                <div class="stat-num">{{ $stats['schedules'] }}</div>
            </div>
            <div class="card">
                <div class="muted">Pengumuman Aktif</div>
                <div class="stat-num">{{ $stats['announcements'] }}</div>
            </div>
        </div>

        <form method="GET" action="{{ route('portal.index') }}" class="filter-bar">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari lab, mata kuliah, kelas, atau dosen...">
            <select name="lab">
                <option value="">Semua Laboratorium</option>
                @foreach ($allLaboratories as $lab)
                    <option value="{{ $lab->id }}" @selected((string) $selectedLab === (string) $lab->id)>
                        {{ $lab->code }} — {{ $lab->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Filter</button>
            @if ($search !== '' || $selectedLab)
                <a href="{{ route('portal.index') }}" class="reset-link">Reset</a>
            @endif
        </form>

        <section>
            <h2>Direktori Laboratorium</h2>
            <div class="grid">
                @forelse ($laboratories as $lab)
                    <article class="card">
                        <span class="badge">{{ $lab->code }}</span>
                        <h3 style="margin: 0.6rem 0 0.35rem;">{{ $lab->name }}</h3>
                        <p class="muted" style="margin: 0 0 0.75rem;">{{ $lab->description }}</p>
                        <div class="muted">Lokasi: {{ $lab->location }}</div>
                        <div class="muted">Kepala Lab: {{ $lab->head_lecturer }}</div>
                        <div class="muted">Kapasitas: {{ $lab->capacity }} kursi · {{ $lab->schedules_count }} jadwal</div>
                    </article>
                @empty
                    <div class="card muted">Tidak ada laboratorium yang cocok dengan filter.</div>
                @endforelse
            </div>
        </section>

        <section>
            <h2>Jadwal Praktikum</h2>
            <table>
                <thead>
                    <tr>
                        <th>Hari & Waktu</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Laboratorium</th>
                        <th>Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $schedule)
                        <tr>
                            <td>{{ $schedule->day_of_week }}, {{ $schedule->time_slot }}</td>
                            <td>{{ $schedule->course_name }}</td>
                            <td>{{ $schedule->class_name }}</td>
                            <td>{{ $schedule->laboratory->name ?? '-' }}</td>
                            <td>{{ $schedule->instructor }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">Belum ada jadwal yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section>
            <h2>Pengumuman Terbaru</h2>
            <div class="grid">
                @foreach ($announcements as $item)
                    <article class="card">
                        <span class="badge">{{ $item->category }}</span>
                        <span class="muted" style="margin-left: 0.5rem;">{{ $item->published_at }}</span>
                        <h3 style="margin: 0.6rem 0 0.35rem;">{{ $item->title }}</h3>
                        <p class="muted" style="margin: 0;">{{ $item->summary }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>