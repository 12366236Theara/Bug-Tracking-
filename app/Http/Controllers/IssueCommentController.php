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

        IssueComment::create([
            'issue_id'     => $issueId,
            'user_id'      => Auth::id(),
            'comment_text' => $request->comment_text,
            'created_at'   => now(),
        ]);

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

        $comment->update(['comment_text' => $request->comment_text]);

        return redirect()->route('issues.show', $issueId)->with('success', 'Comment updated.');
    }

    public function destroy($issueId, $commentId)
    {
        $comment = IssueComment::where('issue_id', $issueId)
                               ->where('user_id', Auth::id())
                               ->findOrFail($commentId);

        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted.');
    }
}
