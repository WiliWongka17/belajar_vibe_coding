<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request as HttpRequest;

class AdminController extends Controller
{
    public function index()
    {
        $countdownDate = Setting::where('key', 'countdown_date')->first()?->value;
        $students = Student::all();
        return view('admin.dashboard', compact('countdownDate', 'students'));
    }

    public function updateCountdown(HttpRequest $request)
    {
        $request->validate(['countdown_date' => 'required|date']);
        Setting::updateOrCreate(['key' => 'countdown_date'], ['value' => $request->countdown_date]);
        return back()->with('status', 'countdown-updated');
    }

    public function importCsv(HttpRequest $request)
    {
        $request->validate(['csv_file' => 'required|file']);
        
        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        
        // Skip header
        fgetcsv($handle);
        
        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            if (count($data) >= 3) {
                Student::updateOrCreate(
                    ['nis' => $data[0]],
                    ['name' => $data[1], 'class' => $data[2]]
                );
            }
        }
        
        fclose($handle);
        
        return back()->with('status', 'csv-imported');
    }
}
