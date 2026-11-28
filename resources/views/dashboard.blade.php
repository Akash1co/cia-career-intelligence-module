<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CIA Career Intelligence Module</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
    <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-teal-400">Standalone Laravel Package</span>
                <h1 class="text-xl font-bold text-white">CIA Career Intelligence Module</h1>
            </div>
            <span class="text-xs bg-teal-500/10 text-teal-300 border border-teal-500/30 px-3 py-1 rounded-full">
                Groq AI Powered
            </span>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-8 space-y-8">
        <section>
            <h2 class="text-lg font-semibold text-white mb-4">1. Live Job Market Analysis</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($marketTrends as $trend)
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 hover:border-teal-500/50 transition">
                    <div class="text-sm font-bold text-teal-400">{{ $trend['role'] }}</div>
                    <div class="text-xs text-emerald-400 mt-1">{{ $trend['demand'] }}</div>
                    <div class="text-xs text-slate-400 mt-1">Avg CTC: <span class="text-slate-200 font-medium">{{ $trend['avg_ctc'] }}</span></div>
                    <div class="mt-3 flex flex-wrap gap-1">
                        @foreach(array_slice($trend['core_skills'], 0, 5) as $skill)
                            <span class="text-[11px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h2 class="text-lg font-semibold text-white">2. AI Resume Analyser & Skill Gap Checker</h2>
                <button type="button" onclick="fillSampleResume()" class="text-xs bg-slate-800 hover:bg-slate-700 text-teal-300 px-3 py-1.5 rounded-lg border border-slate-700">
                    Load Sample Resume
                </button>
            </div>

            <form method="POST" action="{{ route('cia-career.analyze') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm text-slate-300 mb-1">Target Job Role</label>
                    <select name="target_role" class="w-full md:w-1/2 bg-slate-950 border border-slate-700 rounded-lg px-3 py-2 text-sm text-white">
                        @foreach($marketTrends as $trend)
                            <option value="{{ $trend['role'] }}" @selected($selectedRole === $trend['role'])>{{ $trend['role'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-1">Paste Resume Content / Skills & Projects</label>
                    <textarea id="resume_text" name="resume_text" rows="5" required placeholder="Paste candidate resume summary, technical skills, and project experience..." class="w-full bg-slate-950 border border-slate-700 rounded-lg p-3 text-sm text-white">{{ old('resume_text', $resumeText) }}</textarea>
                </div>

                <button type="submit" class="bg-teal-600 hover:bg-teal-500 text-white font-semibold text-sm px-6 py-2.5 rounded-lg transition">
                    Run Groq Career Analysis ->
                </button>
            </form>
        </section>

        @if($analysis)
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-400">Engine: {{ $analysis['source'] ?? 'Groq AI' }}</span>
                </div>
                <div class="text-center py-4 bg-slate-950 rounded-xl border border-slate-800">
                    <div class="text-4xl font-extrabold text-teal-400">{{ $analysis['match_score'] }}%</div>
                    <div class="text-xs text-slate-400 mt-1">Role Readiness Score</div>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white mb-2">Resume Improvement Tips</h3>
                    <ul class="space-y-2 text-xs text-slate-300 list-disc pl-4">
                        @foreach($analysis['resume_feedback'] as $tip)
                            <li>{{ $tip }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="text-base font-semibold text-white">3. Skill Gap Breakdown</h3>
                <div>
                    <div class="text-xs font-medium text-emerald-400 mb-2">Matched Skills</div>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse($analysis['matched_skills'] as $skill)
                            <span class="text-xs bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 px-2.5 py-1 rounded-md">+ {{ $skill }}</span>
                        @empty
                            <span class="text-xs text-slate-500">No exact matches detected.</span>
                        @endforelse
                    </div>
                </div>
                <div>
                    <div class="text-xs font-medium text-rose-400 mb-2">Missing Skills (Action Required)</div>
                    <div class="flex flex-wrap gap-1.5">
                        @forelse($analysis['missing_skills'] as $skill)
                            <span class="text-xs bg-rose-500/15 text-rose-300 border border-rose-500/30 px-2.5 py-1 rounded-md">- {{ $skill }}</span>
                        @empty
                            <span class="text-xs text-emerald-400">Zero skill gaps!</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
                <h3 class="text-base font-semibold text-white">4. Groq 4-Week Career Roadmap</h3>
                <div class="space-y-3">
                    @foreach($analysis['career_roadmap'] as $step)
                    <div class="bg-slate-950 border border-slate-800 rounded-lg p-3">
                        <div class="text-xs font-bold text-teal-400">{{ $step['week'] }}</div>
                        <div class="text-xs text-slate-300 mt-1">{{ $step['action'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    </main>

    <script>
        function fillSampleResume() {
            document.getElementById('resume_text').value =
                "B.Tech Computer Science Engineering student with hands-on Full Stack Development internship experience. " +
                "Skills: HTML5, CSS3, JavaScript, PHP, Laravel, Node.js, REST API, SQL, Git. " +
                "Built an LMS backend with authentication, role-based access control, automated testing, and Swagger API documentation.";
        }
    </script>
</body>
</html>
