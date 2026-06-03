<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SkillAnalytics;
use App\Models\TestAttempt;

class AdminAnalyticsController extends Controller
{
    public function index()
    {
        $students = SkillAnalytics::with('user')
            ->orderByDesc('overall_percentage')
            ->get();

        $studentsCount = User::where('role', 'student')->count();

        $topPerformers = $students->take(5);

        $recentAttempts = TestAttempt::with(['user','test'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.analytics.index', compact(
            'students',
            'studentsCount',
            'topPerformers',
            'recentAttempts'
        ));
    }
}