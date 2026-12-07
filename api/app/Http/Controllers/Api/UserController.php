<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller {
 public function show(User $user){ return $user->only(['id','name','username','bio','avatar','is_verified','created_at']) + ['followers_count'=>$user->followers()->count(),'following_count'=>$user->following()->count()]; }
 public function updateProfile(Request $r){ $d=$r->validate(['name'=>'sometimes|string|max:100','username'=>'sometimes|string|max:50|alpha_dash|unique:users,username,'.$r->user()->id,'bio'=>'nullable|string|max:500','avatar'=>'nullable|image|max:5120']); if($r->hasFile('avatar')) $d['avatar']=$r->file('avatar')->store('avatars','public'); $r->user()->update($d); return response()->json(['user'=>$r->user()->fresh()]); }
 public function videos(User $user){ return $user->videos()->where('status','published')->where(function($q)use($user){$q->where('visibility','public')->orWhere(fn($x)=>$x->where('visibility','private')->where('user_id',auth('sanctum')->id()));})->with('user:id,name,username')->latest()->paginate(20); }
 public function followers(User $user){ return $user->followers()->select('users.id','name','username','avatar')->paginate(30); }
 public function following(User $user){ return $user->following()->select('users.id','name','username','avatar')->paginate(30); }
}