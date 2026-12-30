<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function formatRupiah(float $amount)
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }


    //api response helper function
    protected function apiResponseOk($data = null, $message = '', $status = 200)
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
            'status' => true,
            'code' => $status
        ], $status);
    }

    protected function apiResponseError($message = '', $status = 400, $data = null)
    {
        return response()->json([
            'success' => false,
            'data' => $data,
            'message' => $message,
            'status' => false,
            'code' => $status
        ], $status);
    }

    protected function apiResponseNotFound($message = 'Not Found', $status = 404, $data = null)
    {
        return response()->json([
            'success' => false,
            'data' => $data,
            'message' => $message,
            'status' => false,
            'code' => $status
        ], $status);
    }

    protected function apiResponseUnauthorized($message = 'Unauthorized', $status = 401, $data = null)
    {
        return response()->json([
            'success' => false,
            'data' => $data,
            'message' => $message,
            'status' => false,
            'code' => $status
        ], $status);
    }
}
