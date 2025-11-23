<?php

namespace App\Actions\Fortify;

// use App\Http\Requests\LoginRequest;
// use App\Models\User;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Facades\Auth;

class LoginUser
{
    public function authenticate(array $input)
    {
        $request = app(LoginRequest::class);
        $request->merge($input);
        $request->validate();

        $user = User::where('email', $input['email'])->first();

        if (!$user || !Hash::check($input['password'], $user->password)) {
            session()->flash('login_error', '・ログイン情報が登録されていません');
            return null;
        }

        return $user;
    }
}
