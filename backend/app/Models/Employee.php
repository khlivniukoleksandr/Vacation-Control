<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\{User, AccrualVacation, City, ContactInfo, Document, VacationUsage};


class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'avatar',
        'first_name',
        'last_name',
        'date_of_birth',
        'place_of_birth',
        'sex',
        'hiring_date',
        'contract_end_date',
        'is_permanent',
        'hours_per_week',
        'passport_number',
        'passport_expiration_date',
        'bsn',
        'city_id',
        'postcode',
        'street',
        'iban',
        'bank_account_name',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'date_of_birth' => 'date',
        'hiring_date' => 'date',
        'contract_end_date' => 'date',
        'is_permanent' => 'boolean',
        'passport_expiration_date' => 'date',
        'city_id' => 'integer',
        'hours_per_week' => 'integer',
    ];



    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function isPermanentContract()
    {
        return $this->is_permanent ? "Permanent" : optional($this->contract_end_date)->format('Y-m-d');
    }

    public function getVacationHoursAttribute()
    {
        $accrued = (string) $this->accrualVacations->sum('vacation_hours');

        $used = (string) $this->vacationUsages()
            ->where('status', 'confirmed')
            ->sum('hours_used');

        return bcsub($accrued, $used, 2);
    }



    public function getVacationDaysAttribute()
    {
        return bcdiv($this->getVacationHoursAttribute(), '24', 2);
    }


    // Максимальна к-ль днів відпустки працівника
    public function getTotalVacationDaysAttribute()
    {
        $baseHours = '38';
        $baseVacationDays = '25';
        $hours = (string) $this->hours_per_week;

        if (bccomp($hours, $baseHours) >= 0) {
            return $baseVacationDays;
        }
        $result = bcdiv($hours, $baseHours, 15);
        return bcmul($result, $baseVacationDays, 15);
    }
    // Максимальна к-ль годин відпустки працівника 
    public function getTotalVacationHoursAttribute()
    {
        return bcmul($this->getTotalVacationDaysAttribute(), '24', 15);
    }
    // Нарахування кожного дня в годинах
    public function getHourCalculateVacation()
    {
        return bcdiv($this->getTotalVacationHoursAttribute(),  '365', 15);
    }

    public function accrualDailyVacation()
    {

        $hoursToAdd = $this->getHourCalculateVacation();
        $this->accrualVacations()->create([
            'vacation_hours' => $hoursToAdd,
            'added_at' => now(),
            'comment' => 'Calculation of vacation hours for ' . now()->translatedFormat('d MMMM Y'),
        ]);
    }

    public function usedVacationDays()
    {
        $usedHours = $this->vacationUsages()
            ->where('status', 'confirmed')
            ->sum('hours_used');

        return bcdiv($usedHours, '24', 0);
    }


    // Скидання відпусток в новорічну ніч
    public function resettingVacation()
    {

        $this->accrualVacations()->create([
            'vacation_hours' => 0,
            'added_at' => now(),
            'comment' => 'Write-off of unused vacation days for the previous year' . now()->translatedFormat('d MMMM Y'),
        ]);
    }


    // Filtering 

    public function scopeFullName($query, $value)
    {
        return $query
            ->where('first_name', 'like', "%{$value}%")
            ->orWhere('last_name', 'like', "%{$value}%");
    }


    // Зв'язки

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function contactInfos()
    {
        return $this->hasMany(ContactInfo::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function accrualVacations()
    {
        return $this->hasMany(AccrualVacation::class);
    }

    public function vacationUsages()
    {
        return $this->hasMany(VacationUsage::class);
    }

    public function workSchedules()
    {
        return $this->hasMany(WorkSchedule::class);
    }

    public $timestamps = false;
}
