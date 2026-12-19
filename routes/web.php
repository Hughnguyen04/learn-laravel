<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return 'ok';
});

Route::get('/test/{age}', function () {
    return 'ok';
})->name('test-age')->middleware('check.age');

// Route::get('/trang-chu', [HomeController::class, 'index']);
// Route::get('/trang-chu1', [HomeController::class, 'index2']);
// Route::get('/trang-chu2', [HomeController::class, 'index3']);

//gom nhóm route chung controller HomeController
Route::controller(HomeController::class)->group(function () {
    Route::get('/trang-chu', 'index');
    Route::get('/trang-chu1', 'index2');
    Route::get('/trang-chu2', 'index3');
});


//admin/user
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/user', function () {
        return 'Route User - Admin';
    });
    Route::get('/dashboard', function () {
        return 'Route Dashboard - Admin';
    });
});

Route::match(['get', 'post'], '/tin-tuc', function (Request $request) {
    //kiểm trang phương thức post
    if ($request->isMethod('post')) {
        return 'Phương thức post đã xảy ra';
    }
    // mặc định hiển thị form là GET
    return view('tintuc');
});

// Route::get('/tin-tuc', function () {
//     return view('tintuc');
// });
// Route::post('/tin-tuc', function () {
//     return view('post-new');
// })->name('post-new');

Route::get('/user/{id}/{type}', function ($id, $type) {
    //lưu cái tên người dùng lên session
    // session(['name' => 'Huy']);

    return 'Người dùng có id là : ' . $id . 'type=' . $type;
});

//cập nhật lại tên người dùng

Route::put('/user', function (Request $request) {
    //lưu cái tên người dùng lên session_abort

    $newName = $request->input('fullname');
    session(['name' =>  $newName]);

    return 'Tên của bạn sau khi update: ' . session('name');
})->name('user-get');

Route::get('/thong-bao', function () {
    $so1 = app('ThongBaoHuy');
    $so2 = app('ThongBaoHuy');
    $so3 = app('ThongBaoHuy');
    return $so1->index() . '</br>' . $so2->index() . '</br>' . $so3->index();
});



//dùng Facade
Route::get('/cache-put-fa', function () {
    //lưu giá trị vào cache theo cách truyền thống
    Cache::put('name', 'Huy Facade', 10); //lưu giá trị vào cache trong 10 phút
    return 'Đã lưu giá trị vào cache thành công';
});

Route::get('/cache-get-fa', function () {
    //lấy giá trị từ cache theo cách truyền thống
    $value = Cache::get('name'); //lấy giá trị từ cache
    return 'Giá trị lấy được từ cache: ' . $value;
});
