<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids; // Tambahkan ini

class Course extends Model
{
    use HasFactory, HasUuids; // Gunakan trait HasUuids

    // Definisikan field yang boleh diisi (mass assignment)
    protected $fillable = [
        'course_code',
        'name',
        'sks',
        'lecturer',
        'description',
        'category',
    ];
}