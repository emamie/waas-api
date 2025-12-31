<?php

namespace App\Services;

use App\Models\User;
use App\Models\Otp;
use App\Enums\UserStatusEnum;
use Carbon\Carbon;

class StatisticsService
{
    public function getDetailedStatistics(?string $project = null): array
    {
        return [
            'statistics' => [
                'today' => $this->getPeriodStatistics('today', $project),
                'yesterday' => $this->getPeriodStatistics('yesterday', $project),
                'last_week' => $this->getPeriodStatistics('last_week', $project),
                'last_month' => $this->getPeriodStatistics('last_month', $project),
            ]
        ];
    }

    public function getSummaryStatistics(?string $project = null): array
    {
        $userQuery = User::where('user_type', '!=', 'admin');
        $otpQuery = Otp::query();

        if ($project) {
            $userQuery->where('first_project', $project);
            $otpQuery->where('project', $project);
        }

        return [
            'summary' => [
                'total_users' => $userQuery->count(),
                'total_otps' => $otpQuery->count(),
                'active_users' => $userQuery->where('status', UserStatusEnum::Active())->count(),
                'verified_otps' => $otpQuery->where('is_verify', true)->count(),
                'pending_otps' => $otpQuery->where('is_verify', false)->count(),
            ]
        ];
    }

    private function getPeriodStatistics(string $period, ?string $project = null): array
    {
        $dateRange = $this->getDateRange($period);
        
        return [
            'period' => $period,
            'date_range' => [
                'start' => $dateRange['start']->toISOString(),
                'end' => $dateRange['end']->toISOString(),
            ],
            'users' => $this->getUserStatistics($dateRange, $project),
            'otps' => $this->getOtpStatistics($dateRange, $project),
        ];
    }

    private function getDateRange(string $period): array
    {
        $now = Carbon::now();
        
        return match ($period) {
            'today' => [
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay(),
            ],
            'yesterday' => [
                'start' => $now->copy()->subDay()->startOfDay(),
                'end' => $now->copy()->subDay()->endOfDay(),
            ],
            'last_week' => [
                'start' => $now->copy()->subWeek()->startOfDay(),
                'end' => $now->copy()->subDay()->endOfDay(),
            ],
            'last_month' => [
                'start' => $now->copy()->subMonth()->startOfDay(),
                'end' => $now->copy()->subDay()->endOfDay(),
            ],
            default => [
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay(),
            ],
        };
    }

    private function getUserStatistics(array $dateRange, ?string $project = null): array
    {
        $baseQuery = User::where('user_type', '!=', 'admin')
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

        if ($project) {
            $baseQuery->where('first_project', $project);
        }

        return [
            'registered' => $baseQuery->count(),
            'active' => $baseQuery->clone()->where('status', UserStatusEnum::Active())->count(),
            'authenticated' => $baseQuery->clone()->where('is_authenticated', true)->count(),
            'by_gender' => [
                'male' => $baseQuery->clone()->where('gender', 1)->count(),
                'female' => $baseQuery->clone()->where('gender', 2)->count(),
            ],
            'by_age_group' => [
                'under_10' => $baseQuery->clone()->where('birth_date', '>', Carbon::now()->subYears(10))->count(),
                '10_15' => $baseQuery->clone()->whereBetween('birth_date', [
                    Carbon::now()->subYears(15),
                    Carbon::now()->subYears(10)
                ])->count(),
                '16_20' => $baseQuery->clone()->whereBetween('birth_date', [
                    Carbon::now()->subYears(20),
                    Carbon::now()->subYears(16)
                ])->count(),
                '21_25' => $baseQuery->clone()->whereBetween('birth_date', [
                    Carbon::now()->subYears(25),
                    Carbon::now()->subYears(21)
                ])->count(),
                'over_25' => $baseQuery->clone()->where('birth_date', '<', Carbon::now()->subYears(25))->count(),
            ],
        ];
    }


    private function getOtpStatistics(array $dateRange, ?string $project = null): array
    {
        $baseQuery = Otp::whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

        if ($project) {
            $baseQuery->where('project', $project);
        }

        return [
            'created' => $baseQuery->count(),
            'verified' => $baseQuery->clone()->where('is_verify', true)->count(),
            'pending' => $baseQuery->clone()->where('is_verify', false)->count(),
        ];
    }

}
