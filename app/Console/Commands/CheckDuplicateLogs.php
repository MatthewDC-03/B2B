<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckDuplicateLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'audit:check-duplicates {--hours=24 : Hours to look back}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for duplicate audit log entries';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $hours = $this->option('hours');
        $since = now()->subHours($hours);

        $this->info("Checking for duplicate audit logs since {$since}...");
        $this->newLine();

        // Get all logs in the time period
        $logs = \App\Models\AdminAuditLog::where('created_at', '>=', $since)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($logs->isEmpty()) {
            $this->warn('No logs found in the specified time period.');
            return 0;
        }

        $this->info("Found {$logs->count()} total logs. Analyzing for duplicates...");
        $this->newLine();

        // Group logs by key attributes
        $grouped = $logs->groupBy(function ($log) {
            return sprintf(
                '%s|%s|%s|%s|%s|%s',
                $log->action,
                $log->actor_type,
                $log->admin_id ?? 'null',
                $log->user_id ?? 'null',
                $log->entity_type ?? 'null',
                $log->entity_id ?? 'null'
            );
        });

        // Find groups with duplicates within 5 seconds
        $duplicateGroups = $grouped->filter(function ($group) {
            if ($group->count() <= 1) {
                return false;
            }
            
            // Check if logs are within 5 seconds of each other
            $first = $group->first()->created_at;
            $last = $group->last()->created_at;
            $diffSeconds = $first->diffInSeconds($last);
            
            return $diffSeconds <= 5;
        });

        if ($duplicateGroups->isEmpty()) {
            $this->info('✅ No duplicate logs found!');
            return 0;
        }

        $this->error("❌ Found {$duplicateGroups->count()} potential duplicate groups:");
        $this->newLine();

        foreach ($duplicateGroups as $key => $group) {
            $parts = explode('|', $key);
            $first = $group->first();
            
            $this->warn("Duplicate Group ({$group->count()} logs):");
            $this->line("  Action: {$parts[0]}");
            $this->line("  Actor Type: {$parts[1]}");
            $this->line("  Admin ID: {$parts[2]}");
            $this->line("  User ID: {$parts[3]}");
            $this->line("  Entity: {$parts[4]} #{$parts[5]}");
            $this->line("  Time Range: {$group->last()->created_at} to {$group->first()->created_at}");
            
            $this->newLine();
            $this->line("  Detailed Comparison:");
            foreach ($group as $log) {
                $this->line("    Log #{$log->id} @ {$log->created_at}");
                $this->line("      Description: {$log->description}");
                $this->line("      IP: {$log->ip_address}");
                $this->line("      Old Values: " . json_encode($log->old_values));
                $this->line("      New Values: " . json_encode($log->new_values));
            }
            
            $this->newLine(2);
        }

        return 1;
    }
}
