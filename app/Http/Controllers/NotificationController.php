<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // ─── User-facing ──────────────────────────────────────────────────────────

    public function index()
    {
        $userId = Auth::id();

        $notifications = Notification::with(['issue'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $unreadCount = $notifications->where('is_read', 0)->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->update(['is_read' => 1]);

        return redirect()->back()->with('success', 'Notification marked as read.');
    }

    public function markAllRead()
    {
        Notification::where('user_id', Auth::id())
                    ->where('is_read', 0)
                    ->update(['is_read' => 1]);

        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function destroy($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->delete();

        return redirect()->route('notifications.index')->with('success', 'Notification deleted.');
    }

    // ─── Admin-facing ─────────────────────────────────────────────────────────

    /**
     * Show the admin notification management page (list + create form).
     */
    public function adminIndex()
    {
        $users       = User::orderBy('full_name')->get();
        $notications = Notification::with('user')
                        ->whereNull('issue_id')   // admin-created notifications
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('create-notifycation', compact('users', 'notications'));
    }

    /**
     * Store a new admin-created notification for one user or all users.
     */
    public function adminStore(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'message'           => 'required|string',
            'notification_type' => 'required|string|max:50',
            'recipient'         => 'required|in:specific,all',
            'user_id'           => 'required_if:recipient,specific|nullable|exists:users,user_id',
        ]);

        $now = now();

        if ($request->recipient === 'all') {
            $users = User::all();
            foreach ($users as $user) {
                Notification::create([
                    'user_id'           => $user->user_id,
                    'issue_id'          => null,
                    'title'             => $request->title,
                    'message'           => $request->message,
                    'notification_type' => $request->notification_type,
                    'is_read'           => 0,
                    'created_at'        => $now,
                ]);
            }
            $msg = 'Notification sent to all users.';
        } else {
            Notification::create([
                'user_id'           => $request->user_id,
                'issue_id'          => null,
                'title'             => $request->title,
                'message'           => $request->message,
                'notification_type' => $request->notification_type,
                'is_read'           => 0,
                'created_at'        => $now,
            ]);
            $msg = 'Notification sent successfully.';
        }

        return redirect()->route('admin.notifications.index')->with('success', $msg);
    }

    /**
     * Admin deletes any notification.
     */
    public function adminDestroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect()->route('admin.notifications.index')->with('success', 'Notification deleted.');
    }
}

