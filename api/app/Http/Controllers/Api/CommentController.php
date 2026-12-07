<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{Video,Comment};
use Illuminate\Http\Request;
class CommentController extends Controller {
 public function index(Video $video){ return $video->comments()->with('user:id,name,username,avatar')->whereNull('parent_id')->latest()->paginate(30); }
 public function store(Request $r,Video $video){ $d=$r->validate(['body'=>'required_without:comment|string|max:2000','comment'=>'required_without:body|string|max:2000','parent_id'=>'nullable|exists:comments,id']); $c=$video->comments()->create(['user_id'=>$r->user()->id,'body'=>$d['body']??$d['comment'],'parent_id'=>$d['parent_id']??null]); $video->update(['comments_count'=>$video->comments()->count()]); return response()->json(['comment'=>$c->load('user:id,name,username')],201); }
 public function update(Request $r,Comment $comment){ abort_unless($comment->user_id===$r->user()->id,403); $d=$r->validate(['body'=>'required|string|max:2000']); $comment->update($d); return $comment->fresh()->load('user:id,name,username'); }
 public function destroy(Request $r,Comment $comment){ abort_unless($comment->user_id===$r->user()->id,403); $video=$comment->video; $comment->delete(); $video->update(['comments_count'=>$video->comments()->count()]); return response()->json(['message'=>'Comment deleted']); }
}