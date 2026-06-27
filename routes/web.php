<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Autho\LoginController;
use App\Http\Controllers\Autho\RegisterController;
use App\Http\Controllers\TestDbController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\MyTasksController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectMemberController;
use App\Http\Controllers\IssueCommentController;
use App\Http\Controllers\IssueAttachmentController;

// ─── Public routes ───────────────────────────────────────────────────────────

Route::get('/', function () {
    return view('welcome');
});

// Auth
Route::get('/login',     [LoginController::class, 'index'])->name('login');
Route::post('/login',    [LoginController::class, 'login']);
Route::post('/logout',   [LoginController::class, 'logout'])->name('logout');

Route::get('/register',  [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Debug / dev only
Route::get('/test-db',   [TestDbController::class, 'index']);

// ─── Protected routes (auth middleware) ──────────────────────────────────────

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Projects & members ───────────────────────────────────────────────────
    Route::resource('projects', ProjectController::class);

    // Project Members (nested under projects)
    Route::get(   'projects/{projectId}/members',                  [ProjectMemberController::class, 'index'])->name('project-members.index');
    Route::get(   'projects/{projectId}/members/create',           [ProjectMemberController::class, 'create'])->name('project-members.create');
    Route::post(  'projects/{projectId}/members',                  [ProjectMemberController::class, 'store'])->name('project-members.store');
    Route::get(   'projects/{projectId}/members/{memberId}/edit',  [ProjectMemberController::class, 'edit'])->name('project-members.edit');
    Route::put(   'projects/{projectId}/members/{memberId}',       [ProjectMemberController::class, 'update'])->name('project-members.update');
    Route::delete('projects/{projectId}/members/{memberId}',       [ProjectMemberController::class, 'destroy'])->name('project-members.destroy');

    // ── Issues ───────────────────────────────────────────────────────────────
    Route::resource('issues', IssueController::class);

    // Issue Comments (nested under issues)
    Route::post(  'issues/{issueId}/comments',                    [IssueCommentController::class, 'store'])->name('issue-comments.store');
    Route::get(   'issues/{issueId}/comments/{commentId}/edit',   [IssueCommentController::class, 'edit'])->name('issue-comments.edit');
    Route::put(   'issues/{issueId}/comments/{commentId}',        [IssueCommentController::class, 'update'])->name('issue-comments.update');
    Route::delete('issues/{issueId}/comments/{commentId}',        [IssueCommentController::class, 'destroy'])->name('issue-comments.destroy');

    // Issue Attachments (nested under issues)
    Route::post(  'issues/{issueId}/attachments',                      [IssueAttachmentController::class, 'store'])->name('issue-attachments.store');
    Route::get(   'issues/{issueId}/attachments/{attachmentId}/download', [IssueAttachmentController::class, 'download'])->name('issue-attachments.download');
    Route::delete('issues/{issueId}/attachments/{attachmentId}',       [IssueAttachmentController::class, 'destroy'])->name('issue-attachments.destroy');

    // ── My Tasks ─────────────────────────────────────────────────────────────
    Route::get( 'my-tasks',               [MyTasksController::class, 'index'])->name('my-tasks.index');
    Route::get( 'my-tasks/{id}',          [MyTasksController::class, 'show'])->name('my-tasks.show');
    Route::put( 'my-tasks/{id}/status',   [MyTasksController::class, 'updateStatus'])->name('my-tasks.updateStatus');

    // ── Notifications (user) ──────────────────────────────────────────────────
    Route::get(   'notifications',              [NotificationController::class, 'index'])->name('notifications.index');
    Route::post(  'notifications/mark-all-read',[NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::put(   'notifications/{id}/read',    [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::delete('notifications/{id}',         [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // ── Notifications (admin) ─────────────────────────────────────────────────
    Route::get(  'admin/notifications',         [NotificationController::class, 'adminIndex'])->name('admin.notifications.index');
    Route::post( 'admin/notifications',         [NotificationController::class, 'adminStore'])->name('admin.notifications.store');
    Route::delete('admin/notifications/{id}',   [NotificationController::class, 'adminDestroy'])->name('admin.notifications.destroy');

    // ── Reports ───────────────────────────────────────────────────────────────
    Route::resource('reports', ReportController::class)->except(['edit', 'update']);
    Route::get('reports/{id}/download', [ReportController::class, 'download'])->name('reports.download');

    // ── Users (admin) ─────────────────────────────────────────────────────────
    Route::resource('users', UserController::class);

});
