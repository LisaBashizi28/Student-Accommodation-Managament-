<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Command;

class CleanAuditLogs extends Command
{
    protected $signature = 'audit:clean {--days= : Delete logs older than X days}';
    protected $description = 'Clean up old audit logs';

    public function handle()
    {
        $days = $this->option('days') ?? config('audit.max_age_days', 365);
        
        if (!$days) {
            $this->info('Audit log cleanup disabled (max_age_days is null)');
            return;
        }

        $cutoffDate = now()->subDays($days);
        
        $count = AuditLog::where('created_at', '<', $cutoffDate)->delete();
        
        $this->info("Cleaned up {$count} audit logs older than {$days} days.");
        
        // Log this action
        activity()
            ->causedBy(auth()->user() ?? null)
            ->log("Cleaned {$count} audit logs older than {$days} days");
    }
}