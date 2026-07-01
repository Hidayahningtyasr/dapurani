<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use App\Models\User;

class ActivityController extends Controller
{
    public function index()
    {
        // Ambil aktivitas terbaru, urutkan dari yang terbaru
        $activities = Activity::with('causer')
            ->latest()
            ->paginate(20);
            
        // Hitung total staf
        $totalStaff = User::where('role', '!=', 'pemilik')
            ->where('role', '!=', 'customer')
            ->count();
            
        return view('owner.activities.index', compact('activities', 'totalStaff'));
    }
}
