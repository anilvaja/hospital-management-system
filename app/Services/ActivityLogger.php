<?php

namespace App\Services;

use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Log an activity record in the audit trail.
     */
    public static function log(string $description, $subject = null, ?array $properties = null, string $event = 'updated'): Activity
    {
        $activity = activity()
            ->causedBy(Auth::user())
            ->event($event);

        if ($subject) {
            $activity->performedOn($subject);
        }

        if ($properties) {
            $activity->withProperties($properties);
        }

        return $activity->log($description);
    }
}
