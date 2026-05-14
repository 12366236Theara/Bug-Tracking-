<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Severity extends Model
{
    protected $table = 'severities';
    protected $primaryKey = 'severity_id';
    public $timestamps = false;

    protected $fillable = [
        'severity_name',
        'description'
    ];

    public function issues()
    {
        return $this->hasMany(Issue::class, 'severity_id');
    }
}