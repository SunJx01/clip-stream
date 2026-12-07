<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessUploadedVideo;
use App\Models\{Video,Category,VideoView,VideoProcessingJob};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    private function visible(){ return Video::with(['user:id,name,username,avatar','category:id,name'])->where('status','published')->where('visibility','public'); }
    public function index(Request $r){ return $this->visible()->latest('published_at')->paginate($r->integer('per_page',20)); }
    public function trending(){ return $this->visible()->orderByDesc('views_count')->paginate(20); }
    public function search(Request $r){ $q=trim((string)$r->query('q','')); return $this->visible()->when($q,fn($b)=>$b->where(fn($x)=>$x->where('caption','like',"%$q%")->orWhere('description','like',"%$q%")))->latest('published_at')->paginate(20); }
    public function show(Video $video){ abort_unless($video->status==='published' && ($video->visibility==='public' || auth('sanctum')->id()===$video->user_id),404); return $video->load('user:id,name,username,avatar','category:id,name'); }
    public function store(Request $r){
        $data=$r->validate(['video'=>'required|file|mimetypes:video/mp4,video/quicktime,video/webm|max:204800','caption'=>'nullable|string|max:150','description'=>'nullable|string','category'=>'nullable|string|max:80']);
        $category=$data['category']??'Lifestyle'; $cat=Category::firstOrCreate(['slug'=>str($category)->slug()],['name'=>$category]);
        $path=$r->file('video')->store('videos','public');
        $video=Video::create(['user_id'=>$r->user()->id,'category_id'=>$cat->id,'caption'=>$data['caption']??null,'description'=>$data['description']??null,'video_path'=>$path,'file_size'=>$r->file('video')->getSize(),'visibility'=>'public','status'=>'processing']);
        $job=VideoProcessingJob::create(['video_id'=>$video->id,'status'=>'pending','progress'=>0]);
        ProcessUploadedVideo::dispatch($video->id,$job->id);
        return response()->json(['message'=>'Video uploaded and queued for processing','video'=>$video,'processing_job'=>$job],202);
    }
    public function update(Request $r,Video $video){
        abort_unless($video->user_id===$r->user()->id,403);
        $data=$r->validate(['caption'=>'sometimes|nullable|string|max:150','description'=>'sometimes|nullable|string','visibility'=>'sometimes|in:public,followers,private','category_id'=>'sometimes|exists:categories,id']);
        $video->update($data); return $video->fresh()->load('user:id,name,username');
    }
    public function destroy(Request $r,Video $video){ abort_unless($video->user_id===$r->user()->id,403); $video->delete(); return response()->json(['message'=>'Video deleted']); }
    public function following(Request $r){ $ids=$r->user()->following()->pluck('users.id'); return $this->visible()->whereIn('user_id',$ids)->latest('published_at')->paginate(20); }
    public function recordView(Request $r,Video $video){
        VideoView::create(['video_id'=>$video->id,'user_id'=>$r->user()->id,'session_id'=>$r->session()->getId(),'watched_seconds'=>0,'completed'=>false,'viewed_at'=>now()]);
        $video->increment('views_count'); return response()->json(['views_count'=>$video->fresh()->views_count]);
    }
    public function process(Video $video){ abort_unless($video->user_id===auth()->id(),403); $job=VideoProcessingJob::create(['video_id'=>$video->id,'status'=>'pending']); ProcessUploadedVideo::dispatch($video->id,$job->id); return response()->json(['message'=>'Processing queued','job'=>$job],202); }
    public function processingStatus(Video $video){ abort_unless($video->user_id===auth('sanctum')->id() || $video->visibility==='public',403); return $video->processingJobs()->latest()->first() ?? response()->json(['status'=>$video->status]); }
    public function stream(Video $video){ abort_unless($video->status==='published' && $video->visibility==='public',404); return response()->json(['url'=>Storage::disk('public')->url($video->video_path)]); }
    public function thumbnail(Video $video){ abort_unless($video->status==='published' && $video->visibility==='public',404); return response()->json(['url'=>$video->thumbnail_url]); }
}