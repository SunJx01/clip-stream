<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{Video,Like};
use Illuminate\Http\Request;
class LikeController extends Controller {
 public function store(Request $r,Video $video){ Like::firstOrCreate(['user_id'=>$r->user()->id,'video_id'=>$video->id],['created_at'=>now()]); $video->update(['likes_count'=>$video->likes()->count()]); return response()->json(['liked'=>true,'likes_count'=>$video->likes_count]); }
 public function destroy(Request $r,Video $video){ Like::where('user_id',$r->user()->id)->where('video_id',$video->id)->delete(); $video->update(['likes_count'=>$video->likes()->count()]); return response()->json(['liked'=>false,'likes_count'=>$video->likes_count]); }
 public function index(Video $video){ return $video->likes()->with('user:id,name,username,avatar')->latest()->paginate(30); }
}