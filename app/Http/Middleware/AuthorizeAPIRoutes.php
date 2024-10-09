<?php

namespace App\Http\Middleware;

use App\Models\User;
use Carbon\Carbon;
use Closure;
use DateTime;
use Illuminate\Http\Request;
use App\Http\Helpers\ApiErrorResponse;
use App\Models\Merchant;
use Illuminate\Support\Facades\Log;

class AuthorizeAPIRoutes
{

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {

        try {
            $headerDate = $request->header('X-Date');
            $headerAuth = $request->header('Authorization');

            if (!$headerDate || !$headerAuth ) {
                return ApiErrorResponse::getResponse(7);
            }

            $str = explode(':', $headerAuth, 2);
            $api_key = $str[0] ?? null;
            $hmac = $str[1] ?? null;

            if (empty($hmac) || empty($api_key)) {
                return ApiErrorResponse::getResponse(8);
            }

            $merchant = Merchant::where('api_key', '=', $api_key)
                ->where('is_active', '=', true)
                ->first();

            if (!$merchant) {
                return ApiErrorResponse::getResponse(9);
            }

            $request_ips = [request()->ip()];
            $cloudfare_ip = $request->header('CF-Connecting-IP');
            if (!empty($cloudfare_ip)) {
                $request_ips[] = $cloudfare_ip;
            }
            $merchant_ip = $merchant->ip;
            if (!in_array($merchant_ip, $request_ips, true)) {
                return ApiErrorResponse::getResponse(10, json_encode($request_ips));
            }

            $valid = false;
            $valid = DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $headerDate);

            if (!$valid) {
                return ApiErrorResponse::getResponse(11);
            }

            $date = Carbon::parse($headerDate);
            $now = Carbon::now();

            if ($date > $now || $now->diffInMinutes($date) > 5) {
                return ApiErrorResponse::getResponse(12);
            }

            $hmac_content = $request->method() . $headerDate;
            if (!empty($request->getContent())) {
                $hmac_content .= $request->getContent();
            }

            $gen_hmac = hash_hmac('sha256', $hmac_content, $merchant->api_secret);

            if ($gen_hmac !== $hmac) {
                return ApiErrorResponse::getResponse(6);
            }

            $request->attributes->set('api_merchant', $merchant);

        } catch (\Exception $ex) {

            Log::error($ex->getMessage() . "\n" . $ex->getTraceAsString());
            return response('', 500);

        }

        return $next($request);

    }
}
