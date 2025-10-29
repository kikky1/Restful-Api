<?php

namespace App\Http\Services\Auth;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Throwable;

class RegistrationService {

public function store(string $first_name, string $last_name, string $phone, ?string $other_name = null, string $password, string $email, ?string $referral= null,)
{

    try{

        $input['first_name']        = $first_name;
        $input['last_name']         = $last_name;
        $input['other_name']        = $other_name;
        $input['phone']             = $phone;
        $input['email']             = $email;
        $input['referral']     = $phone;
        $input['password']          = Hash::make($password);
        $input['user_type']         = UserType::CUSTOMER->value;
        $input['status']            = UserStatus::ACTIVE->value;
      
        $input = array_filter($input);

        $user = User::create($input);

       //send otp here

       return $user;

    } catch (Throwable $e){
        throw $e;
    }
}

}
