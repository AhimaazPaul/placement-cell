<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SkillAnalytics;
use App\Models\TestAttempt;

class StudentAnalyticsController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // ================= OVERALL ANALYTICS =================
        $analytics = SkillAnalytics::where('user_id', $userId)->first();

        // ================= TEST PROGRESS =================
        $attempts = TestAttempt::where('user_id', $userId)
            ->orderBy('created_at')
            ->get();

        $labels = [];
        $scores = [];

        foreach ($attempts as $index => $attempt) {
            $labels[] = "Test " . ($index + 1);
            $scores[] = round($attempt->percentage, 2);
        }

        // ================= SKILL DATA =================
        $skills = $analytics ? [
            'Aptitude' => $analytics->aptitude_score,
            'Verbal' => $analytics->verbal_score,
            'Logical' => $analytics->logical_score,
            'Technical' => $analytics->technical_score,
        ] : [
            'Aptitude' => 0,
            'Verbal' => 0,
            'Logical' => 0,
            'Technical' => 0,
        ];

        // ================= JOB READINESS =================
        $jobScore = $analytics
            ? round(($analytics->overall_percentage +
                $analytics->aptitude_score +
                $analytics->logical_score +
                $analytics->technical_score +
                $analytics->verbal_score) / 5, 2)
            : 0;

        return view('student.analytics.index', compact(
            'analytics',
            'labels',
            'scores',
            'skills',
            'jobScore'
        ));
    }
}