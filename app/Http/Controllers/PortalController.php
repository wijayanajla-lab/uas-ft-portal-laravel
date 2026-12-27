<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $labId = $request->query('lab');

        $laboratories = Laboratory::withCount('schedules')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('head_lecturer', 'like', "%{$search}%");
                });
            })
            ->orderBy('code')
            ->get();

        $schedules = LabSchedule::with('laboratory')
            ->when($labId, fn ($query) => $query->where('laboratory_id', $labId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('course_name', 'like', "%{$search}%")
                        ->orWhere('class_name', 'like', "%{$search}%")
                        ->orWhere('instructor', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get();

        $announcements = Announcement::orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('portal.index', [
            'laboratories' => $laboratories,
            'allLaboratories' => Laboratory::orderBy('code')->get(),
            'schedules' => $schedules,
            'announcements' => $announcements,
            'search' => $search,
            'selectedLab' => $labId,
            'stats' => [
                'labs' => Laboratory::count(),
                'schedules' => LabSchedule::count(),
                'announcements' => Announcement::count(),
            ],
        ]);
    }
}