<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with(['causer', 'subject']);

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where('description', 'like', "%{$s}%")
                ->orWhereHasMorph('causer', '*', function ($q) use ($s) {
                    $q->where('name', 'like', "%{$s}%");
                });
        }

        $activities = $query->orderBy('id', 'desc')->paginate(20);

        return view('admin.activity_logs.index', compact('activities'));
    }
}
