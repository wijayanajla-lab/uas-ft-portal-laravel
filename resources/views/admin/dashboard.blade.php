<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Portal Fakultas Teknik</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #140f21; color: #f5f3ff; margin: 0; padding: 24px; }
        .wrap { max-width: 1040px; margin: 0 auto; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
        .card { background: #221738; border: 1px solid #4c2d82; border-radius: 14px; padding: 20px; margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px; }
        label { display: block; font-size: 12px; color: #c4b5fd; margin-bottom: 4px; }
        input, select { width: 100%; box-sizing: border-box; padding: 9px 10px; border-radius: 8px; border: 1px solid #5b3a99; background: #140f21; color: #fff; }
        button { padding: 9px 14px; border: 0; border-radius: 8px; background: #7c3aed; color: #fff; font-weight: 600; cursor: pointer; }
        .btn-danger { background: #b91c1c; }
        .btn-sec { background: #3b2663; text-decoration: none; display: inline-block; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #382361; text-align: left; vertical-align: top; }
        .ok { background: rgba(16, 185, 129, 0.16); border: 1px solid #10b981; color: #a7f3d0; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; }
        .err { background: rgba(239, 68, 68, 0.16); border: 1px solid #ef4444; color: #fecaca; padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; }
        .actions { display: flex; gap: 6px; flex-wrap: wrap; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="top">
            <div>
                <h1 style="margin:0;font-size:22px;">Dashboard Admin Lab FT</h1>
                <div style="font-size:13px;color:#c4b5fd;">{{ auth()->user()->email }}</div>
            </div>
            <div class="actions">
                <a class="btn-sec" style="padding:9px 14px;border-radius:8px;color:#fff;" href="{{ route('portal.index') }}">Portal Publik</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-sec">Logout</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <div class="card">
            <h2 style="margin:0 0 12px;font-size:16px;">Tambah Jadwal Praktikum</h2>
            <form method="POST" action="{{ route('admin.schedules.store') }}">
                @csrf
                <div class="grid">
                    <div>
                        <label>Laboratorium</label>
                        <select name="laboratory_id" required>
                            @foreach ($laboratories as $lab)
                                <option value="{{ $lab->id }}" @selected(old('laboratory_id') == $lab->id)>{{ $lab->code }} - {{ $lab->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Mata Kuliah</label>
                        <input type="text" name="course_name" value="{{ old('course_name') }}" required>
                    </div>
                    <div>
                        <label>Kelas</label>
                        <input type="text" name="class_name" value="{{ old('class_name', 'TI 3A') }}" required>
                    </div>
                    <div>
                        <label>Hari</label>
                        <select name="day_of_week" required>
                            @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $day)
                                <option value="{{ $day }}" @selected(old('day_of_week') === $day)>{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Slot Waktu (HH:MM - HH:MM)</label>
                        <input type="text" name="time_slot" value="{{ old('time_slot', '08:00 - 10:30') }}" required>
                    </div>
                    <div>
                        <label>Dosen / Pengampu</label>
                        <input type="text" name="instructor" value="{{ old('instructor') }}" required>
                    </div>
                </div>
                <div style="margin-top:14px;">
                    <button type="submit">Simpan Jadwal</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2 style="margin:0 0 12px;font-size:16px;">Daftar Jadwal Praktikum</h2>
            <table>
                <thead>
                    <tr>
                        <th>Lab</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Dosen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($schedules as $item)
                        <tr>
                            <td>{{ $item->laboratory?->code }}</td>
                            <td>{{ $item->course_name }}</td>
                            <td>{{ $item->class_name }}</td>
                            <td>{{ $item->day_of_week }}</td>
                            <td>{{ $item->time_slot }}</td>
                            <td>{{ $item->instructor }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.schedules.destroy', $item) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>