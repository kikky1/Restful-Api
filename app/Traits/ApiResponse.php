<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public string $message;
    public $data;

    const UNAUTHORIZED_STATUS_CODE = 401;
    const ERROR_STATUS_CODE = 400;
    const FAILED_VALIDATION_STATUS_CODE = 422;
    const SUCCESS_STATUS_CODE = 200;
    const SUCCESS_WITH_DATA_STATUS_CODE = 201;

    public function __construct($data, string $message = '')
    {
        $this->data      = $data; 
        $this->message   = $message; 
    }

    public function successResponse(int $statusCode = self::SUCCESS_STATUS_CODE): JsonResponse
    {
        return response()->json([
           'status'  => $statusCode,
           'message' => $this->message ?: 'Success Processing Request',
           'success' => true,
           'data'    => $this->data
        ], $statusCode);
    }

    public function errorResponse(int $statusCode = self::ERROR_STATUS_CODE): JsonResponse
    {
        return response()->json([
           'status'    => $statusCode,
           'message'   => $this->message ?: 'Error Processing Request',
           'success'   => false,
        ], $statusCode);
    }
    public function validationErrorResponse(int $statusCode = self::FAILED_VALIDATION_STATUS_CODE): JsonResponse
    {
        $firstErrorMessage = collect($this->data)->first();

        return response()->json([
           'status'    => $statusCode,
           'message'   => $this->message ?: $firstErrorMessage[0],
           'success'   => false,
           'error'     => $this->data
        ], $statusCode);
    }
    public function unAuthorizedResponse(int $statusCode = self::UNAUTHORIZED_STATUS_CODE): JsonResponse
    {
        return response()->json([
           'status'    => $statusCode,
           'message'   => $this->message ?: 'Unauthorized Access',
           'success'   => false,
        ], $statusCode);
    }

}
