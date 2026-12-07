<?php
namespace App\Jobs;

use App\Models\{Video,VideoProcessingJob};
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessUploadedVideo implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public function __construct(public int $videoId, public int $processingJobId) {}
    public function handle(): void
    {
        $video=Video::findOrFail($this->videoId);
        $job=VideoProcessingJob::findOrFail($this->processingJobId);
        $job->update(['status'=>'processing','progress'=>10,'started_at'=>now()]);
        // Coursework starter: add FFmpeg transcoding/thumbnail generation here.
        // Keep original media in Blob Storage and create adaptive renditions in a production implementation.
        $job->update(['status'=>'completed','progress'=>100,'completed_at'=>now()]);
        $video->update(['status'=>'published','published_at'=>now()]);
    }
    public function failed(\Throwable $e): void
    {
        VideoProcessingJob::whereKey($this->processingJobId)->update(['status'=>'failed','error_message'=>$e->getMessage()]);
        Video::whereKey($this->videoId)->update(['status'=>'failed']);
    }
}