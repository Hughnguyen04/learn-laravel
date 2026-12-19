<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckOld
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $age = $request->route('age', 0); // Lấy giá trị age từ route, mặc định là 0 nếu không có
        if ($age < 18) {
            return response('Bạn chưa đủ tuổi để truy cập trang này.', 403);
        }

        return $next($request);
    }
}
