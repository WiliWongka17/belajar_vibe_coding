<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request as HttpRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $countdownDate = Setting::where('key', 'countdown_date')->first()?->value ?? now()->addDays(7)->toDateTimeString();
        return view('welcome', compact('countdownDate'));
    }

    public function search(HttpRequest $request)
    {
        $request->validate(['nis' => 'required']);
        $student = Student::where('nis', $request->nis)->first();
        
        return view('welcome', [
            'student' => $student,
            'searched' => true,
            'countdownDate' => Setting::where('key', 'countdown_date')->first()?->value ?? now()->addDays(7)->toDateTimeString(),
        ]);
    }
}
