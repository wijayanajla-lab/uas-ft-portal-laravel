<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabScheduleController extends Controller
{
    public function dashboard(): View
    {
        $laboratories = Laboratory::orderBy('code')->get();
        $schedules = LabSchedule::with('laboratory')
            ->orderBy('day_of_week')
            ->orderBy('time_slot')
            ->get();
        $announcements = Announcement::latest('published_at')->get();

        return view('admin.dashboard', compact('laboratories', 'schedules', 'announcements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateSchedule($request);

        if ($this->hasConflict($data)) {
            return back()
                ->withErrors(['time_slot' => 'Jadwal bentrok dengan sesi praktikum lain di laboratorium dan hari yang sama.'])
                ->withInput();
        }

        LabSchedule::create($data);

        return redirect()->route('admin.dashboard')->with('status', 'Jadwal praktikum berhasil ditambahkan.');
    }

    public function update(Request $request, LabSchedule $schedule): RedirectResponse
    {
        $data = $this->validateSchedule($request);

        if ($this->hasConflict($data, $schedule->id)) {
            return back()
                ->withErrors(['time_slot' => 'Perubahan jadwal bentrok dengan sesi praktikum lain di laboratorium dan hari yang sama.'])
                ->withInput();
        }

        $schedule->update($data);

        return redirect()->route('admin.dashboard')->with('status', 'Jadwal praktikum berhasil diperbarui.');
    }

    public function destroy(LabSchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.dashboard')->with('status', 'Jadwal praktikum berhasil dihapus.');
    }

    private function validateSchedule(Request $request): array
    {
        $validated = $request->validate([
            'laboratory_id' => ['required', 'exists:laboratories,id'],
            'course_name' => ['required', 'string', 'max:150'],
            'class_name' => ['required', 'string', 'max:50'],
            'day_of_week' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'time_slot' => ['required', 'regex:/^\d{2}:\d{2}\s*-\s*\d{2}:\d{2}$/'],
            'instructor' => ['required', 'string', 'max:120'],
        ]);

        [$startMin, $endMin] = $this->parseTimeSlotToMinutes($validated['time_slot']);
        if ($startMin === null || $endMin === null || $endMin <= $startMin) {
            return back()
                ->withErrors(['time_slot' => 'Rentang waktu tidak valid. Pastikan jam selesai lebih besar dari jam mulai.'])
                ->withInput()
                ->throwResponse();
        }

        $validated['time_slot'] = sprintf(
            '%02d:%02d - %02d:%02d',
            intdiv($startMin, 60),
            $startMin % 60,
            intdiv($endMin, 60),
            $endMin % 60
        );

        return $validated;
    }

    private function hasConflict(array $data, ?int $ignoreId = null): bool
    {
        [$newStart, $newEnd] = $this->parseTimeSlotToMinutes($data['time_slot']);
        if ($newStart === null || $newEnd === null) {
            return false;
        }

        $existing = LabSchedule::query()
            ->where('laboratory_id', $data['laboratory_id'])
            ->where('day_of_week', $data['day_of_week'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->get(['id', 'time_slot']);

        foreach ($existing as $row) {
            [$oldStart, $oldEnd] = $this->parseTimeSlotToMinutes($row->time_slot);
            if ($oldStart === null || $oldEnd === null) {
                continue;
            }

            if ($newStart < $oldEnd && $newEnd > $oldStart) {
                return true;
            }
        }

        return false;
    }

    private function parseTimeSlotToMinutes(string $slot): array
    {
        $parts = array_map('trim', explode('-', $slot));
        if (count($parts) !== 2) {
            return [null, null];
        }

        $toMin = static function (string $hm): ?int {
            if (!preg_match('/^(\d{2}):(\d{2})$/', $hm, $m)) {
                return null;
            }
            $h = (int) $m[1];
            $i = (int) $m[2];
            if ($h > 23 || $i > 59) {
                return null;
            }
            return ($h * 60) + $i;
        };

        return [$toMin($parts[0]), $toMin($parts[1])];
    }
}