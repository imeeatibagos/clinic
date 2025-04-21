<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class AiAnalysisService
{
    public function analyzeBloodPressure(array $data): string
    {
        $prompt = "As an obstetric AI assistant, analyze these blood pressure readings:\n"
                . "Current: {$data['current']}\n"
                . "Previous: {$data['previous']}\n\n"
                . "Format response as:\n"
                . "1. Classification\n2. Risk\n3. Action";

        try {
            $response = OpenAI::chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are an obstetric AI assistant'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'max_tokens' => 300,
                'temperature' => 0.2
            ]);
            
            return $response->choices[0]->message->content;
            
        } catch (\Exception $e) {
            return "Analysis failed: " . $e->getMessage();
        }
    }
}