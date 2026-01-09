<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class DcChecklist extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'dc_daily_checklists';

    protected $fillable = [
        'date',
        'shift',
        'officer',
        'checklist',
        'notes'
    ];
}