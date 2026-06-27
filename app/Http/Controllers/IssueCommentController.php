<?php

namespace App\Http\Controllers;

use App\Models\IssueComment;
use App\Models\Issue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IssueCommentController extends Controller
{
    public function store(Request $request, $issueId)
    {
        $request->validate([
            'comment_text' => 'required|string|max:2000',
        ]);

        Issue::findOrFail($issueId);

        $comment = IssueComment::create([
            'issue_id'     => $issueId,
            'user_id'      => Auth::id(),
            'comment_text' => $request->comment_text,
            'created_at'   => now(),
        ]);

        $issue = Issue::findOrFail($issueId);
        $this->logIssueActivity($issue, 'Added comment', null, substr($comment->comment_text, 0, 120));

        return redirect()->back()->with('success', 'Comment added.');
    }

    public function edit($issueId, $commentId)
    {
        $comment = IssueComment::where('issue_id', $issueId)->findOrFail($commentId);
        $issue   = Issue::findOrFail($issueId);

        return view('issue-comments.edit', compact('comment', 'issue'));
    }

    public function update(Request $request, $issueId, $commentId)
    {
        $request->validate([
            'comment_text' => 'required|string|max:2000',
        ]);

        $comment = IssueComment::where('issue_id', $issueId)
                               ->where('user_id', Auth::id())
                               ->findOrFail($commentId);

        $oldText = $comment->comment_text;
        $comment->update(['comment_text' => $request->comment_text]);

        $issue = Issue::findOrFail($issueId);
        $this->logIssueActivity($issue, 'Updated comment', substr($oldText, 0, 120), substr($request->comment_text, 0, 120));

        return redirect()->route('issues.show', $issueId)->with('success', 'Comment updated.');
    }

    public function destroy($issueId, $commentId)
    {
        $comment = IssueComment::where('issue_id', $issueId)
                               ->where('user_id', Auth::id())
                               ->findOrFail($commentId);

        $issue = Issue::findOrFail($issueId);
        $this->logIssueActivity($issue, 'Deleted comment', substr($comment->comment_text, 0, 120), null);

        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted.');
    }
}
