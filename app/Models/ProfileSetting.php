<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'title',
        'tagline',
        'hero_bio',
        'about_description',
        'about_highlight',
        'avatar_path',
        'resume_path',
        'email',
        'phone',
        'github_url',
        'linkedin_url',
        'youtube_url',
        'footer_quote',
    ];

    /**
     * Get the accessible URL for the profile avatar / hero image.
     */
    public function getAvatarUrlAttribute(): string
    {
        if (empty($this->avatar_path)) {
            return asset('assets/images/hero-person-clean.png');
        }

        if (
            str_starts_with($this->avatar_path, 'http://') ||
            str_starts_with($this->avatar_path, 'https://')
        ) {
            return $this->avatar_path;
        }

        if ($this->avatar_path === 'assets/images/hero-person-clean.png') {
            return asset($this->avatar_path);
        }

        return asset('storage/' . ltrim($this->avatar_path, '/'));
    }

    /**
     * Get sanitized phone number suitable for WhatsApp links (e.g. 6282337370532).
     */
    public function getWhatsappNumberAttribute(): string
    {
        if (empty($this->phone)) {
            return '';
        }

        $number = preg_replace('/[^0-9]/', '', $this->phone);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        } elseif (str_starts_with($number, '8')) {
            $number = '62' . $number;
        }

        return $number;
    }

    /**
     * Get WhatsApp chat link.
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        $number = $this->whatsapp_number;
        return $number ? 'https://wa.me/' . $number : null;
    }

    /**
     * Get accessible resume download URL if present.
     */
    public function getResumeUrlAttribute(): ?string
    {
        if (empty($this->resume_path)) {
            return null;
        }

        if (str_starts_with($this->resume_path, 'http://') || str_starts_with($this->resume_path, 'https://')) {
            return $this->resume_path;
        }

        if (file_exists(public_path($this->resume_path))) {
            return asset($this->resume_path);
        }

        return asset('storage/' . $this->resume_path);
    }
}
