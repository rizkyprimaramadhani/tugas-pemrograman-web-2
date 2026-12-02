<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'lecturer_id',
    'kode_mk',
    'nama_mk',
    'sks',
    'semester',
    'kelas',
    'deskripsi'
])]
class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }
}