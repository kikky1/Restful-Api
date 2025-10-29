<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Resources\RegisterResources;
use App\Http\Services\Auth\RegistrationService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Throwable;

class RegisterController extends Controller
{
    protected $registrationService;

    public function __construct(RegistrationService $registrationService)
    {
        $this->registrationService = $registrationService;
    }
    public function register(RegisterRequest $request)
    {
        try{
            $user =  $this->registrationService->store(first_name: $request->first_name, last_name: $request->last_name, other_name: $request->other_name, phone: $request->phone, email: $request->email, referral: $request->referral, password: $request->password);
                
            $desireOutput = new RegisterResources($user);

            return (new ApiResponse([
                'user' => $desireOutput
            ], 'User Account Created'))->successResponse();

        } catch (Throwable $e){

            return (new ApiResponse('', $e->getMessage()))->errorResponse();
        }
    
    }
}
