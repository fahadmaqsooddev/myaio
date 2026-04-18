<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageHeader extends Model
{
    use HasFactory;

    protected $table = 'page_headers';

    protected $fillable = [
        'audit_id',
        'h1_count',
        'h2_count',
        'h3_count',
        'h4_count',
        'h5_count',
        'h6_count',
        'h1_content',
        'h2_content',
        'h3_content',
        'h4_content',
        'h5_content',
        'h6_content',
        'focus_keywords_found',
        'keyword',
        'status',
        'message',
    ];

    /**
     * Relationship to Audit or MetaTag (optional)
     */
    // public function audit()
    // {
    //     return $this->belongsTo(Audit::class, 'audit_id');
    // }

    /**
     * ✅ Helper: Check if headers are considered "good"
     */
    public function isGood(): bool
    {
        return strtolower($this->status) === 'good';
    }

    /**
     * ✅ Helper: Detect if multiple H1 tags cause a warning
     */
    public function isWarning(): bool
    {
        return $this->h1_count > 1;
    }

    /**
     * ✅ Get formatted summary message
     */
    public function summary(): string
    {
        if ($this->isGood()) {
            return 'No issues found.';
        }

        if ($this->isWarning()) {
            return 'Multiple H1 tags detected — only one H1 should exist.';
        }

        return $this->message ?? 'Add at least one H1 tag to your webpage.';
    }
}
