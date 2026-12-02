<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivacyCheck extends Model
{
    protected $table = 'privacy_checks';

    protected $fillable = ['account', 'setting', 'changed_on', 'tighter'];

    protected $casts = ['changed_on' => 'date', 'tighter' => 'boolean'];
}
