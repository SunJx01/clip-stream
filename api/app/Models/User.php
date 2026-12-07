<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name','username','email','password','bio','avatar','is_verified','is_active'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_verified'=>'boolean','is_active'=>'boolean']; }

    public function videos(){ return $this->hasMany(Video::class); }
    public function comments(){ return $this->hasMany(Comment::class); }
    public function likes(){ return $this->hasMany(Like::class); }
    public function savedVideos(){ return $this->belongsToMany(Video::class,'saved_videos')->withTimestamps(); }
    public function followers(){ return $this->belongsToMany(self::class,'follows','following_id','follower_id')->withTimestamps(); }
    public function following(){ return $this->belongsToMany(self::class,'follows','follower_id','following_id')->withTimestamps(); }
}