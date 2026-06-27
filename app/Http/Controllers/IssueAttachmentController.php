<?php

namespace App\Http\Controllers;

use App\Models\IssueAttachment;
use App\Models\Issue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class IssueAttachmentController extends Controller
{
    public function store(Request $request, $issueId)
    {
        $request->validate([
            'attachment' => 'required|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,txt|max:20480',
        ]);

        Issue::findOrFail($issueId);

        $file     = $request->file('attachment');
        $fileName = $file->getClientOriginalName();
        $fileType = $file->getClientMimeType();
        $filePath = $file->storeAs("attachments/issues/{$issueId}", $file->hashName(), 'public');

        $attachment = IssueAttachment::create([
            'issue_id'    => $issueId,
            'uploaded_by' => Auth::id(),
            'file_name'   => $fileName,
            'file_path'   => $filePath,
            'file_type'   => $fileType,
            'uploaded_at' => now(),
        ]);

        $issue = Issue::findOrFail($issueId);
        $this->logIssueActivity($issue, 'Added attachment', null, $attachment->file_name);

        return redirect()->back()->with('success', 'Attachment uploaded successfully.');
    }

    public function download($issueId, $attachmentId)
    {
        $attachment = IssueAttachment::where('issue_id', $issueId)->findOrFail($attachmentId);

        if (Storage::disk('public')->exists($attachment->file_path)) {
            return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
        }

        return redirect()->back()->with('error', 'File not found.');
    }

    public function destroy($issueId, $attachmentId)
    {
        $attachment = IssueAttachment::where('issue_id', $issueId)->findOrFail($attachmentId);

        $issue = Issue::findOrFail($issueId);
        $this->logIssueActivity($issue, 'Deleted attachment', $attachment->file_name, null);

        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();

        return redirect()->back()->with('success', 'Attachment deleted.');
    }
}
