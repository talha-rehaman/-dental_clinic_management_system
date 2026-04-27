<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $guarded = [];

    // ── Relationships ──────────────────────────────────────────────

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function surgery()
    {
        return $this->belongsTo(Surgery::class);
    }

    // ── Helpers ────────────────────────────────────────────────────

    public function getSeverityColorAttribute(): string
    {
        return match($this->severity) {
            'critical' => '#dc2626',
            'high'     => '#ea580c',
            'medium'   => '#d97706',
            'low'      => '#16a34a',
            default    => '#6b7280',
        };
    }

    public function getSeverityBgAttribute(): string
    {
        return match($this->severity) {
            'critical' => '#fee2e2',
            'high'     => '#ffedd5',
            'medium'   => '#fef3c7',
            'low'      => '#dcfce7',
            default    => '#f3f4f6',
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            'incident'   => 'ri-alarm-warning-line',
            'near_miss'  => 'ri-alert-line',
            'issue'      => 'ri-error-warning-line',
            default      => 'ri-file-warning-line',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'incident'   => 'Incident',
            'near_miss'  => 'Near Miss',
            'issue'      => 'Issue',
            default      => 'Report',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'open'         => '#dc2626',
            'under_review' => '#d97706',
            'resolved'     => '#16a34a',
            default        => '#6b7280',
        };
    }
}
