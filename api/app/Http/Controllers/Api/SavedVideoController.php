<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
class SavedVideoController extends Controller {
 public function store(Request $r,Video $video){ $r->user()->savedVideos()->syncWithoutDetaching([$video->id]); return response()->json(['saved'=>true]); }
 public function destroy(Request $r,Video $video){ $r->user()->savedVideos()->detach($video->id); return response()->json(['saved'=>false]); }
 public function index(Request $r){ return $r->user()->savedVideos()->with('user:id,name,username','category:id,name')->latest('saved_videos.created_at')->paginate(20); }
}