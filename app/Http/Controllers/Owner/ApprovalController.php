<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PendingChange;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index()
    {
        // Ambil daftar perubahan yang menunggu persetujuan
        $pendingChanges = PendingChange::with('user')
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);
            
        return view('owner.approvals.index', compact('pendingChanges'));
    }
    
    public function approve($id)
    {
        return DB::transaction(function () use ($id) {
            $change = PendingChange::findOrFail($id);
            
            // Proses persetujuan
            $model = $change->model_type::findOrFail($change->model_id);
            $model->fill($change->changes);
            $model->save();
            
            // Update status persetujuan
            $change->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
            
            return redirect()->back()->with('success', 'Perubahan telah disetujui.');
        });
    }
    
    public function reject($id)
    {
        $change = PendingChange::findOrFail($id);
        $change->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'rejected_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Perubahan telah ditolak.');
    }
}
