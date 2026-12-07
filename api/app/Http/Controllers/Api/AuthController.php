<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $r) {
        $data=$r->validate(['name'=>'required|string|max:100','username'=>'required|string|max:50|alpha_dash|unique:users','email'=>'required|email|max:150|unique:users','password'=>'required|string|min:8|confirmed']);
        $user=User::create($data);
        return response()->json(['token'=>$user->createToken('clipstream-web')->plainTextToken,'user'=>$user],201);
    }
    public function login(Request $r) {
        $data=$r->validate(['email'=>'required|email','password'=>'required|string']);
        $user=User::where('email',$data['email'])->first();
        if(!$user || !Hash::check($data['password'],$user->password) || !$user->is_active) throw ValidationException::withMessages(['email'=>['The supplied credentials are invalid.']]);
        return response()->json(['token'=>$user->createToken('clipstream-web')->plainTextToken,'user'=>$user]);
    }
    public function me(Request $r){ return response()->json(['user'=>$r->user()]); }
    public function logout(Request $r){ $r->user()->currentAccessToken()?->delete(); return response()->json(['message'=>'Logged out']); }
    public function forgotPassword(Request $r){
        $r->validate(['email'=>'required|email']);
        $status=Password::sendResetLink($r->only('email'));
        return response()->json(['message'=>__($status)], $status===Password::RESET_LINK_SENT ? 200 : 422);
    }
    public function resetPassword(Request $r){
        $r->validate(['token'=>'required','email'=>'required|email','password'=>'required|min:8|confirmed']);
        $status=Password::reset($r->only('email','password','password_confirmation','token'), function($user,$password){$user->forceFill(['password'=>Hash::make($password)])->save();$user->tokens()->delete();});
        return response()->json(['message'=>__($status)], $status===Password::PASSWORD_RESET ? 200 : 422);
    }
}