<?php


namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;



class DeepseekAnalysisService
{
    public function analyzePrenatalVisit(array $data): array
    {
        $prompt = $this->buildPrompt($data);
        
        try {
            $response = Http::timeout(30)
                ->retry(2, 1000)
                ->withOptions([
                    'connect_timeout' => 10,  // Separate connection timeout
                    'verify' => false  // Only if you encounter SSL issues
                ])
                ->withHeaders([
                    'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
                    'HTTP-Referer' => config('app.url'),
                    'X-Title' => 'TBC'
                ])->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => 'deepseek/deepseek-r1:free',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Provide TWO responses: 
                            1. CLINICAL INSIGHTS: [detailed explanation]
                            2. JSON DATA: [structured output]
                            
                            JSON FORMAT:
                            {
                                "risk_assessment": {
                                    "preeclampsia": "low/medium/high",
                                    "anemia": "present/absent",
                                    "gestational_diabetes": "present/absent"
                                },
                                "ai_recommendations": ["string"],
                                "urgency_level": "low/medium/high"
                            }
                            
                            CLINICAL INSIGHTS:
                            - Use plain text only (no markdown asterisks)
                            - Include all critical findings
                            - Explain clinical rationale
                            - Suggest immediate actions
                            - Identify Dos and Donts
                            - Continue until analysis is complete'
                        ],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'max_tokens' => 1000,
                    'temperature' => 0.2
                ]);
    
            $responseData = $response->json();
            
            // Extract both JSON and insights
            $content = $responseData['choices'][0]['message']['content'];
            $insights = $this->extractClinicalInsights($content);
            
            // Parse JSON portion
            $jsonStart = strpos($content, '{');
            $jsonEnd = strrpos($content, '}');
            $jsonString = substr($content, $jsonStart, $jsonEnd - $jsonStart + 1);
            
            $result = json_decode($jsonString, true) ?? $this->fallbackAnalysis($data);
    
            return array_merge($result, [
                'clinical_insights' => $insights,
                'key_findings' => $this->identifyKeyFindings($data)
            ]);
    
        } catch (\Exception $e) {
            return $this->fallbackAnalysisWithInsights($data);
        }
    }
    
    private function fallbackAnalysis(array $data): array
{
    // Rule-based risk assessment
    $risks = [
        'preeclampsia' => ($data['systolic'] >= 140 || str_contains($data['urinalysis'], 'protein')) 
            ? 'high' 
            : 'low',
        'anemia' => ($data['hemoglobin_count'] < 11) ? 'present' : 'absent',
        'gestational_diabetes' => 'absent' // No glucose data in fallback
    ];

    // Generate recommendations
    $recommendations = [];
    
    if ($risks['preeclampsia'] === 'high') {
        $recommendations[] = 'Urgent blood pressure monitoring';
    }
    
    if ($risks['anemia'] === 'present') {
        $recommendations[] = ($data['hemoglobin_count'] < 7) 
            ? 'Consider blood transfusion' 
            : 'Iron supplementation';
    }

    // Determine urgency
    $urgency = 'medium';
    if ($data['systolic'] >= 160 || $data['hemoglobin_count'] < 7) {
        $urgency = 'high';
    } elseif ($data['systolic'] < 140 && $data['diastolic'] < 90) {
        $urgency = 'low';
    }

    return [
        'risk_assessment' => $risks,
        'ai_recommendations' => array_filter($recommendations),
        'urgency_level' => $urgency
    ];
}

    private function extractClinicalInsights(string $content): string
    {
        // Handle markdown headers and JSON markers
        $content = str_replace(['**  \n', '**JSON Response:**'], '', $content);
        
        // Extract everything before the first ```json or {
        if (preg_match('/(.*?)(?:```json|\{)/s', $content, $matches)) {
            $insights = trim($matches[1]);
            // Clean remaining markdown
            return preg_replace(['/\*\*/', '/```/'], '', $insights);
        }
        
        return trim($content) ?: 'No clinical insights available';
    }

    private function identifyKeyFindings(array $data): array
    {
        $findings = [];
        
        if ($data['hemoglobin_count'] < 7) {
            $findings[] = "Critical anemia (Hb {$data['hemoglobin_count']} g/dL)";
        }
        
        if ($data['diastolic'] >= 90 || str_contains($data['urinalysis'], 'protein')) {
            $findings[] = "Hypertension/proteinuria (BP {$data['systolic']}/{$data['diastolic']}, Urine: {$data['urinalysis']})";
        }
        
        return $findings ?: ['No critical findings detected'];
    }
    
    private function fallbackAnalysisWithInsights(array $data): array
    {
        $analysis = $this->fallbackAnalysis($data);
        
        return array_merge($analysis, [
            'clinical_insights' => $this->generateFallbackInsights($data),
            'key_findings' => $this->identifyKeyFindings($data)
        ]);
    }
    
    private function generateFallbackInsights(array $data): string
    {
        $insights = [];
        
        if ($data['hemoglobin_count'] < 11) {
            $severity = $data['hemoglobin_count'] < 7 ? 'severely' : 'mildly';
            $insights[] = "Patient has {$severity} low hemoglobin ({$data['hemoglobin_count']} g/dL) indicating anemia.";
        }
        
        if ($data['diastolic'] >= 90) {
            $insights[] = "Elevated diastolic BP ({$data['diastolic']} mmHg) noted.";
        }
        
        if (str_contains($data['urinalysis'], 'protein')) {
            $insights[] = "Proteinuria detected in urinalysis.";
        }
        
        return $insights 
            ? implode(' ', $insights) . " Requires clinical correlation."
            : "No abnormal findings detected in basic analysis.";
    }

    private function buildPrompt(array $data): string
{
    // Critical value detection
    $criticalAlerts = [];
    
    if ($data['hemoglobin_count'] < 7) {
        $criticalAlerts[] = "CRITICAL: Hemoglobin {$data['hemoglobin_count']} g/dL (Severe anemia)";
    }
    
    if ($data['diastolic'] >= 100) {
        $criticalAlerts[] = "CRITICAL: Diastolic BP {$data['diastolic']} mmHg";
    }

    $alertSection = !empty($criticalAlerts) 
        ? "!! ALERT !!\n" . implode("\n", $criticalAlerts) . "\n\n"
        : '';

    return <<<PROMPT
    {$alertSection}Analyze this prenatal visit for a {$data['age']}-year-old patient:
    
    Clinical Data:
    - Gestation: {$data['gestation_weeks']} weeks
    - Blood Pressure: {$data['systolic']}/{$data['diastolic']} mmHg
    - Hemoglobin: {$data['hemoglobin_count']} g/dL
    - Urinalysis: {$data['urinalysis']}
    - Weight: {$data['weight']} kg
    
    Required Analysis:
    1. Assess risks (preeclampsia/anemia/gestational diabetes)
    2. Generate clinical recommendations
    3. Identify Do's and Don'ts
    4. Determine urgency level
    5. Explain your clinical reasoning
    PROMPT;
}
}