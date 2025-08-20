<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\{AccrualVacation, City, ContactInfo, Document, VacationUsage };


class Employee extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'place_of_birth',
        'sex',
        'hours_per_week',
        'passport_number',
        'passport_expiration_date',
        'bsn',
        'city_id',
        'postcode',
        'street',
        'iban',
        'name',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'passport_expiration_date' => 'date',
        'city_id' => 'integer',
    ];

    public function getFullNameAttribute(){
        return "{$this->first_name} {$this->last_name}";
    }

    public function getVacationDaysAttribute(){
        $accrued = $this->accrualVacations->sum('vacation_days');
        $used = $this->vacationUsages->sum('days_used');
        return $accrued - $used;
    }


    public function getHoursPerWeekAttribute($value) {
        return number_format((float) $value, 2, '.', '');
    }

    
// Зв'язки
    public function city(){
        return $this->belongsTo(City::class);
    }

    public function contactInfos() {
        return $this->hasMany(ContactInfo::class);
    }

    public function documents() {
        return $this->hasMany(Document::class);
    }

    public function accrualVacations() {
        return $this->hasMany(AccrualVacation::class);
    }

    public function vacationUsages() {
        return $this->hasMany(VacationUsage::class);
    }

    public $timestamps = false;

}
