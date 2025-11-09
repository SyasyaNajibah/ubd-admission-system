<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class applicant extends Model
{
    protected $table = 'applicants';

    protected $fillable = [
        'user_id',
        'programme_study',
        'first_choice',
        'second_choice',
        'full_name',
        'dob',
        'gender',
        'nationality',
        'id_card_no',
        'perm_address',
        'mobile_phone',
        'email',
        'kin_name',
        'kin_relationship',
        'kin_phone',
        'worked',
        'employer_name',
        'employer_address',
        'job_title',
        'from_date',
        'to_date',
        'currently_employed',
        'scholarship',
        'scholarship_name',
        'qualification',
        'institution',
        'photo',
    ];
}
