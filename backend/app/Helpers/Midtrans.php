<?php

namespace App\Helpers;

Class Midtrans
{
    public static function getSnapToken($params)
    {
        \Midtrans\Config::$serverKey = setting('midtrans_server_key');
        \Midtrans\Config::$clientKey = setting('midtrans_client_key');
        \Midtrans\Config::$isProduction = setting('midtrans_is_production', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        return \Midtrans\Snap::getSnapToken($params);
    }
}