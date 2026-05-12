<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VPController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ResetPasswordController;

Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        if ($role === 'president')     return redirect()->route('admin.index');
        if ($role === 'vicepresident') return redirect()->route('vp.dashboard');
        return redirect()->route('member.dashboard');
    }
    return redirect()->route('login');
});

Auth::routes(['verify' => false, 'confirm' => false, 'reset' => false]);

// GET logout fallback (prevents 419 when CSRF token expires)
Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout.get');

// Password reset with 6-digit code + alias for login view
Route::middleware('guest')->group(function () {
    // Alias used by login.blade.php "Mot de passe oublié ?" link
    Route::get('/password/reset',   [ResetPasswordController::class, 'index'])->name('password.request');
    Route::get('/forgot-password',  [ResetPasswordController::class, 'index'])->name('reset_password.index');
    Route::post('/forgot-password', [ResetPasswordController::class, 'sendCode'])->name('reset_password.send');
    Route::get('/verify-code',      [ResetPasswordController::class, 'showVerifyForm'])->name('reset_password.verify');
    Route::post('/verify-code',     [ResetPasswordController::class, 'verifyCode'])->name('reset_password.verify.post');
    Route::get('/reset-password',   [ResetPasswordController::class, 'showResetForm'])->name('reset_password.form');
    Route::post('/reset-password',  [ResetPasswordController::class, 'updatePassword'])->name('reset_password.update');
});

// President only
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/',                    [AdminController::class, 'index'])->name('admin.index');
    Route::get('/tasks',               [AdminController::class, 'tasks'])->name('admin.tasks');
    Route::get('/members',             [AdminController::class, 'members'])->name('admin.members');
    Route::get('/messages',            [AdminController::class, 'messages'])->name('admin.messages');
    Route::get('/profile',             [AdminController::class, 'profile'])->name('admin.profile');
    Route::put('/profile',             [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::put('/profile/password',    [AdminController::class, 'updatePassword'])->name('admin.profile.password');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.updateRole');
    Route::delete('/users/{user}',     [AdminController::class, 'deleteUser'])->name('admin.deleteUser');
    Route::post('/users',              [AdminController::class, 'storeUser'])->name('admin.storeUser');
});

// President + VP
Route::middleware(['auth', 'vp'])->group(function () {
    Route::post('messages/{message}/pin',                     [MessageController::class, 'pin'])->name('messages.pin');
    Route::delete('messages/{message}',                       [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('/vp',                                         [VPController::class, 'index'])->name('vp.dashboard');
    Route::get('tasks',                                       [TaskController::class, 'index'])->name('tasks.index');
    Route::post('tasks',                                      [TaskController::class, 'store'])->name('tasks.store');
    Route::get('tasks/{task}/edit',                           [TaskController::class, 'edit'])->name('tasks.edit');
    Route::put('tasks/{task}',                                [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('tasks/{task}',                             [TaskController::class, 'destroy'])->name('tasks.destroy');
});

// All authenticated users
Route::middleware(['auth'])->group(function () {
    // GET /logout fallback — prevents MethodNotAllowedHttpException if hit via URL
    Route::get('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    });

    Route::post('messages',       [MessageController::class, 'store'])->name('messages.store');
    Route::get('messages/poll',   [MessageController::class, 'poll'])->name('messages.poll');
    Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::get('/profile/edit', function () {
        return redirect()->route('member.profile');
    })->name('profile.edit');
});

// Member space
Route::middleware(['auth'])->prefix('member')->group(function () {
    Route::get('/',                 [MemberController::class, 'index'])->name('member.dashboard');
    Route::get('/messages',         [MemberController::class, 'messages'])->name('member.messages');
    Route::get('/tasks',            [MemberController::class, 'tasks'])->name('member.tasks');
    Route::get('/profile',          [MemberController::class, 'profile'])->name('member.profile');
    Route::put('/profile',          [MemberController::class, 'updateProfile'])->name('member.profile.update');
    Route::put('/profile/password', [MemberController::class, 'updatePassword'])->name('member.profile.password');
});
// VP specific pages
Route::get('/vp/messages',        [VPController::class, 'messages'])->name('vp.messages');
Route::get('/vp/tasks/received',  [VPController::class, 'tasksReceived'])->name('vp.tasks.received');
Route::get('/vp/tasks/assign',    [VPController::class, 'tasksAssign'])->name('vp.tasks.assign');
Route::get('/vp/profile',         [VPController::class, 'profile'])->name('vp.profile');
Route::put('/vp/profile',         [VPController::class, 'updateProfile'])->name('vp.profile.update');
Route::put('/vp/profile/password',[VPController::class, 'updatePassword'])->name('vp.profile.password');