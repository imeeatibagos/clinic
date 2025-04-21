<?php

namespace App\Observers;

use App\Models\PrenatalRecord;
use App\Services\AiAnalysisService;

class PrenatalRecordObserver
{
    public function updated(PrenatalRecord $record)
    {
        // Only trigger if BP reading changed and has value
        if ($record->isDirty('bp_reading') && !empty($record->bp_reading)) {
            
            try {
                $analysis = app(AiAnalysisService::class)->analyzeBloodPressure([
                    'current' => $record->bp_reading,
                    'previous' => $record->getOriginal('bp_reading')
                ]);

                $record->ai_insights()->updateOrCreate(
                    ['insight_type' => 'bp_analysis'],
                    [
                        'insight_text' => $analysis,
                        'analyzed_at' => now()
                    ]
                );

            } catch (\Exception $e) {
                \Log::error("AI Analysis Failed: " . $e->getMessage());
            }
        }
    }
}