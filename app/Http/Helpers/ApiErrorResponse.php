<?php

namespace App\Http\Helpers;

class ApiErrorResponse {

    public static function getResponse($code, $message = null) {
        $httpCode = null;
        switch ($code) {
            case 1:
                $httpCode = 400;
                $message = 'Repeated Reference Id';
                break;
            case 2:
                $httpCode = 400;
                $message = 'Invalid product';
                break;
            case 3:
                $httpCode = 401;
                $message = 'Expired token';
                break;
            case 4:
                $httpCode = 400;
                $message = 'Product out of stock';
                break;
            case 5:
                $httpCode = 400;
                $message = 'Product not available';
                break;
            case 6:
                $httpCode = 401;
                $message = 'Invalid token or reference id';
                break;
            case 7:
                $httpCode = 400;
                $message = 'Request must contain X-Date and Authorization Headers';
                break;
            case 8:
                $httpCode = 400;
                $message = 'Invalid Authorization Header format';
                break;
            case 9:
                $httpCode = 401;
                $message = 'Invalid user';
                break;
            case 10:
                $httpCode = 401;
                $message = 'Unauthorized IP address';
                break;
            case 11:
                $httpCode = 400;
                $message = 'Invalid date format';
                break;
            case 12:
                $httpCode = 400;
                $message = 'Invalid X-Date';
                break;
            case 13:
                $httpCode = 400;
                break;
            case 14:
                $httpCode = 400;
                $message = 'Invalid signature';
                break;
            case 15:
                $httpCode = 400;
                $message = 'Checked product do not match';
                break;
            case 16:
                $httpCode = 400;
                $message = 'Checked quantity do not match';
                break;
            case 17:
                $httpCode = 500;
                $message = 'Product has no price set, contact Administrator';
                break;
            case 18:
                $httpCode = 400;
                $message = 'Merchant funds are not enough for transaction';
                break;
            case 19:
                $httpCode = 400;
                $message = 'Product not available for merchant';
                break;
            default:
                $httpCode = 500;
                $message = 'Unknown error';
                break;
        }

        return response([
            'code' => $code,
            'message' => $message
        ], $httpCode);

    }

}
