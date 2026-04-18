<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentRewriteAiSetting extends Model
{
    use HasFactory;

    protected $table = 'content_rewrite_ai_settings';

    protected $fillable = [
        'user_id',
        'tone_of_voice',
        'language',
        'point_of_view',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the setting.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get default settings for a user
     */
    public static function getDefaultSettings(): array
    {
        return [
            'tone_of_voice' => 'Professional',
            'language' => 'English (US)',
            'point_of_view' => 'First person',
        ];
    }

    /**
     * Get or create settings for a user
     */
    public static function getOrCreateForUser(int $userId): self
    {
        return static::firstOrCreate(
            ['user_id' => $userId],
            static::getDefaultSettings()
        );
    }
}
