<?php

namespace Cynaris\CareerIntelligence\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GroqCareerService
{
    private const RADAR_AREAS = [
        'Frontend & UI',
        'Backend & APIs',
        'AI & Cloud',
        'Database & SQL',
        'DevOps & Testing',
    ];

    public function getMarketTrends(): array
    {
        return config('cia-career.market_trends', []);
    }

    public function getMarketInsights(): array
    {
        return config('cia-career.market_insights', []);
    }

    public function analyzeProfile(
        string $resumeText,
        string $targetRole,
        string $experienceLevel,
        string $companyTier,
        ?string $selectedModel
    ): array {
        $role = collect($this->getMarketTrends())->firstWhere('role', $targetRole);
        $requiredSkills = $role['core_skills'] ?? ['Git', 'REST APIs', 'SQL', 'Problem Solving', 'System Design'];
        $fallback = $this->heuristicFallback($resumeText, $targetRole, $experienceLevel, $companyTier, $requiredSkills);
        $apiKey = config('cia-career.groq_api_key');

        if (!is_string($apiKey) || trim($apiKey) === '') {
            return $fallback;
        }

        $models = array_values(array_unique(array_filter(array_merge(
            [$selectedModel ?: config('cia-career.groq_model', 'openai/gpt-oss-120b')],
            config('cia-career.groq_models', ['openai/gpt-oss-120b', 'llama-3.3-70b-versatile', 'llama-3.1-8b-instant'])
        ))));

        foreach ($models as $model) {
            try {
                $response = Http::withToken($apiKey)
                    ->timeout(30)
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => $model,
                        'response_format' => ['type' => 'json_object'],
                        'temperature' => 0.25,
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => 'You are an expert technical recruiter and India technology career coach. Return only one valid JSON object, with no markdown. Be evidence-based: do not claim resume accomplishments that are not present. Keep every requested array at its specified length.',
                            ],
                            [
                                'role' => 'user',
                                'content' => $this->buildPrompt($resumeText, $targetRole, $experienceLevel, $companyTier, $requiredSkills),
                            ],
                        ],
                    ]);

                if (!$response->successful()) {
                    Log::warning('CIA Career Groq request failed; trying the next model.', [
                        'model' => $model,
                        'status' => $response->status(),
                    ]);
                    continue;
                }

                $content = $response->json('choices.0.message.content');
                $decoded = is_string($content) ? json_decode($content, true) : null;

                if (!is_array($decoded)) {
                    Log::warning('CIA Career Groq returned invalid JSON; trying the next model.', ['model' => $model]);
                    continue;
                }

                return $this->normalizeAnalysis(
                    $decoded,
                    $fallback,
                    $requiredSkills,
                    'Groq AI · ' . $model
                );
            } catch (Throwable $exception) {
                Log::warning('CIA Career Groq request could not be completed; trying the next model.', [
                    'model' => $model,
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return $fallback;
    }

    private function buildPrompt(
        string $resumeText,
        string $targetRole,
        string $experienceLevel,
        string $companyTier,
        array $requiredSkills
    ): string {
        return implode("\n", [
            "Assess this candidate for the 2026 India role: {$targetRole}.",
            "Experience band: {$experienceLevel}. Target company tier: {$companyTier}.",
            'Required role skills: ' . implode(', ', $requiredSkills) . '.',
            'Return this exact JSON shape. Scores are integers from 0 to 100. Do not wrap the JSON in markdown.',
            json_encode([
                'match_score' => 0,
                'ats_score' => 0,
                'verdict' => 'Interview Ready | Strong Contender | Needs Upskilling',
                'estimated_ctc' => 'INR LPA range',
                'executive_summary' => 'A concise recruiter summary grounded in the resume.',
                'matched_skills' => ['skill'],
                'missing_skills' => ['skill'],
                'bonus_skills' => ['skill'],
                'skill_radar' => array_fill_keys(self::RADAR_AREAS, 0),
                'resume_feedback' => ['tip 1', 'tip 2', 'tip 3'],
                'bullet_upgrades' => [
                    ['before' => 'Original resume evidence or a concise placeholder', 'after' => 'Truthful quantified rewrite; never invent metrics'],
                    ['before' => 'Original resume evidence or a concise placeholder', 'after' => 'Truthful quantified rewrite; never invent metrics'],
                ],
                'career_roadmap' => [
                    ['week' => 'Week 1', 'focus' => 'Focus area', 'action' => 'Specific action', 'deliverable' => 'Concrete artifact'],
                    ['week' => 'Week 2', 'focus' => 'Focus area', 'action' => 'Specific action', 'deliverable' => 'Concrete artifact'],
                    ['week' => 'Week 3', 'focus' => 'Focus area', 'action' => 'Specific action', 'deliverable' => 'Concrete artifact'],
                    ['week' => 'Week 4', 'focus' => 'Focus area', 'action' => 'Specific action', 'deliverable' => 'Concrete artifact'],
                ],
                'interview_questions' => [
                    ['topic' => 'Missing skill', 'question' => 'Targeted interview question', 'hint' => 'Short answer hint'],
                    ['topic' => 'Missing skill', 'question' => 'Targeted interview question', 'hint' => 'Short answer hint'],
                    ['topic' => 'Missing skill', 'question' => 'Targeted interview question', 'hint' => 'Short answer hint'],
                ],
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
            'Resume:',
            $resumeText,
        ]);
    }

    private function normalizeAnalysis(array $analysis, array $fallback, array $requiredSkills, string $source): array
    {
        $analysis['source'] = $source;
        $analysis['match_score'] = $this->score($analysis['match_score'] ?? $fallback['match_score']);
        $analysis['ats_score'] = $this->score($analysis['ats_score'] ?? $fallback['ats_score']);
        $analysis['verdict'] = $this->stringValue($analysis['verdict'] ?? null, $fallback['verdict']);
        $analysis['estimated_ctc'] = $this->stringValue($analysis['estimated_ctc'] ?? null, $fallback['estimated_ctc']);
        $analysis['executive_summary'] = $this->stringValue($analysis['executive_summary'] ?? null, $fallback['executive_summary']);

        foreach (['matched_skills', 'missing_skills', 'bonus_skills'] as $key) {
            $analysis[$key] = $this->stringList($analysis[$key] ?? null, $fallback[$key]);
        }

        $analysis['resume_feedback'] = array_slice($this->stringList($analysis['resume_feedback'] ?? null, $fallback['resume_feedback']), 0, 3);
        if (count($analysis['resume_feedback']) < 3) {
            $analysis['resume_feedback'] = array_merge(
                $analysis['resume_feedback'],
                array_slice($fallback['resume_feedback'], count($analysis['resume_feedback']))
            );
        }

        $providedRadar = is_array($analysis['skill_radar'] ?? null) ? $analysis['skill_radar'] : [];
        $radar = [];
        foreach (self::RADAR_AREAS as $area) {
            $radar[$area] = $this->score($providedRadar[$area] ?? $fallback['skill_radar'][$area]);
        }
        $analysis['skill_radar'] = $radar;

        $analysis['bullet_upgrades'] = $this->objectList($analysis['bullet_upgrades'] ?? null, ['before', 'after'], $fallback['bullet_upgrades'], 2);
        $analysis['career_roadmap'] = $this->objectList($analysis['career_roadmap'] ?? null, ['week', 'focus', 'action', 'deliverable'], $fallback['career_roadmap'], 4);
        $analysis['interview_questions'] = $this->objectList($analysis['interview_questions'] ?? null, ['topic', 'question', 'hint'], $fallback['interview_questions'], 3);

        if ($analysis['matched_skills'] === [] && $analysis['missing_skills'] === []) {
            $analysis['missing_skills'] = $requiredSkills;
        }

        return $analysis;
    }

    private function heuristicFallback(
        string $resumeText,
        string $targetRole,
        string $experienceLevel,
        string $companyTier,
        array $requiredSkills
    ): array {
        $matched = [];
        $missing = [];

        foreach ($requiredSkills as $skill) {
            if ($this->containsSkill($resumeText, trim($skill))) {
                $matched[] = trim($skill);
            } else {
                $missing[] = trim($skill);
            }
        }

        $coverage = count($matched) / max(count($requiredSkills), 1);
        $score = (int) round(min(96, max(28, $coverage * 100)));
        $atsScore = (int) round(min(98, max(25, ($coverage * 75) + (strlen($resumeText) >= 500 ? 12 : 0) + (preg_match('/project|github|deploy|impact|%|increased|reduced/i', $resumeText) ? 13 : 0))));
        $bonusVocabulary = ['Leadership', 'Open-source contributions', 'Cloud deployment', 'Accessibility', 'System design'];
        $bonus = array_values(array_filter($bonusVocabulary, function ($skill) use ($resumeText) {
            return $this->containsSkill($resumeText, $skill);
        }));
        $verdict = $score >= 78 ? 'Interview Ready' : ($score >= 55 ? 'Strong Contender' : 'Needs Upskilling');
        $firstGap = $missing[0] ?? 'advanced role fundamentals';
        $secondGap = $missing[1] ?? 'production testing';
        $thirdGap = $missing[2] ?? 'system design';
        $radar = $this->buildRadar($matched, $requiredSkills);
        $roadmap = [
            ['week' => 'Week 1', 'focus' => $firstGap, 'action' => "Study {$firstGap} fundamentals and complete a guided hands-on exercise.", 'deliverable' => "A concise {$firstGap} lab with setup notes and screenshots."],
            ['week' => 'Week 2', 'focus' => $secondGap, 'action' => "Build a small feature that uses {$secondGap} in the context of {$targetRole}.", 'deliverable' => 'A working feature in a public, documented repository.'],
            ['week' => 'Week 3', 'focus' => 'Quality and deployment', 'action' => "Add tests, document trade-offs, and deploy the project using {$thirdGap} where relevant.", 'deliverable' => 'A deployed demo with test instructions and an architecture note.'],
            ['week' => 'Week 4', 'focus' => 'Interview and portfolio readiness', 'action' => 'Rewrite project bullets with verified outcomes and rehearse role-specific technical explanations.', 'deliverable' => 'A refreshed resume, portfolio link, and three recorded mock answers.'],
        ];
        $sample = trim(preg_split('/[\r\n]+/', $resumeText)[0] ?? '');
        if (preg_match('/^.{0,150}/us', $sample, $sampleMatch)) {
            $sample = $sampleMatch[0];
        } else {
            $sample = substr($sample, 0, 150);
        }
        $bulletBefore = $sample !== '' ? $sample : "Worked on a {$targetRole} project.";
        $questions = [
            ['topic' => $firstGap, 'question' => "How would you apply {$firstGap} to a real {$targetRole} project?", 'hint' => 'Explain the core concept, a practical implementation, and one trade-off.'],
            ['topic' => $secondGap, 'question' => "Describe how you would validate and troubleshoot a solution involving {$secondGap}.", 'hint' => 'Cover test strategy, failure signals, and how you would isolate the cause.'],
            ['topic' => $thirdGap, 'question' => "What design decision would you make when using {$thirdGap} at production scale?", 'hint' => 'Discuss constraints, reliability, security, and how you would measure success.'],
        ];

        return [
            'source' => 'CIA Local Intelligence Engine',
            'match_score' => $score,
            'ats_score' => $atsScore,
            'verdict' => $verdict,
            'estimated_ctc' => $this->estimateCtc($targetRole, $experienceLevel, $companyTier),
            'executive_summary' => sprintf(
                'Your resume demonstrates %d of %d listed core skills for %s. %s Prioritize evidence of shipped work and close the highest-impact gaps below.',
                count($matched),
                count($requiredSkills),
                $targetRole,
                $score >= 70 ? 'The profile is a credible shortlist candidate.' : 'The strongest improvement opportunity is focused, demonstrable practice.'
            ),
            'matched_skills' => $matched,
            'missing_skills' => $missing,
            'bonus_skills' => $bonus,
            'skill_radar' => $radar,
            'resume_feedback' => [
                "Add measurable outcomes to project bullets (for example response time, adoption, or test coverage), using only figures you can verify.",
                'Place the most relevant deployed project, repository, and your individual contribution near the top of the resume.',
                'Use the role’s exact terminology where accurate; prioritize these current gaps: ' . implode(', ', array_slice($missing, 0, 3)) . '.',
            ],
            'bullet_upgrades' => [
                ['before' => $bulletBefore, 'after' => "Built and documented a {$targetRole} project for [N users], improving [verified outcome] by [X%]; replace placeholders with measured results."],
                ['before' => 'Project work and technical responsibilities.', 'after' => 'Delivered a working feature using ' . implode(', ', array_slice($matched ?: $requiredSkills, 0, 3)) . ', covering [N test cases] and improving [verified metric] by [X%]; use confirmed figures only.'],
            ],
            'career_roadmap' => $roadmap,
            'interview_questions' => $questions,
        ];
    }

    private function buildRadar(array $matched, array $requiredSkills): array
    {
        $groups = [
            'Frontend & UI' => ['javascript', 'typescript', 'react', 'html', 'css', 'flutter', 'swift', 'kotlin', 'react native'],
            'Backend & APIs' => ['node', 'java', 'python', 'php', 'api', 'fastapi', 'laravel'],
            'AI & Cloud' => ['llm', 'ai', 'rag', 'aws', 'cloud', 'vector', 'langchain'],
            'Database & SQL' => ['sql', 'database', 'data modeling', 'dbt', 'warehouse', 'spark'],
            'DevOps & Testing' => ['docker', 'kubernetes', 'ci/cd', 'testing', 'test', 'terraform', 'linux', 'sast'],
        ];
        $radar = [];
        foreach ($groups as $area => $keywords) {
            $areaSkills = array_filter($requiredSkills, function ($skill) use ($keywords) {
                foreach ($keywords as $keyword) {
                    if (stripos($skill, $keyword) !== false) {
                        return true;
                    }
                }

                return false;
            });
            $areaMatched = array_intersect($areaSkills, $matched);
            $radar[$area] = count($areaSkills) > 0
                ? (int) round((count($areaMatched) / count($areaSkills)) * 100)
                : 45;
        }

        return $radar;
    }

    private function estimateCtc(string $targetRole, string $experienceLevel, string $companyTier): string
    {
        $role = collect($this->getMarketTrends())->firstWhere('role', $targetRole);
        $fresher = (float) ($role['fresher_num'] ?? 6.0);
        $mid = (float) ($role['mid_num'] ?? 16.0);
        $base = str_contains($experienceLevel, 'Mid-Level') ? $mid : (
            str_contains($experienceLevel, 'Junior') ? $fresher + (($mid - $fresher) * 0.4) : $fresher
        );
        $premium = str_contains($companyTier, 'GCC') ? 1.25 : (
            str_contains($companyTier, 'Product') ? 1.12 : (str_contains($companyTier, 'AI Startup') ? 1.08 : 1.0)
        );
        $lower = max(3.0, ($base * $premium) - ($experienceLevel === 'Fresher (0-1 Yr)' ? 1.0 : 2.0));
        $upper = ($base * $premium) + ($experienceLevel === 'Mid-Level Engineer (3-5 Yrs)' ? 4.0 : 2.0);

        return sprintf('₹%.1f–%.1f LPA', $lower, $upper);
    }

    private function score($value): int
    {
        return max(0, min(100, (int) round(is_numeric($value) ? (float) $value : 0)));
    }

    private function containsSkill(string $text, string $skill): bool
    {
        $pattern = str_replace(' ', '\s+', preg_quote($skill, '/'));

        return preg_match('/(?<![A-Za-z0-9])' . $pattern . '(?![A-Za-z0-9])/i', $text) === 1;
    }

    private function stringValue($value, string $fallback): string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : $fallback;
    }

    private function stringList($value, array $fallback): array
    {
        if (!is_array($value)) {
            return $fallback;
        }

        return array_values(array_filter($value, function ($item) {
            return is_string($item) && trim($item) !== '';
        }));
    }

    private function objectList($value, array $keys, array $fallback, int $count): array
    {
        if (!is_array($value)) {
            return $fallback;
        }

        $items = [];
        foreach (array_slice($value, 0, $count) as $item) {
            if (!is_array($item)) {
                continue;
            }

            $normalized = [];
            foreach ($keys as $key) {
                $normalized[$key] = $this->stringValue($item[$key] ?? null, '');
                if ($normalized[$key] === '') {
                    return $fallback;
                }
            }
            $items[] = $normalized;
        }

        return count($items) === $count ? $items : $fallback;
    }
}
