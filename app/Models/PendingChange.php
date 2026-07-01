<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingChange extends Model
{
    protected $fillable = [
        'model_type',
        'model_id',
        'user_id',
        'changes',
        'status',
        'approved_by',
        'approved_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'changes' => 'array',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function model()
    {
        return $this->morphTo('model', 'model_type', 'model_id');
    }
}
