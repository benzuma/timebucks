<?php

namespace App\Models;

use App\Http\Controllers\WithdrawalTrackingController;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawTracking extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];
    protected $appends = ['stages_data'];

    protected $casts = ['countdown_date' => 'datetime', 'stages' => 'array', 'clearance_speed' => 'float'];


    public function getStagesDataAttribute()
    {


        $data['stages'] = [
            ['stage' => 1, 'percentage' => 0, 'speed' => 2],
            ['stage' => 2, 'percentage' => 0, 'speed' => 2],
            ['stage' => 3, 'percentage' => 0, 'speed' => 2],
            ['stage' => 4, 'percentage' => 0, 'speed' => 2],
        ];
        $stages = collect($this->stages)->sortBy('stage');
        $speedTime = $this->clearance_speed;
        $startingTime = Carbon::parse($this->countdown_date)->subHours($speedTime);

        $stages = $stages->map(function ($stage) use ($speedTime, &$startingTime) {
            $stageStart = $startingTime->copy(); // Clone to avoid modifying the original $startingTime
            $stage['startsAt'] = $stageStart; // Store the full Carbon object for startsAt
            $stageDurationInSeconds = $speedTime * $stage['speed'] * 60 * 60;
            $stageEnd = $startingTime->copy()->addSeconds($stageDurationInSeconds); // Calculate the end time
            $stage['endsAt'] = $stageEnd; // Store the full Carbon object for endsAt
            $startingTime = $stageEnd; // The end time of the current stage becomes the start time for the next stage
            $now = Carbon::now();  // Get the current time

            $stage['totalSeconds'] = (int) $stageStart->diffInSeconds($stageEnd);

            if ($stageEnd < $now) {
                $stage['completed'] = true;
                $stage['percentage'] = 100.00;
                $stage['remainingSeconds'] = 0;  // Stage is finished, no remaining time
            } elseif ($stageStart <= $now && $stageEnd >= $now) {
                $elapsedTime = $now->diffInSeconds($stageStart); // Time elapsed since the stage started
                $totalTime = $stageEnd->diffInSeconds($stageStart); // Total time for the stage
                $stage['completed'] = false;
                $stage['percentage'] = round(($elapsedTime / $totalTime) * 100, 2);
                $stage['remainingSeconds'] = (int) $now->diffInSeconds($stageEnd) - 1; // Prevent negative remaining time
            } else {
                // If the stage has not started yet
                $stage['completed'] = false;
                $stage['percentage'] = 0.00;
                $stage['remainingSeconds'] = (int) $now->diffInSeconds($stageEnd) - 1;  // Time remaining until it starts
            }

            return $stage;
        });

        $testData = [];
        foreach ($stages as $stage) {
            $data =  "Stage starts at: " . $stage['startsAt']->format('H:i T') . "\n" .
                "Stage ends at: " . $stage['endsAt']->format('H:i T') . "\n" .
                "Completed: " . ($stage['completed'] ? 'Yes' : 'No') . "\n" .
                "Percentage: " . $stage['percentage'] . "%\n" .
                "Remaining seconds: " . $stage['remainingSeconds'] . "\n\n";

            array_push($testData, $data);
        }

        foreach ($stages as $stage) {
            $data =  "Stage  starts at:  " . $stage['startsAt']->format('H:i T') . "\n" .
                "Stage ends at: " . $stage['endsAt']->format('H:i T') . "\n" .
                "Completed: " . ($stage['completed'] ? 'Yes' : 'No') . "\n" .
                "Seconds: " . ($stage['remainingSeconds'] ? 'Yes' : 'No') . "\n" .
                "Percentage: " . $stage['percentage'] . "%\n";

            array_push($testData, $data);
        }

        return $stages;
    }

    public function user()
    {
        return  $this->belongsTo(User::class);
    }
}
