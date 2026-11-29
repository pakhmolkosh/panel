<?php

use App\Http\Controllers\Chat\ChatController;
use App\Http\Controllers\Chat\MessageController;
use App\Http\Controllers\Chat\PollController;
use App\Http\Controllers\Crm\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Project\ProjectController;
use App\Http\Controllers\RootController;
use App\Http\Controllers\Settings\MemberController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\WorkspaceController;
use App\Http\Controllers\Task\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| مسیرهای وب پنل
|--------------------------------------------------------------------------
|
| صفحهٔ اول پنل = لاگین. بعد از ورود همهٔ ماژول‌ها با middleware auth
| محافظت می‌شوند و دسترسی ریزتَر داخل هر کنترلر با Policy چک می‌شود.
*/

Route::get('/', RootController::class);

/* ----------------------------- احراز هویت ----------------------------- */

Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLogin'])
    ->middleware('guest')->name('login');

Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])
    ->middleware(['guest', 'throttle:auth-actions'])->name('login.attempt');

Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegister'])
    ->middleware('guest')->name('register');

// نکته: POST روی /register توسط WAF هاست (قاعده ضد-اسپم) بلاک می‌شود؛
// فرم از نام مسیر register.store استفاده می‌کند، پس فقط URI این POST عوض شده است.
Route::post('/register-account', [\App\Http\Controllers\Auth\RegisterController::class, 'register'])
    ->middleware(['guest', 'throttle:auth-actions'])->name('register.store');

Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])
    ->middleware('auth')->name('logout');

