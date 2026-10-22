<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerEvent;
use App\Models\EventRegistration;
use App\Models\JobVacancy;
use App\Models\SystemNotification;
use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('profile');

        $stats = [
            'users' => User::where('role', 'user')->count(),
            'jobs' => JobVacancy::count(),
            'events' => CareerEvent::count(),
            'tracer' => TracerStudy::count(),
        ];

        $adminMetrics = [
            [
                'label' => 'Alumni Terdaftar',
                'value' => number_format($stats['users']),
                'meta' => number_format(User::where('role', 'user')->whereDate('created_at', today())->count()).' baru hari ini',
                'accent' => 'cyan',
            ],
            [
                'label' => 'Lowongan Aktif',
                'value' => number_format(JobVacancy::published()->count()),
                'meta' => number_format(JobVacancy::where('is_published', false)->count()).' draft menunggu rilis',
                'accent' => 'amber',
            ],
            [
                'label' => 'Pendaftaran Kegiatan',
                'value' => number_format(EventRegistration::count()),
                'meta' => number_format(EventRegistration::where('status', 'approved')->count()).' pendaftaran disetujui',
                'accent' => 'emerald',
            ],
            [
                'label' => 'Notifikasi Sistem',
                'value' => number_format($this->notificationQuery($user->id)->count()),
                'meta' => number_format($this->notificationQuery($user->id)->whereDate('published_at', today())->count()).' notifikasi terbit hari ini',
                'accent' => 'slate',
            ],
        ];

        $notifications = $this->notificationQuery($user->id)
            ->latest('published_at')
            ->take(6)
            ->get();

        $tracerStats = $this->getTracerStats();
        $tracerChartData = $this->formatTracerChartData($tracerStats);

        $latestRegistrations = EventRegistration::with(['user', 'event'])
            ->latest()
            ->take(6)
            ->get();

        $latestUsers = User::where('role', 'user')->latest()->take(6)->get();
        $recentJobs = JobVacancy::latest()->take(4)->get();

        $eventPerformance = CareerEvent::query()
            ->withCount('registrations')
            ->orderByDesc('registrations_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'user',
            'stats',
            'adminMetrics',
            'notifications',
            'tracerStats',
            'tracerChartData',
            'latestRegistrations',
            'latestUsers',
            'recentJobs',
            'eventPerformance'
        ));
    }

    private function formatTracerChartData($tracerStats): array
    {
        return [
            'labels' => $tracerStats
                ->keys()
                ->map(fn (string $status) => str($status)->replace('_', ' ')->title())
                ->values(),
            'values' => $tracerStats->values(),
            'total' => $tracerStats->sum(),
        ];
    }

    private function notificationQuery(int $userId)
    {
        return SystemNotification::query()
            ->where(function ($query) use ($userId) {
                $query->whereNull('user_id')->orWhere('user_id', $userId);
            });
    }

    private function getTracerStats()
    {
        return TracerStudy::query()
            ->select('employment_status', DB::raw('count(*) as total'))
            ->groupBy('employment_status')
            ->pluck('total', 'employment_status');
    }
}
