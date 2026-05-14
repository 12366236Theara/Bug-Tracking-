<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IssueActivityLog extends Model
{
    protected $table = 'issue_activity_logs';
    protected $primaryKey = 'activity_id';
    public $timestamps = false;

    protected $fillable = [
        'issue_id',
        'user_id',
        'action_type',
        'old_value',
        'new_value',
        'action_time'
    ];

    public function issue()
    {
        return $this->belongsTo(Issue::class, 'issue_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}