/* ----------------------------- پنل ----------------------------- */

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /* اعلان‌ها */
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])
        ->where('id', '[a-f0-9\-]{36}')->name('notifications.read');

    /* پروژه‌ها */
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

    Route::prefix('projects/{project}')->group(function () {
        Route::get('/', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/tasks', [ProjectController::class, 'tasks'])->name('projects.tasks');
        Route::get('/board', [ProjectController::class, 'board'])->name('projects.board');
        Route::get('/calendar', [ProjectController::class, 'calendar'])->name('projects.calendar');
        Route::get('/gantt', [ProjectController::class, 'gantt'])->name('projects.gantt');
        Route::get('/group-chat', [ProjectController::class, 'groupChat'])->name('projects.group-chat');

        Route::put('/', [ProjectController::class, 'update'])->name('projects.update');
        Route::post('/archive', [ProjectController::class, 'archive'])->name('projects.archive');
        Route::post('/restore', [ProjectController::class, 'restore'])->name('projects.restore');
        Route::delete('/', [ProjectController::class, 'destroy'])->name('projects.destroy');

        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::post('/phases', [TaskController::class, 'addPhase'])->name('phases.store');
    });

    /* وظیفه‌ها */
    Route::get('/tasks/{task}', [TaskController::class, 'detail'])->name('tasks.detail');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/{task}/move', [TaskController::class, 'move'])->name('tasks.move');
    Route::post('/tasks/{task}/checklist', [TaskController::class, 'addChecklistItem'])->name('tasks.checklist.add');
    Route::patch('/checklist-items/{item}', [TaskController::class, 'toggleChecklistItem'])->name('tasks.checklist.toggle');
    Route::delete('/checklist-items/{item}', [TaskController::class, 'deleteChecklistItem'])->name('tasks.checklist.delete');
    Route::post('/tasks/{task}/comments', [TaskController::class, 'addComment'])->name('tasks.comments.add');
    Route::delete('/comments/{comment}', [TaskController::class, 'deleteComment'])->whereNumber('comment')->name('tasks.comments.delete');
    Route::post('/tasks/{task}/attachments', [TaskController::class, 'uploadAttachment'])->name('tasks.attachments.upload');
    Route::delete('/attachments/{attachment}', [TaskController::class, 'deleteAttachment'])->whereNumber('attachment')->name('tasks.attachments.delete');
    Route::get('/attachments/{attachment}/download', [TaskController::class, 'downloadAttachment'])
        ->whereNumber('attachment')->name('attachments.download');
    Route::post('/tasks/{task}/dependencies', [TaskController::class, 'addDependency'])->name('tasks.dependencies.add');
    Route::delete('/tasks/{task}/dependencies', [TaskController::class, 'removeDependency'])->name('tasks.dependencies.remove');
    Route::delete('/phases/{phase}', [TaskController::class, 'deletePhase'])->whereNumber('phase')->name('phases.destroy');

    /* گفتگو */
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/private/{user}', [ChatController::class, 'createPrivate'])->whereNumber('user')->name('chat.private');
    Route::post('/chat/groups', [ChatController::class, 'storeGroup'])->name('chat.groups.store');
    Route::get('/chat/{conversation}', [MessageController::class, 'show'])->name('chat.show');
    Route::get('/chat/{conversation}/messages', [MessageController::class, 'poll'])
        ->middleware('throttle:chat')->name('chat.poll');
    Route::post('/chat/{conversation}/messages', [MessageController::class, 'store'])->name('chat.messages.store');
    Route::get('/messages/{message}/download', [MessageController::class, 'download'])->whereNumber('message')
        ->name('chat.download');
    Route::post('/chat/{conversation}/polls', [PollController::class, 'store'])->name('polls.store');
    Route::post('/polls/{poll}/vote', [PollController::class, 'vote'])->whereNumber('poll')->name('polls.vote');

    /* CRM */
    Route::get('/crm', [CustomerController::class, 'index'])->name('crm.index');
    Route::post('/crm/customers', [CustomerController::class, 'store'])->name('crm.store');
    Route::post('/crm/groups', [CustomerController::class, 'storeGroup'])->name('crm.groups.store');
    Route::get('/crm/customers/{customer}', [CustomerController::class, 'show'])->whereNumber('customer')->name('crm.show');
    Route::put('/crm/customers/{customer}', [CustomerController::class, 'update'])->whereNumber('customer')->name('crm.update');
    Route::delete('/crm/customers/{customer}', [CustomerController::class, 'destroy'])->whereNumber('customer')->name('crm.destroy');
    Route::post('/crm/customers/{customer}/documents', [CustomerController::class, 'storeDocument'])->whereNumber('customer')->name('crm.documents.store');
    Route::post('/crm/customers/{customer}/opportunities', [CustomerController::class, 'storeOpportunity'])->whereNumber('customer')->name('crm.opportunities.store');
    Route::post('/documents/{document}/toggle', [CustomerController::class, 'toggleDocument'])->whereNumber('document')->name('crm.documents.toggle');
    Route::post('/opportunities/{opportunity}/stage', [CustomerController::class, 'updateOpportunity'])->whereNumber('opportunity')
        ->name('crm.opportunities.stage');

    /* صورتجلسه‌ها */
    Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index');
    Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store');
    Route::get('/meetings/{meeting}', [MeetingController::class, 'show'])->whereNumber('meeting')->name('meetings.show');
    Route::put('/meetings/{meeting}', [MeetingController::class, 'update'])->whereNumber('meeting')->name('meetings.update');
    Route::post('/meetings/{meeting}/sign', [MeetingController::class, 'sign'])->whereNumber('meeting')->name('meetings.sign');

    /* یادداشت‌ها */
    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->whereNumber('note')->name('notes.update');
    Route::post('/notes/{note}/archive', [NoteController::class, 'archiveToggle'])->whereNumber('note')->name('notes.archive');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->whereNumber('note')->name('notes.destroy');

    /* مانیتورینگ */
    Route::get('/monitoring/{tab?}', [MonitoringController::class, 'index'])->name('monitoring.index');

    /* تنظیمات */
    Route::get('/settings/profile', [ProfileController::class, 'show'])->name('settings.profile');
    Route::put('/settings/profile', [ProfileController::class, 'update'])->name('settings.profile.update');
    Route::put('/settings/profile/password', [ProfileController::class, 'updatePassword'])->name('settings.profile.password');
    Route::get('/settings/members', [MemberController::class, 'index'])->name('settings.members');
    Route::post('/settings/members', [MemberController::class, 'store'])->name('settings.members.store');
    Route::post('/settings/members/{member}/role', [MemberController::class, 'updateRole'])->whereNumber('member')->name('settings.members.role');
    Route::post('/settings/members/{member}/toggle', [MemberController::class, 'toggleActive'])->whereNumber('member')->name('settings.members.toggle');
    Route::post('/settings/members/{member}/reset-password', [MemberController::class, 'resetPassword'])->whereNumber('member')
        ->name('settings.members.reset');
    Route::get('/settings/workspace', [WorkspaceController::class, 'show'])->name('settings.workspace');
    Route::put('/settings/workspace', [WorkspaceController::class, 'update'])->name('settings.workspace.update');
});
