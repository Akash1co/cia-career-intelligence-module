<?php

namespace Cynaris\CareerIntelligence\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class GroqCareerService
{
    public function getMarketTrends(): array
    {
        return [
            [
                'role'        => 'Full Stack Developer',
                'demand'      => 'Very High (+28% YoY)',
                'avg_ctc'     => '6.5 - 14 LPA',
                'core_skills' => ['HTML5', 'CSS3', 'JavaScript', 'React', 'PHP', 'Laravel', 'Node.js', 'REST API', 'SQL', 'Git'],
            ],
            [
                'role'        => 'AI / LLM Application Engineer',
                'demand'      => 'Surging (+45% YoY)',
                'avg_ctc'     => '8.0 - 18 LPA',
                'core_skills' => ['Python', 'Prompt Engineering', 'RAG', 'Groq API', 'LangChain', 'REST API', 'Vector DB', 'Git'],
            ],
            [
                'role'        => 'Backend & Cloud Engineer',
                'demand'      => 'High (+22% YoY)',
                'avg_ctc'     => '7.0 - 15 LPA',
                'core_skills' => ['PHP', 'Laravel', 'Node.js', 'Docker', 'AWS', 'MySQL', 'Redis', 'CI/CD', 'System Design'],
            ],
            [
                'role'        => 'Data & Business Analyst',
                'demand'      => 'Steady (+19% YoY)',
                'avg_ctc'     => '5.5 - 11 LPA',
                'core_skills' => ['SQL', 'Python', 'Excel', 'Power BI', 'Statistics', 'Data Cleaning', 'ETL'],
            ],
        ];
    }

    public function analyzeProfile(string $resumeText, string $targetRole): array
    {
        $roles = collect($this->getMarketTrends())->keyBy('role');
        $requiredSkills = $roles->get($targetRole)['core_skills'] ?? ['Git', 'REST API', 'SQL', 'Problem Solving', 'System Design'];

        $apiKey = config('cia-career.groq_api_key');

        if (!empty($apiKey)) {
            try {
                $prompt = "Analyze this resume for the target role '{$targetRole}'. Required industry skills: "
                    . implode(', ', $requiredSkills)
                    . ". Return ONLY valid JSON with keys: "
                    . "match_score (integer 0-100), "
                    . "matched_skills (array of strings), "
                    . "missing_skills (array of strings), "
                    . "resume_feedback (array of 3 concise improvement points), "
                    . "career_roadmap (array of 4 objects with keys 'week' and 'action').\n\nResume:\n{$resumeText}";

                $response = Http::withToken($apiKey)
                    ->timeout(20)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model'           => config('cia-career.groq_model', 'llama-3.3-70b-versatile'),
                        'response_format' => ['type' => 'json_object'],
                        'temperature'     => 0.3,
                        'messages'        => [
                            ['role' => 'system', 'content' => 'You are an expert technical recruiter and career intelligence engine. Output strict JSON only.'],
                            ['role' => 'user', 'content' => $prompt],
                        ],
                    ]);

                if ($response->successful()) {
                    $content = $response->json('choices.0.message.content');
                    $decoded = json_decode($content, true);
                    if (is_array($decoded) && isset($decoded['match_score'])) {
                        $decoded['source'] = 'Groq AI (' . config('cia-career.groq_model') . ')';
                        return $decoded;
                    }
                }
            } catch (Throwable $e) {
            }
        }

        return $this->heuristicFallback($resumeText, $targetRole, $requiredSkills);
    }

    private function heuristicFallback(string $resumeText, string $targetRole, array $requiredSkills): array
    {
        $matched = [];
        $missing = [];

        foreach ($requiredSkills as $skill) {
            if (stripos($resumeText, $skill) !== false) {
                $matched[] = $skill;
            } else {
                $missing[] = $skill;
            }
        }

        $total = max(count($requiredSkills), 1);
        $score = (int) min(95, max(35, round((count($matched) / $total) * 100)));

        return [
            'source'          => 'CIA Local Intelligence Engine',
            'match_score'     => $score,
            'matched_skills'  => $matched,
            'missing_skills'  => $missing,
            'resume_feedback' => [
                "Quantify project outcomes with metrics (e.g., API latency reduction or test coverage) for {$targetRole}.",
                'Highlight deployment links, GitHub repositories, and architecture decisions prominently.',
                'Add dedicated keywords for missing core competencies: ' . implode(', ', array_slice($missing, 0, 3)) . '.',
            ],
            'career_roadmap'  => [
                ['week' => 'Week 1', 'action' => 'Master fundamentals of ' . ($missing[0] ?? 'System Architecture') . ' through official docs.'],
                ['week' => 'Week 2', 'action' => 'Build a mini-module integrating ' . ($missing[1] ?? 'REST APIs & Auth') . '.'],
                ['week' => 'Week 3', 'action' => 'Write automated unit/integration tests and containerize or deploy the project.'],
                ['week' => 'Week 4', 'action' => 'Update resume, publish GitHub case study, and practice mock technical interviews.'],
            ],
        ];
    }
}
