<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMember extends Model
{
    protected $table = 'project_members';
    protected $primaryKey = 'project_member_id';
    public $timestamps = false;

    protected $fillable = [
        'project_id',
        'user_id',
        'member_role',
        'joined_date',
        'status'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}