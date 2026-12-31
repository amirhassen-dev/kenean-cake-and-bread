<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeProfile extends Model
{
    use HasFactory;

    protected $table = 'employee_profiles';
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'salary',
        'bonus',
        'bank_name',
        'account_type',
        'account_holder_name',
        'account_number',
    ];

    protected $casts = [
        'salary' => 'decimal:2',
    ];

    public function getBaseSalaryAttribute()
    {
        return $this->salary;
    }

    public function setBaseSalaryAttribute($value)
    {
        $this->attributes['salary'] = $value;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}

