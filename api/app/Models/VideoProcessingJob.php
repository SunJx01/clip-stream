<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VideoProcessingJob extends Model { protected $fillable=['video_id','status','progress','error_message','started_at','completed_at']; protected function casts():array{return ['progress'=>'integer','started_at'=>'datetime','completed_at'=>'datetime'];} }