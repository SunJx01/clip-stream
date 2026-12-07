<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = ['user_id','category_id','caption','description','video_path','thumbnail_path','duration','file_size','visibility','status','views_count','likes_count','comments_count','published_at'];
    protected function casts(): array { return ['duration'=>'decimal:2','file_size'=>'integer','views_count'=>'integer','likes_count'=>'integer','comments_count'=>'integer','published_at'=>'datetime']; }
    protected $appends = ['video_url','thumbnail_url','is_liked','is_saved'];
    public function user(){ return $this->belongsTo(User::class); }
    public function category(){ return $this->belongsTo(Category::class); }
    public function comments(){ return $this->hasMany(Comment::class); }
    public function likes(){ return $this->hasMany(Like::class); }
    public function views(){ return $this->hasMany(VideoView::class); }
    public function processingJobs(){ return $this->hasMany(VideoProcessingJob::class); }
    public function getVideoUrlAttribute(){ return $this->video_path ? \Storage::disk(config('filesystems.default_media','public'))->url($this->video_path) : null; }
    public function getThumbnailUrlAttribute(){ return $this->thumbnail_path ? \Storage::disk(config('filesystems.default_media','public'))->url($this->thumbnail_path) : null; }
    public function getIsLikedAttribute(){ $u=auth('sanctum')->user(); return $u ? $this->likes()->where('user_id',$u->id)->exists() : false; }
    public function getIsSavedAttribute(){ $u=auth('sanctum')->user(); return $u ? $u->savedVideos()->where('videos.id',$this->id)->exists() : false; }
}