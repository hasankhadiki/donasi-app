<?php

namespace App\Traits;

trait ApiResponse
{
    public function success($data = null, $message = '', $meta = null)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
            'meta'    => $meta,
            'errors'  => null
        ]);
    }

    public function error($message = '', $errors = null, $code = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data'    => null,
            'meta'    => null,
            'errors'  => $errors
        ], $code);
    }
}

