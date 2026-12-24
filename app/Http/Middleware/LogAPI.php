<?php

namespace App\Http\Middleware;

use App\Helpers\ApiFormatter;
use App\Models\LogModel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LogAPI
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = auth('api')->user();
        } catch (\Exception $e) {
            $user = null;
        }

        $log = LogModel::create([
            'user_id'     => $user?->id,
            'log_method'  => $request->method(),
            'log_url'     => $request->fullUrl(),
            'log_ip'      => $request->ip(),
            'log_request' => json_encode(ApiFormatter::filterSensitiveData($request->all())),
        ]);

        try {
            $response = $next($request);
            $log->update(['log_response' => $response->getContent()]);

            return $response;
        } catch (Throwable $e) {
            $error = ApiFormatter::createJson(500, 'Internal Server Error', $e->getMessage());
            $log->update(['log_response' => json_encode($error)]);

            return response()->json($error, 500);
        }
    }
}