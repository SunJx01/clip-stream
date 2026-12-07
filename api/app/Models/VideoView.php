<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class VideoView extends Model { const UPDATED_AT=null; protected $fillable=['video_id','user_id','session_id','watched_seconds','completed','viewed_at']; protected function casts():array{return ['watched_seconds'=>'decimal:2','completed'=>'boolean','viewed_at'=>'datetime'];} }