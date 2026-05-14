<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IssueStatus extends Model
{
    protected $table = 'issue_statuses';
    protected $primaryKey = 'status_id';
    public $timestamps = false;

    protected $fillable = [
        'status_name',
        'description'
    ];

    public function issues()
    {
        return $this->hasMany(Issue::class, 'status_id');
    }
}