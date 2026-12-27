<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use Illuminate\Database\Seeder;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        $labs = [
            [
                'code' => 'LAB-JAR',
                'name' => 'Lab Jaringan & Keamanan Sistem',
                'location' => 'Gedung FT Lt. 2, Ruang 204',
                'head_lecturer' => 'Koes Wiyatmoko',
                'capacity' => 36,
                'description' => 'Praktikum routing, switching, firewall, dan simulasi jaringan.',
            ],
            [
                'code' => 'LAB-RPL',
                'name' => 'Lab Rekayasa Perangkat Lunak & Web',
                'location' => 'Gedung FT Lt. 3, Ruang 301',
                'head_lecturer' => 'Pak Agus SBN',
                'capacity' => 40,
                'description' => 'Pengembangan aplikasi web, basis data relasional, dan rekayasa UI.',
            ],
            [
                'code' => 'LAB-IOT',
                'name' => 'Lab IoT & Sistem Tertanam',
                'location' => 'Gedung FT Lt. 1, Ruang 108',
                'head_lecturer' => 'Bapak Subandi',
                'capacity' => 28,
                'description' => 'Eksperimen mikrokontroler, telemetri sensor, dan otomasi.',
            ],
        ];

        $labModels = [];
        foreach ($labs as $lab) {
            $labModels[$lab['code']] = Laboratory::updateOrCreate(
                ['code' => $lab['code']],
                $lab
            );
        }

        $schedules = [
            [
                'laboratory_id' => $labModels['LAB-RPL']->id,
                'course_name' => 'Interaksi Manusia & Komputer (UAS)',
                'class_name' => 'TI 3A',
                'day_of_week' => 'Senin',
                'time_slot' => '08:00 - 10:30',
                'instructor' => 'Pak Agus SBN',
            ],
            [
                'laboratory_id' => $labModels['LAB-JAR']->id,
                'course_name' => 'Jaringan Komputer Lanjut',
                'class_name' => 'TI 3A',
                'day_of_week' => 'Rabu',
                'time_slot' => '13:00 - 15:30',
                'instructor' => 'Koes Wiyatmoko',
            ],
            [
                'laboratory_id' => $labModels['LAB-IOT']->id,
                'course_name' => 'Sistem Tertanam & Sensor',
                'class_name' => 'TI 3A',
                'day_of_week' => 'Kamis',
                'time_slot' => '10:00 - 12:30',
                'instructor' => 'Bapak Subandi',
            ],
        ];

        foreach ($schedules as $schedule) {
            LabSchedule::updateOrCreate(
                [
                    'laboratory_id' => $schedule['laboratory_id'],
                    'day_of_week' => $schedule['day_of_week'],
                    'time_slot' => $schedule['time_slot'],
                ],
                $schedule
            );
        }

        $announcements = [
            [
                'title' => 'Pengumpulan Dokumentasi Demo Portal FT',
                'category' => 'Akademik',
                'published_at' => '2026-12-27',
                'summary' => 'Unggah tangkapan layar migrasi, rute utama, dan laporan evaluasi portal.',
            ],
            [
                'title' => 'Kalibrasi Perangkat Laboratorium Semester Genap',
                'category' => 'Laboratorium',
                'published_at' => '2026-12-28',
                'summary' => 'Seluruh unit PC praktikum dan perangkat jaringan akan diperiksa berkala.',
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}