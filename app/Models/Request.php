<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Request extends Model
{
    use SoftDeletes;

    protected $fillable = ['request_id', 'user_id', 'title', 'short_description', 'description', 'attachments'];
    protected $appends = ['status_title', 'status_color', 'editable', 'all_attachments'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function getStatusColorAttribute()
    {
        if ($this->status === 'requested') return 'pink';
        elseif ($this->status === 'inprogress') return 'yellow';
        elseif ($this->status === 'hold') return 'black';
        elseif ($this->status === 'pending') return 'gray';
        elseif ($this->status === 'cancle') return 'red';
        elseif ($this->status === 'completed') return 'green';
        else return 'blue';
    }


    public function getEditableAttribute()
    {
        return (Carbon::parse($this->created_at)->diffInMinutes(Carbon::now()) < 5);
    }

    public function getStatusTitleAttribute()
    {
        return ucfirst(($this->status));
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'request_teams');
    }

    public function activity()
    {
        return $this->hasMany(RequestActivity::class)->withTrashed();
    }

    public function getAllAttachmentsAttribute()
    {
        $images = $this->activity()
            ->pluck('attachments')
            ->flatMap(function ($item) {
                return array_filter(explode(',', $item));
            })
            ->values()->map(function ($item) {
                return asset('storage/' . $item);
            })
            ->toArray();

        if (count($images) > 0) return $images;
        else return [asset('/storage/default-request.png')];
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
