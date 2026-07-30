<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/', function () {
    return redirect()->route('articles.index');
});

Route::get('/products', [ProductController::class, 'index']);
Route::get('/students', [StudentController::class, 'index']);
Route::get('/profiles', [ProfileController::class, 'index']);
Route::get('/products/expensive', [ProductController::class, 'expensiveProducts']);
Route::resource('products', ProductController::class);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/students/report', [StudentController::class, 'reportCourses']);

// Route xác minh Email (verification.verify) & Đặt lại mật khẩu (password.reset) cho Bài 7
Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $user = \App\Models\User::findOrFail($id);
    $user->markEmailAsVerified();
    return redirect('/articles')->with('success', 'Xác minh Email thành công!');
})->middleware(['signed'])->name('verification.verify');

Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');

// Route test email verification & reset password cho Bài 7
Route::get('/test-email', function () {
    $user = Auth::user() ?? \App\Models\User::first() ?? \App\Models\User::factory()->create();
    $user->sendEmailVerificationNotification();
    Password::sendResetLink(['email' => $user->email]);
    return view('auth.test-email');
});

Route::post('/test-email/reset-password', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'password' => ['required', 'string', 'min:6', 'confirmed'],
    ], [
        'password.required'  => 'Vui lòng nhập mật khẩu mới.',
        'password.min'       => 'Mật khẩu mới phải có tối thiểu 6 ký tự.',
        'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
    ]);

    $user = Auth::user() ?? \App\Models\User::first();
    if ($user) {
        $user->update([
            'password' => bcrypt($request->password),
        ]);
    }

    return back()->with('success_password', '✅ Đã đổi và cập nhật mật khẩu mới thành công!');
});

// 1) Auth Routes (Đăng nhập / Đăng ký / Đăng xuất)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// 2) Ràng buộc quyền ở Route cho Articles bằng middleware can:
Route::middleware('auth')->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])
        ->name('articles.create')
        ->middleware('can:create,App\Models\Article');

    Route::post('/articles', [ArticleController::class, 'store'])
        ->name('articles.store')
        ->middleware('can:create,App\Models\Article');

    Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])
        ->name('articles.edit')
        ->middleware('can:update,article');

    Route::put('/articles/{article}', [ArticleController::class, 'update'])
        ->name('articles.update')
        ->middleware('can:update,article');

    Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])
        ->name('articles.destroy')
        ->middleware('can:delete,article');
});

// 3) Các route bài viết CÔNG KHAI (index, show)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

// 4) Khu vực quản trị (yêu cầu đăng nhập + quyền admin)
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::resource('articles', ArticleController::class)->names([
            'index'   => 'admin.articles.index',
            'create'  => 'admin.articles.create',
            'store'   => 'admin.articles.store',
            'show'    => 'admin.articles.show',
            'edit'    => 'admin.articles.edit',
            'update'  => 'admin.articles.update',
            'destroy' => 'admin.articles.destroy',
        ]);
    });

// 5) Cấu hình throttle (giới hạn tần suất)
Route::middleware(['throttle:60,1'])->group(function () {
    Route::get('/public-info', fn() => ['status' => 'ok']);
});