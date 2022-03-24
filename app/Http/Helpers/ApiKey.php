<?php

namespace App\Http\Helpers;

class ApiKey {

    private const KEY_ALPHABET = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const SECRET_ALPHABET = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@$%&()=[]{}+-_.:,;*^<>?~';

    public static function generate_api_key($key_length) {
        $key = '';
        $key_alphabet_max = mb_strlen(self::KEY_ALPHABET, '8bit') - 1;
        for ($i = 0; $i < $key_length; ++$i) {
            $key .= self::KEY_ALPHABET[random_int(0, $key_alphabet_max)];
        }
        return $key;
    }

    public static function generate_api_secret($secret_length) {
        $secret = '';
        $secret_alphabet_max = mb_strlen(self::SECRET_ALPHABET, '8bit') - 1;
        for ($i = 0; $i < $secret_length; ++$i) {
            $secret .= self::SECRET_ALPHABET[random_int(0, $secret_alphabet_max)];
        }
        return $secret;
    }

}
