<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode_mk',
        'mata_kuliah',
        'judul_tugas',
        'deskripsi',
        'sub_tugas',
        'deadline',
        'prioritas',
        'status',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    // Fitur Otomatis: Mengecek sisa waktu & status pengingat otomatis
    public function getAutoReminderAttribute()
    {
        if ($this->status === 'Selesai') {
            return ['label' => 'Tuntas', 'color' => 'emerald', 'urgent' => false];
        }

        $now = Carbon::now();
        if ($this->deadline->isPast()) {
            return ['label' => 'Terlambat!', 'color' => 'rose', 'urgent' => true];
        }

        $hoursLeft = $now->diffInHours($this->deadline, false);
        if ($hoursLeft <= 24) {
            return ['label' => 'Besok / < 24 Jam!', 'color' => 'amber', 'urgent' => true];
        }

        $daysLeft = (int) ceil($hoursLeft / 24);
        return ['label' => $daysLeft . ' Hari Lagi', 'color' => 'sky', 'urgent' => false];
    }
}