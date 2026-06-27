<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $table = 'issues';
    protected $primaryKey = 'issue_id';

    protected $fillable = [
        'project_id',
        'reported_by',
        'assigned_to',
        'priority_id',
        'severity_id',
        'status_id',
        'issue_title',
        'issue_description',
        'steps_to_reproduce',
        'expected_result',
        'actual_result',
        'due_date',
        'resolved_at',
        'closed_at'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function status()
    {
        return $this->belongsTo(IssueStatus::class, 'status_id');
    }

    public function priority()
    {
        return $this->belongsTo(Priority::class, 'priority_id');
    }

    public function attachments()
    {
        return $this->hasMany(IssueAttachment::class, 'issue_id', 'issue_id');
    }
}