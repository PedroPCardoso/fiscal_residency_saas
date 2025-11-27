<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.openai.com/v1';
    protected string $model = 'gpt-4';

    public function __construct()
    {
        $this->apiKey = config('services.openai.api_key');
    }

    /**
     * Analyze questionnaire data and provide insights.
     */
    public function analyzeQuestionnaire(array $questionnaireData): ?string
    {
        try {
            $prompt = $this->buildQuestionnairePrompt($questionnaireData);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post($this->baseUrl . '/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Você é um especialista em planejamento de residência fiscal internacional para brasileiros. Analise os dados fornecidos e forneça insights valiosos sobre as melhores opções de países para mudança fiscal.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 1500,
            ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'];
            }

            Log::error('OpenAI API Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('OpenAI Service Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Generate personalized roadmap based on questionnaire and analysis.
     */
    public function generateRoadmap(array $questionnaireData, ?string $analysis = null): ?string
    {
        try {
            $prompt = $this->buildRoadmapPrompt($questionnaireData, $analysis);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post($this->baseUrl . '/chat/completions', [
                'model' => $this->model,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Você é um consultor especializado em planejamento de residência fiscal internacional. Crie um roadmap detalhado e acionável para ajudar brasileiros a mudarem sua residência fiscal para países com menor carga tributária.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.8,
                'max_tokens' => 2000,
            ]);

            if ($response->successful()) {
                return $response->json()['choices'][0]['message']['content'];
            }

            Log::error('OpenAI API Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('OpenAI Service Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Build prompt for questionnaire analysis.
     */
    private function buildQuestionnairePrompt(array $data): string
    {
        $prompt = "Analise o perfil do seguinte usuário que deseja mudar sua residência fiscal:\n\n";
        
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = implode(', ', $value);
            }
            $prompt .= ucfirst(str_replace('_', ' ', $key)) . ": " . $value . "\n";
        }
        
        $prompt .= "\nCom base nessas informações, forneça:\n";
        $prompt .= "1. Análise do perfil fiscal atual\n";
        $prompt .= "2. Top 3 países recomendados (considere Portugal, Dubai, Paraguai, e outros)\n";
        $prompt .= "3. Principais vantagens e desafios de cada país\n";
        $prompt .= "4. Estimativa de economia tributária anual\n";
        $prompt .= "5. Requisitos principais para mudança\n";
        
        return $prompt;
    }

    /**
     * Build prompt for roadmap generation.
     */
    private function buildRoadmapPrompt(array $data, ?string $analysis): string
    {
        $prompt = "Com base no perfil e análise do usuário, crie um roadmap detalhado para mudança de residência fiscal.\n\n";
        
        if ($analysis) {
            $prompt .= "Análise anterior:\n" . $analysis . "\n\n";
        }
        
        $prompt .= "Perfil do usuário:\n";
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $value = implode(', ', $value);
            }
            $prompt .= ucfirst(str_replace('_', ' ', $key)) . ": " . $value . "\n";
        }
        
        $prompt .= "\nCrie um roadmap estruturado incluindo:\n";
        $prompt .= "1. Fase de Preparação (0-3 meses)\n";
        $prompt .= "2. Fase de Implementação (3-6 meses)\n";
        $prompt .= "3. Fase de Transição (6-12 meses)\n";
        $prompt .= "4. Checklist de documentos necessários\n";
        $prompt .= "5. Custos estimados totais\n";
        $prompt .= "6. Prazos e deadlines importantes\n";
        $prompt .= "7. Recomendações de profissionais e serviços\n";
        
        return $prompt;
    }

    /**
     * Test OpenAI API connection.
     */
    public function testConnection(): bool
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->get($this->baseUrl . '/models');

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('OpenAI Connection Test Failed: ' . $e->getMessage());
            return false;
        }
    }
}
