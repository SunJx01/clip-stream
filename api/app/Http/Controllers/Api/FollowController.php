<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class FollowController extends Controller {
 public function store(Request $r,User $user){ abort_if($r->user()->id===$user->id,422,'You cannot follow yourself.'); $r->user()->following()->syncWithoutDetaching([$user->id]); return response()->json(['following'=>true]); }
 public function destroy(Request $r,User $user){ $r->user()->following()->detach($user->id); return response()->json(['following'=>false]); }
}