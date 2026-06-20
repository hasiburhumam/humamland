<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    use HasFactory;
    protected $table = 'general_settings';
    protected $fillable = [
        'id', 'title', 'logo', 'fav_icon', 'contact_number', 'contact_email', 'office_time', 'website_link', 'contact_address', 'facebook_url', 'instagram_url', 'linkedin_url', 'video_url', 'youtube_url', 'twitter_url', 'google_map', 'about_us', 'completed_projects', 'on_going_projects', 'upcoming_projects', 'units_hand_overed', 'created_at', 'updated_at'
    ];
}
