<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'naziv_rada',
        'naziv_rada_eng',
        'zadatak_rada',
        'tip_studija',
        'nastavnik_id',
        'student_id',
    ];

    public function nastavnik()
    {
        return $this->belongsTo(User::class, 'nastavnik_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function applications()
    {
        return $this->hasMany(TaskApplication::class);
    }
}
