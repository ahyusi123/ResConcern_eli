<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class AuthController extends Controller {

    public function register(Request $request) {
        $data=$request->validate([
            'name'=>'required|string|max:120',
            'email'=>'required|email|max:255|unique:users,email',
            'password'=>'required|string|min:8|confirmed',
        ]);
        $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);
        return response()->json(['message'=>'Account created successfully.','user'=>$user],201);
    }
    public function login(Request $request) {
        $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
        $user=User::where('email',$data['email'])->first();
        if(!$user || !Hash::check($data['password'],$user->password)) return response()->json(['message'=>'Invalid email or password.'],422);
        return response()->json(['token'=>$user->createToken('resconcern-web')->plainTextToken,'user'=>$user]);
    }
    public function logout(Request $request){$request->user()->currentAccessToken()->delete();return response()->json(['message'=>'Logged out']);}
    public function me(Request $request){return response()->json($request->user());}
}
