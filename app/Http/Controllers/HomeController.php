<?php

namespace App\Http\Controllers;

use App\Models\CareerEvent;
use App\Models\JobVacancy;
use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'featuredJobs' => $this->getFeaturedJobs(),
            'featuredEvents' => $this->getFeaturedEvents(),
            'landingStats' => $this->getLandingStats(),
        ]);
    }

    private function getFeaturedJobs(): Collection
    {
        if (! $this->tableExists('job_vacancies')) {
            return collect();
        }

        return JobVacancy::published()->latest()->take(3)->get();
    }

    private function getFeaturedEvents(): Collection
    {
        if (! $this->tableExists('career_events')) {
            return collect();
        }

        return CareerEvent::published()->active()->orderBy('start_at')->take(3)->get();
    }

    /**
     * @return array<string, int>
     */
    private function getLandingStats(): array
    {
        if (! $this->tableExists('users')) {
            return [
                'alumni' => 0,
                'employed' => 0,
                'tracer' => 0,
            ];
        }

        $employedFromTracer = $this->tableExists('tracer_studies')
            ? TracerStudy::where('employment_status', 'bekerja')->distinct('user_id')->count('user_id')
            : 0;

        $employedFromProfile = $this->tableExists('user_profiles')
            ? User::where('role', 'user')
                ->whereHas('profile', fn ($query) => $query->whereNotNull('current_company')->where('current_company', '!=', ''))
                ->count()
            : 0;

        return [
            'alumni' => User::where('role', 'user')->count(),
            'employed' => max($employedFromTracer, $employedFromProfile),
            'tracer' => $this->tableExists('tracer_studies') ? TracerStudy::distinct('user_id')->count('user_id') : 0,
        ];
    }

    private function tableExists(string $table): bool
    {
        return Schema::hasTable($table);
    }
}
