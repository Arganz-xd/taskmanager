<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
    ];
 
    protected $casts = [
        'due_date' => 'date',
    ];
 
    // Relasi: Task milik seorang User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
 
    // Helper: label warna badge priority
    public function priorityBadge(): string
    {
        return match($this->priority) {
            'high'   => 'danger',
            'medium' => 'warning',
            'low'    => 'success',
            default  => 'secondary',
        };
    }
 
    // Helper: label warna badge status
    public function statusBadge(): string
    {
        return match($this->status) {
            'completed'   => 'success',
            'in_progress' => 'primary',
            'pending'     => 'secondary',
            default       => 'secondary',
        };
    }
}
