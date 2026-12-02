<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>['required','string','max:120'],
            'email'=>['required','string','lowercase','email','max:255','unique:users'],
            'password'=>['required','confirmed',Rules\Password::min(12)->mixedCase()->numbers()->symbols()],
        ]);
        $user = User::create($data + ['role'=>'customer','status'=>'active']);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }
}
