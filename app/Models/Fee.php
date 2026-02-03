<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $fillable = [
        'student_id',
        'class_id',
        'amount',
        'due_date',
        'status', // paid, unpaid, partial
        'description',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
