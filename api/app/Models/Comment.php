<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Comment extends Model { use SoftDeletes; protected $fillable=['user_id','video_id','parent_id','body']; public function user(){return $this->belongsTo(User::class);} public function video(){return $this->belongsTo(Video::class);} public function parent(){return $this->belongsTo(self::class,'parent_id');} public function replies(){return $this->hasMany(self::class,'parent_id');} }