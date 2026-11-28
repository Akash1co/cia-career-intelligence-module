<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="dark">
    <title>CIA Career Intelligence | Career & Placement Suite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        if (window.pdfjsLib) {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }
    </script>
    <script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
                    colors: { ink: '#080d18', panel: '#101827', line: '#243146', mint: '#55e6bd' }
                }
            }
        };
    </script>
    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
        body { font-family: Inter, sans-serif; background: #080d18; }
        .grid-glow { background-image: radial-gradient(circle at 50% -20%, rgba(52, 211, 153, .13), transparent 40%), linear-gradient(rgba(148,163,184,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,.035) 1px, transparent 1px); background-size: auto, 40px 40px, 40px 40px; }
        .mono { font-family: 'JetBrains Mono', monospace; }
        #resume-dropzone.dropzone-active { border-color: #55e6bd; background-color: rgba(85, 230, 189, .05); }
        #fileStatus.upload-status-idle { border-color: #243146; color: #94a3b8; }
        #fileStatus.upload-status-working { border-color: rgba(245, 158, 11, .3); color: #fde68a; }
        #fileStatus.upload-status-success { border-color: rgba(16, 185, 129, .3); color: #a7f3d0; }
        #fileStatus.upload-status-error { border-color: rgba(244, 63, 94, .3); color: #fecdd3; }
        #fileStatusDot { background-color: #64748b; }
        #fileStatus.upload-status-working #fileStatusDot { background-color: #fbbf24; }
        #fileStatus.upload-status-success #fileStatusDot { background-color: #34d399; }
        #fileStatus.upload-status-error #fileStatusDot { background-color: #fb7185; }
        @media print {
            body { background: white !important; color: #111827 !important; }
            header, #market, #analyzer, .no-print, footer { display: none !important; }
            main { max-width: none !important; padding: 0 !important; }
            #report { display: block !important; border: 0 !important; background: white !important; }
            #report .print-card { background: white !important; border-color: #d1d5db !important; color: #111827 !important; break-inside: avoid; }
            #report h2, #report h3, #report p, #report li, #report span, #report summary { color: #111827 !important; }
            #report .text-slate-400, #report .text-slate-300, #report .text-slate-200 { color: #374151 !important; }
            canvas { max-height: 260px !important; }
        }
    </style>
</head>
<body class="min-h-screen text-slate-100 antialiased">
    <header class="no-print sticky top-0 z-30 border-b border-line/80 bg-ink/90 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-3.5 lg:px-8" aria-label="Main navigation">
            <a href="{{ route('cia-career.index') }}" class="flex min-w-0 items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-mint/30 bg-mint/10 text-sm font-extrabold text-mint">CIA</span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold tracking-tight text-white">Career Intelligence</span>
                    <span class="mono block text-[10px] tracking-wide text-slate-500">PLACEMENT INTELLIGENCE SUITE</span>
                </span>
            </a>
            <div class="hidden items-center gap-6 text-xs font-medium text-slate-400 md:flex">
                <a class="transition hover:text-mint" href="#market">Market intelligence</a>
                <a class="transition hover:text-mint" href="#analyzer">Resume analyser</a>
                @if($analysis)<a class="transition hover:text-mint" href="#report">Diagnostic report</a>@endif
            </div>
            <div class="flex items-center gap-2 rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1.5 text-[11px] font-semibold text-emerald-300">
                <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span></span>
                {{ config('cia-career.groq_api_key') ? 'AI + local fallback ready' : 'Local engine ready' }}
            </div>
        </nav>
    </header>

    <main class="grid-glow mx-auto max-w-7xl space-y-12 px-5 py-9 lg:px-8 lg:py-12">
        <section aria-labelledby="pulse-heading">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="mono mb-2 text-[10px] font-semibold uppercase tracking-[.2em] text-mint">India technology talent · 2026 outlook</p>
                    <h1 id="pulse-heading" class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Hiring pulse, at a glance.</h1>
                </div>
                <span class="mono rounded-lg border border-line bg-panel/70 px-3 py-2 text-[10px] text-slate-400">MARKET SIGNALS / INDIA</span>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach($marketInsights as $insight)
                    <article class="rounded-2xl border border-line bg-panel/85 p-5 shadow-lg shadow-black/10">
                        <p class="text-xs font-medium text-slate-400">{{ $insight['label'] }}</p>
                        <p class="mt-2 text-2xl font-extrabold tracking-tight text-white">{{ $insight['value'] }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $insight['detail'] }}</p>
                    </article>
                @endforeach
            </div>
            <p class="mt-3 text-[10px] text-slate-600">Market figures are directional estimates for career planning and should be validated against current employer and compensation data.</p>
        </section>

        <section id="market" aria-labelledby="market-heading" class="scroll-mt-24">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="mono mb-2 text-[10px] font-semibold uppercase tracking-[.2em] text-mint">01 / Job market intelligence</p>
                    <h2 id="market-heading" class="text-xl font-bold tracking-tight text-white sm:text-2xl">Roles with momentum</h2>
                </div>
                <p class="text-xs text-slate-500">Select any role to analyse your fit <span class="text-mint">↘</span></p>
            </div>
            <div class="grid gap-4 lg:grid-cols-[1.15fr_.85fr]">
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($marketTrends as $trend)
                        <button type="button" class="role-card group rounded-2xl border border-line bg-panel/80 p-4 text-left transition duration-200 hover:-translate-y-0.5 hover:border-mint/50 hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-mint/60" data-role="{{ $trend['role'] }}">
                            <span class="flex items-center justify-between gap-2">
                                <span class="mono text-[9px] uppercase tracking-widest text-slate-500">{{ $trend['category'] }}</span>
                                <span class="rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2 py-1 text-[9px] font-bold text-emerald-300">{{ $trend['demand'] }}</span>
                            </span>
                            <span class="mt-3 block min-h-10 text-sm font-bold leading-snug text-white group-hover:text-mint">{{ $trend['role'] }}</span>
                            <span class="mt-3 grid grid-cols-2 gap-2 border-t border-line/80 pt-3">
                                <span><span class="block text-[9px] uppercase tracking-wider text-slate-500">Fresher</span><span class="mono mt-1 block text-xs font-semibold text-slate-200">{{ $trend['fresher_ctc'] }}</span></span>
                                <span><span class="block text-[9px] uppercase tracking-wider text-slate-500">Mid-level</span><span class="mono mt-1 block text-xs font-semibold text-slate-200">{{ $trend['mid_ctc'] }}</span></span>
                            </span>
                            <span class="mt-3 block text-[10px] text-slate-500">GCC premium <span class="font-semibold text-violet-300">{{ $trend['gcc_premium'] }}</span></span>
                            <span class="mt-2 block text-[9px] text-slate-500">Hubs: <span class="text-slate-400">{{ implode(' · ', $trend['top_hubs']) }}</span></span>
                            <span class="mt-2 flex flex-wrap gap-1">
                                @foreach(array_slice($trend['core_skills'], 0, 4) as $skill)
                                    <span class="rounded bg-slate-800 px-1.5 py-1 text-[9px] text-slate-400">{{ trim($skill) }}</span>
                                @endforeach
                            </span>
                        </button>
                    @endforeach
                </div>
                <article class="rounded-2xl border border-line bg-panel/85 p-5">
                    <div class="mb-4 flex items-start justify-between gap-4">
                        <div>
                            <p class="mono text-[9px] uppercase tracking-[.18em] text-slate-500">Compensation benchmark</p>
                            <h3 class="mt-1 text-sm font-bold text-white">Fresher vs mid-level CTC</h3>
                        </div>
                        <span class="mono text-[9px] text-slate-500">INR / LPA</span>
                    </div>
                    <div class="relative h-[330px]"><canvas id="marketChart" aria-label="Grouped comparison of fresher and mid-level CTC by role"></canvas></div>
                </article>
            </div>
        </section>

        <section id="analyzer" class="scroll-mt-24 rounded-3xl border border-line bg-panel/90 p-5 shadow-2xl shadow-black/20 sm:p-7">
            <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="mono mb-2 text-[10px] font-semibold uppercase tracking-[.2em] text-mint">02 / AI resume analyser</p>
                    <h2 class="text-xl font-bold text-white sm:text-2xl">Turn your experience into a clear next move.</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-400">Compare your resume with role-specific skills, get an ATS review, and leave with a practical four-week plan.</p>
                </div>
                <span class="rounded-lg border border-line bg-ink px-3 py-2 text-[10px] text-slate-400"><span class="text-mint">●</span> No local resume storage</span>
            </div>

            <div class="no-print mb-5 flex flex-wrap items-center gap-2">
                <span class="mr-1 text-[11px] font-semibold text-slate-500">QUICK START</span>
                <button type="button" class="sample-btn rounded-lg border border-line bg-ink px-3 py-2 text-xs font-medium text-slate-300 transition hover:border-mint/40 hover:text-mint" data-sample="full-stack">Full Stack Intern</button>
                <button type="button" class="sample-btn rounded-lg border border-line bg-ink px-3 py-2 text-xs font-medium text-slate-300 transition hover:border-mint/40 hover:text-mint" data-sample="ai-python">AI / Python Builder</button>
                <button type="button" class="sample-btn rounded-lg border border-line bg-ink px-3 py-2 text-xs font-medium text-slate-300 transition hover:border-mint/40 hover:text-mint" data-sample="basic">Basic Fresher</button>
                <button id="clear-resume" type="button" class="ml-auto rounded-lg px-3 py-2 text-xs font-medium text-slate-500 transition hover:text-rose-300">Clear</button>
            </div>

            <form id="analyzeForm" method="POST" action="{{ route('cia-career.analyze') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="uploaded_format" id="uploaded_format" value="{{ old('uploaded_format', $uploadedFormat ?? 'Direct Text') }}">
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <label class="block text-xs font-semibold text-slate-300">Target Job Role
                        <select id="target-role" name="target_role" required class="mt-2 w-full rounded-xl border border-line bg-ink px-3 py-3 text-xs text-white outline-none transition focus:border-mint">
                            @foreach($marketTrends as $trend)
                                <option value="{{ $trend['role'] }}" @selected($selectedRole === $trend['role'])>{{ $trend['role'] }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-xs font-semibold text-slate-300">Experience Band
                        <select name="experience_level" required class="mt-2 w-full rounded-xl border border-line bg-ink px-3 py-3 text-xs text-white outline-none transition focus:border-mint">
                            @foreach(['Fresher (0-1 Yr)', 'Junior Developer (1-3 Yrs)', 'Mid-Level Engineer (3-5 Yrs)'] as $level)
                                <option value="{{ $level }}" @selected($experienceLevel === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-xs font-semibold text-slate-300">Target Company Tier
                        <select name="company_tier" required class="mt-2 w-full rounded-xl border border-line bg-ink px-3 py-3 text-xs text-white outline-none transition focus:border-mint">
                            @foreach(['Product Company / Unicorn', 'Global Capability Centre (GCC)', 'IT Services & Consulting', 'Early-Stage AI Startup'] as $tier)
                                <option value="{{ $tier }}" @selected($companyTier === $tier)>{{ $tier }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-xs font-semibold text-slate-300">Groq Model
                        <select name="groq_model" required class="mt-2 w-full rounded-xl border border-line bg-ink px-3 py-3 text-xs text-white outline-none transition focus:border-mint">
                            @foreach(config('cia-career.groq_models', ['openai/gpt-oss-120b', 'llama-3.3-70b-versatile', 'llama-3.1-8b-instant']) as $model)
                                <option value="{{ $model }}" @selected($selectedModel === $model)>{{ $model }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div id="resume-dropzone" class="no-print rounded-2xl border border-dashed border-slate-600 bg-ink/70 p-5 transition hover:border-mint/50" role="button" tabindex="0" aria-label="Upload or drop a resume file">
                    <input id="resume-file" name="resume_file" type="file" accept=".pdf,.docx,.txt,.md,.png,.jpg,.jpeg,.webp" class="sr-only">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-mint/20 bg-mint/10 text-lg text-mint" aria-hidden="true">↑</span>
                            <div>
                                <p class="text-sm font-semibold text-white">Drop your resume here <span class="font-normal text-slate-400">or <span class="text-mint underline underline-offset-2">browse files</span></span></p>
                                <p class="mt-1 text-[10px] text-slate-500">Maximum 10 MB · Text is extracted in your browser when possible</p>
                                <div class="mt-3 flex flex-wrap gap-1.5" aria-label="Supported formats">
                                    <span class="rounded-md border border-line bg-panel px-2 py-1 text-[9px] font-semibold text-slate-400">PDF</span>
                                    <span class="rounded-md border border-line bg-panel px-2 py-1 text-[9px] font-semibold text-slate-400">DOCX</span>
                                    <span class="rounded-md border border-line bg-panel px-2 py-1 text-[9px] font-semibold text-slate-400">PNG/JPG OCR</span>
                                    <span class="rounded-md border border-line bg-panel px-2 py-1 text-[9px] font-semibold text-slate-400">TXT/MD</span>
                                </div>
                            </div>
                        </div>
                        <div id="fileStatus" class="flex min-h-9 items-center gap-2 rounded-lg border border-line bg-panel px-3 py-2 text-[10px] text-slate-400 sm:max-w-[45%]" role="status" aria-live="polite">
                            <span id="fileStatusDot" class="h-2 w-2 shrink-0 rounded-full bg-slate-500"></span>
                            <span id="fileStatusText">Choose a file or drop it here</span>
                        </div>
                    </div>
                </div>
                <label for="resume_text" class="block text-xs font-semibold text-slate-300">Resume content, skills & project experience</label>
                <textarea id="resume_text" name="resume_text" rows="8" minlength="20" placeholder="Paste your resume summary, technical skills, projects, internships, and measurable outcomes..." class="w-full resize-y rounded-xl border border-line bg-ink px-4 py-3 text-sm leading-relaxed text-slate-200 outline-none transition placeholder:text-slate-600 focus:border-mint">{{ old('resume_text', $resumeText) }}</textarea>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span id="word-count" class="mono text-[10px] text-slate-500">0 words · 0 characters</span>
                    <button id="submit-analysis" type="submit" class="inline-flex items-center gap-2 rounded-xl bg-mint px-5 py-3 text-xs font-extrabold text-ink shadow-lg shadow-mint/10 transition hover:bg-emerald-300 focus:outline-none focus:ring-2 focus:ring-mint focus:ring-offset-2 focus:ring-offset-panel">
                        <span id="submit-label">Generate diagnostic report <span aria-hidden="true">→</span></span>
                        <svg id="submit-spinner" class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    </button>
                </div>
                @if($errors->any())
                    <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs text-rose-200" role="alert">
                        <p class="font-semibold">Please check your submission:</p>
                        <ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
            </form>
        </section>

        @if($analysis)
            <div id="results-section">
            <section id="report" class="scroll-mt-24 space-y-6" aria-labelledby="report-heading">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="mono mb-2 text-[10px] font-semibold uppercase tracking-[.2em] text-mint">03 / Candidate diagnostic</p>
                        <h2 id="report-heading" class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Your career intelligence report</h2>
                        <p class="mt-2 text-xs text-slate-500">Target: <span class="text-slate-300">{{ $selectedRole }}</span> · {{ $experienceLevel }} · {{ $companyTier }}</p>
                    </div>
                    <div class="no-print flex items-center gap-3">
                        <span class="rounded-full border border-mint/20 bg-mint/10 px-3 py-1.5 text-[10px] font-semibold text-mint">{{ $analysis['source'] ?? 'Career Intelligence Engine' }}</span>
                        <span class="rounded-full border border-line bg-panel px-3 py-1.5 text-[10px] text-slate-400">{{ $uploadedFormat ?? 'Direct Text' }}</span>
                        <button type="button" onclick="window.print()" class="rounded-xl border border-line bg-panel px-4 py-2.5 text-xs font-semibold text-slate-200 transition hover:border-mint/40 hover:text-mint">Print / Save PDF</button>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="print-card rounded-2xl border border-line bg-panel p-5">
                        <div class="flex items-center justify-between text-xs text-slate-400"><span>Role Readiness Score</span><span class="mono text-mint">{{ $analysis['match_score'] }}%</span></div>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-800"><div class="h-full rounded-full bg-gradient-to-r from-mint to-cyan-400" style="width: {{ $analysis['match_score'] }}%"></div></div>
                        <p class="mt-2 text-[10px] text-slate-500">Skill evidence mapped to target role</p>
                    </article>
                    <article class="print-card rounded-2xl border border-line bg-panel p-5">
                        <p class="text-xs text-slate-400">ATS Keyword Optimization</p>
                        <p class="mono mt-3 text-3xl font-bold text-cyan-300">{{ $analysis['ats_score'] }}<span class="text-base text-slate-500">/100</span></p>
                        <p class="mt-2 text-[10px] text-slate-500">Role language and resume signals</p>
                    </article>
                    <article class="print-card rounded-2xl border border-line bg-panel p-5">
                        <p class="text-xs text-slate-400">Hiring Verdict</p>
                        <p class="mt-3 text-xl font-extrabold text-white">{{ $analysis['verdict'] }}</p>
                        <p class="mt-2 text-[10px] text-slate-500">Directional recruiter-readiness indicator</p>
                    </article>
                    <article class="print-card rounded-2xl border border-line bg-panel p-5">
                        <p class="text-xs text-slate-400">Estimated 2026 CTC Band</p>
                        <p class="mono mt-3 text-xl font-bold text-violet-300">{{ $analysis['estimated_ctc'] }}</p>
                        <p class="mt-2 text-[10px] text-slate-500">Estimate varies by location and employer</p>
                    </article>
                </div>

                <article class="print-card rounded-2xl border border-mint/20 bg-gradient-to-r from-emerald-950/40 via-panel to-panel p-5 sm:p-6">
                    <p class="mono text-[9px] font-semibold uppercase tracking-[.18em] text-mint">AI recruiter summary</p>
                    <p class="mt-3 max-w-5xl text-sm leading-7 text-slate-200">{{ $analysis['executive_summary'] }}</p>
                </article>

                <div class="grid items-start gap-4 xl:grid-cols-3">
                    <article class="print-card rounded-2xl border border-line bg-panel p-5">
                        <div class="mb-4">
                            <p class="mono text-[9px] uppercase tracking-widest text-slate-500">Competency profile</p>
                            <h3 class="mt-1 text-sm font-bold text-white">Skill radar</h3>
                        </div>
                        <div class="relative h-[290px]"><canvas id="radarChart" aria-label="Competency radar chart"></canvas></div>
                    </article>

                    <article class="print-card rounded-2xl border border-line bg-panel p-5">
                        <p class="mono text-[9px] uppercase tracking-widest text-slate-500">Evidence mapping</p>
                        <h3 class="mt-1 text-sm font-bold text-white">Skill gap matrix</h3>
                        <div class="mt-5 space-y-5">
                            <div>
                                <p class="mb-2 text-[10px] font-bold uppercase tracking-wider text-emerald-300">Matched core skills</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($analysis['matched_skills'] as $skill)<span class="rounded-lg border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-1.5 text-[10px] text-emerald-200">✓ {{ $skill }}</span>
                                    @empty<span class="text-xs text-slate-500">No exact matches detected yet.</span>@endforelse
                                </div>
                            </div>
                            <div>
                                <p class="mb-2 text-[10px] font-bold uppercase tracking-wider text-rose-300">Missing high-priority skills</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($analysis['missing_skills'] as $skill)<span class="rounded-lg border border-rose-500/20 bg-rose-500/10 px-2.5 py-1.5 text-[10px] text-rose-200">+ {{ $skill }}</span>
                                    @empty<span class="text-xs text-emerald-300">No core skill gaps identified.</span>@endforelse
                                </div>
                            </div>
                            <div>
                                <p class="mb-2 text-[10px] font-bold uppercase tracking-wider text-violet-300">Bonus differentiators</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($analysis['bonus_skills'] as $skill)<span class="rounded-lg border border-violet-500/20 bg-violet-500/10 px-2.5 py-1.5 text-[10px] text-violet-200">✦ {{ $skill }}</span>
                                    @empty<span class="text-xs text-slate-500">No additional differentiators detected.</span>@endforelse
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="print-card rounded-2xl border border-line bg-panel p-5">
                        <p class="mono text-[9px] uppercase tracking-widest text-slate-500">Make the next edit count</p>
                        <h3 class="mt-1 text-sm font-bold text-white">Resume optimization</h3>
                        <ul class="mt-4 space-y-3">
                            @foreach($analysis['resume_feedback'] as $tip)
                                <li class="flex gap-2 text-xs leading-relaxed text-slate-300"><span class="mt-0.5 text-mint">↗</span><span>{{ $tip }}</span></li>
                            @endforeach
                        </ul>
                        <div class="mt-5 border-t border-line pt-4">
                            <p class="mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">Before → after</p>
                            @foreach($analysis['bullet_upgrades'] as $upgrade)
                                <div class="mb-3 rounded-xl border border-line bg-ink/70 p-3 last:mb-0">
                                    <p class="text-[10px] leading-relaxed text-slate-500"><span class="font-bold text-rose-300">BEFORE</span> · {{ $upgrade['before'] }}</p>
                                    <p class="mt-2 text-[10px] leading-relaxed text-slate-300"><span class="font-bold text-emerald-300">AFTER</span> · {{ $upgrade['after'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </article>
                </div>

                <section aria-labelledby="roadmap-heading">
                    <div class="mb-4">
                        <p class="mono text-[9px] uppercase tracking-widest text-slate-500">Build proof, not just plans</p>
                        <h3 id="roadmap-heading" class="mt-1 text-lg font-bold text-white">4-week upskilling & portfolio roadmap</h3>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach($analysis['career_roadmap'] as $step)
                            <article class="print-card rounded-2xl border border-line bg-panel p-4">
                                <span class="mono inline-flex rounded-md border border-mint/20 bg-mint/10 px-2 py-1 text-[9px] font-bold text-mint">{{ $step['week'] }}</span>
                                <h4 class="mt-3 text-sm font-bold text-white">{{ $step['focus'] }}</h4>
                                <p class="mt-2 text-xs leading-relaxed text-slate-400">{{ $step['action'] }}</p>
                                <div class="mt-4 border-t border-line pt-3"><p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Deliverable</p><p class="mt-1 text-[11px] leading-relaxed text-slate-300">{{ $step['deliverable'] }}</p></div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section aria-labelledby="interview-heading" class="print-card rounded-2xl border border-line bg-panel p-5 sm:p-6">
                    <p class="mono text-[9px] uppercase tracking-widest text-slate-500">Practice with intent</p>
                    <h3 id="interview-heading" class="mt-1 text-lg font-bold text-white">Targeted AI mock interview questions</h3>
                    <div class="mt-4 divide-y divide-line">
                        @foreach($analysis['interview_questions'] as $index => $item)
                            <details class="group py-4">
                                <summary class="flex cursor-pointer list-none items-start gap-3 text-sm font-medium text-slate-200">
                                    <span class="mono mt-0.5 text-[10px] text-mint">0{{ $index + 1 }}</span>
                                    <span class="flex-1">{{ $item['question'] }}<span class="mt-1 block text-[10px] font-normal text-slate-500">Topic: {{ $item['topic'] }}</span></span>
                                    <span class="text-slate-500 transition group-open:rotate-45">+</span>
                                </summary>
                                <p class="ml-8 mt-3 rounded-lg border border-mint/10 bg-mint/5 p-3 text-xs leading-relaxed text-slate-300"><span class="font-semibold text-mint">Answer hint:</span> {{ $item['hint'] }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            </section>
            </div>
        @endif

        <footer class="border-t border-line/70 pt-5 text-center text-[10px] text-slate-600">
            CIA Career Intelligence · Career estimates are informational and not a guarantee of placement, compensation, or hiring outcomes.
        </footer>
    </main>

    <script>
        const roleLabels = @json(array_column($marketTrends, 'role'));
        const fresherCtc = @json(array_column($marketTrends, 'fresher_num'));
        const midCtc = @json(array_column($marketTrends, 'mid_num'));
        const chartText = '#94a3b8';
        const chartGrid = 'rgba(148, 163, 184, .12)';

        new Chart(document.getElementById('marketChart'), {
            type: 'bar',
            data: {
                labels: roleLabels,
                datasets: [
                    { label: 'Fresher', data: fresherCtc, backgroundColor: 'rgba(85, 230, 189, .78)', borderRadius: 5, maxBarThickness: 18 },
                    { label: 'Mid-level', data: midCtc, backgroundColor: 'rgba(129, 140, 248, .78)', borderRadius: 5, maxBarThickness: 18 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { labels: { color: chartText, boxWidth: 10, font: { size: 10 } } } },
                scales: {
                    x: { ticks: { color: chartText, font: { size: 9 }, maxRotation: 55, minRotation: 35 }, grid: { display: false } },
                    y: { beginAtZero: true, title: { display: true, text: 'INR LPA', color: chartText, font: { size: 10 } }, ticks: { color: chartText, font: { size: 9 } }, grid: { color: chartGrid } }
                }
            }
        });

        document.querySelectorAll('.role-card').forEach((card) => {
            card.addEventListener('click', () => {
                document.getElementById('target-role').value = card.dataset.role;
                document.getElementById('analyzer').scrollIntoView({ behavior: 'smooth', block: 'start' });
                window.setTimeout(() => document.getElementById('resume_text').focus({ preventScroll: true }), 450);
            });
        });

        const resumeField = document.getElementById('resume_text');
        const wordCount = document.getElementById('word-count');
        function updateWordCount() {
            const text = resumeField.value.trim();
            const words = text ? text.split(/\s+/).length : 0;
            wordCount.textContent = `${words} words · ${resumeField.value.length} characters`;
        }
        resumeField.addEventListener('input', updateWordCount);
        updateWordCount();

        const samples = {
            'full-stack': {
                role: 'Full Stack Developer',
                text: 'Computer Science student with a full-stack development internship. Skills: JavaScript, TypeScript, React, Node.js, REST APIs, SQL, Git, testing, Docker. Built a course management application with role-based access, responsive UI, API integration, and automated tests. Deployed a demo and documented setup steps in GitHub.'
            },
            'ai-python': {
                role: 'AI / LLM Application Engineer',
                text: 'Python developer building applied AI projects. Skills: Python, LLM APIs, prompt engineering, RAG, vector databases, LangChain, evaluation, FastAPI, Docker. Built a retrieval-augmented knowledge assistant with document ingestion, semantic search, grounded responses, and a small evaluation set. Published code and deployment instructions.'
            },
            'basic': {
                role: 'Full Stack Developer',
                text: 'Recent Computer Science graduate seeking an entry-level software engineering role. Comfortable with programming fundamentals, HTML, CSS, JavaScript, Python, SQL, Git, and basic REST APIs. Completed coursework projects and collaborated with classmates. Currently strengthening data structures, testing, and deployment skills.'
            }
        };
        document.querySelectorAll('.sample-btn').forEach((button) => {
            button.addEventListener('click', () => {
                const sample = samples[button.dataset.sample];
                uploadTaskId += 1;
                resumeFileInput.value = '';
                resumeFileInput.dataset.processing = 'false';
                uploadedFormatInput.value = 'Direct Text';
                setFileStatus('Choose a file or drop it here', 'idle');
                resumeField.value = sample.text;
                resumeField.setCustomValidity('');
                document.getElementById('target-role').value = sample.role;
                updateWordCount();
                resumeField.focus();
            });
        });

        const resumeFileInput = document.getElementById('resume-file');
        const resumeDropzone = document.getElementById('resume-dropzone');
        const uploadedFormatInput = document.getElementById('uploaded_format');
        const fileStatus = document.getElementById('fileStatus');
        const fileStatusText = document.getElementById('fileStatusText');
        let uploadTaskId = 0;

        function setFileStatus(message, state) {
            const allowedStates = ['idle', 'working', 'success', 'error'];
            fileStatus.classList.remove('upload-status-idle', 'upload-status-working', 'upload-status-success', 'upload-status-error');
            fileStatus.classList.add(`upload-status-${allowedStates.includes(state) ? state : 'idle'}`);
            fileStatusText.textContent = message;
        }

        function readTextFile(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onload = () => resolve(String(reader.result || ''));
                reader.onerror = () => reject(new Error('The selected file could not be read.'));
                reader.readAsText(file);
            });
        }

        async function handleMultiFormatUpload(file) {
            if (!file) return;
            const taskId = ++uploadTaskId;
            resumeField.setCustomValidity('');
            resumeFileInput.dataset.processing = 'false';
            uploadedFormatInput.value = 'Direct Text';
            const extension = file.name.split('.').pop().toLowerCase();
            const supportedFormats = ['pdf', 'docx', 'txt', 'md', 'png', 'jpg', 'jpeg', 'webp'];
            if (!supportedFormats.includes(extension)) {
                setFileStatus('Unsupported format. Choose PDF, DOCX, TXT, MD, PNG, JPG, or WEBP.', 'error');
                resumeFileInput.value = '';
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                setFileStatus('File exceeds the 10 MB upload limit.', 'error');
                resumeFileInput.value = '';
                return;
            }

            resumeField.value = '';
            updateWordCount();
            resumeFileInput.dataset.processing = 'true';
            setFileStatus(`Extracting text from ${file.name}…`, 'working');

            try {
                let extractedText = '';
                let format = '';
                if (extension === 'txt' || extension === 'md') {
                    extractedText = await readTextFile(file);
                    format = 'Text Document';
                } else if (extension === 'pdf') {
                    if (!window.pdfjsLib) throw new Error('PDF.js did not load. Paste the resume text directly and try again.');
                    const pdf = await pdfjsLib.getDocument({ data: await file.arrayBuffer() }).promise;
                    const pages = [];
                    for (let pageNumber = 1; pageNumber <= pdf.numPages; pageNumber += 1) {
                        const page = await pdf.getPage(pageNumber);
                        const content = await page.getTextContent();
                        pages.push(content.items.map((item) => item.str || '').join(' '));
                    }
                    extractedText = pages.join('\n\n');
                    format = 'PDF Document';
                } else if (extension === 'docx') {
                    if (!window.mammoth) throw new Error('DOCX text extraction did not load. Paste the resume text directly and try again.');
                    const result = await mammoth.extractRawText({ arrayBuffer: await file.arrayBuffer() });
                    extractedText = result.value || '';
                    format = 'Word Document (DOCX)';
                } else {
                    if (!window.Tesseract) throw new Error('OCR did not load. Paste the resume text directly and try again.');
                    const result = await Tesseract.recognize(file, 'eng', {
                        logger: (progress) => {
                            if (taskId !== uploadTaskId) return;
                            if (progress.status === 'recognizing text' && Number.isFinite(progress.progress)) {
                                setFileStatus(`OCR in progress · ${Math.round(progress.progress * 100)}%`, 'working');
                            } else if (progress.status) {
                                setFileStatus(`OCR · ${progress.status}`, 'working');
                            }
                        }
                    });
                    extractedText = result.data.text || '';
                    format = 'Image Resume (OCR)';
                }

                if (taskId !== uploadTaskId) return;
                resumeField.value = extractedText.trim();
                uploadedFormatInput.value = format;
                updateWordCount();
                const words = resumeField.value ? resumeField.value.split(/\s+/).length : 0;
                if (words === 0) {
                    setFileStatus(`${file.name} loaded, but no text was extracted. Paste text or use a text-based file.`, 'error');
                } else {
                    setFileStatus(`${file.name} · ${words} words extracted`, 'success');
                }
            } catch (error) {
                if (taskId === uploadTaskId) {
                    setFileStatus(error instanceof Error ? error.message : 'Text extraction failed. Paste the resume text directly.', 'error');
                }
            } finally {
                if (taskId === uploadTaskId) resumeFileInput.dataset.processing = 'false';
            }
        }

        resumeFileInput.addEventListener('change', (event) => {
            handleMultiFormatUpload(event.target.files[0]);
        });
        resumeDropzone.addEventListener('click', (event) => {
            if (event.target !== resumeFileInput) resumeFileInput.click();
        });
        resumeDropzone.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                resumeFileInput.click();
            }
        });
        ['dragenter', 'dragover'].forEach((eventName) => {
            resumeDropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                resumeDropzone.classList.add('dropzone-active');
            });
        });
        ['dragleave', 'drop'].forEach((eventName) => {
            resumeDropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                resumeDropzone.classList.remove('dropzone-active');
            });
        });
        resumeDropzone.addEventListener('drop', (event) => {
            const file = event.dataTransfer.files[0];
            if (!file) return;
            try {
                const transfer = new DataTransfer();
                transfer.items.add(file);
                resumeFileInput.files = transfer.files;
            } catch (error) {
                setFileStatus('Extracting dropped file in the browser; browse upload may be needed if extraction fails.', 'working');
            }
            handleMultiFormatUpload(file);
        });
        document.getElementById('clear-resume').addEventListener('click', () => {
            uploadTaskId += 1;
            resumeField.value = '';
            resumeField.setCustomValidity('');
            resumeFileInput.value = '';
            resumeFileInput.dataset.processing = 'false';
            uploadedFormatInput.value = 'Direct Text';
            setFileStatus('Choose a file or drop it here', 'idle');
            updateWordCount();
            resumeField.focus();
        });
        resumeField.addEventListener('input', () => resumeField.setCustomValidity(''));
        document.getElementById('analyzeForm').addEventListener('submit', (event) => {
            if (resumeFileInput.dataset.processing === 'true') {
                event.preventDefault();
                setFileStatus('Please wait for text extraction to finish.', 'working');
                return;
            }
            if (!resumeField.value.trim() && !resumeFileInput.files.length) {
                event.preventDefault();
                resumeField.setCustomValidity('Paste resume text or upload a supported file.');
                resumeField.reportValidity();
                return;
            }
            resumeField.setCustomValidity('');
            if (!event.currentTarget.reportValidity()) {
                event.preventDefault();
                return;
            }
            document.getElementById('submit-analysis').disabled = true;
            document.getElementById('submit-label').textContent = 'Analysing your profile…';
            document.getElementById('submit-spinner').classList.remove('hidden');
        });

        @if($analysis)
        const radarLabels = @json(array_keys($analysis['skill_radar']));
        const radarScores = @json(array_values($analysis['skill_radar']));
        new Chart(document.getElementById('radarChart'), {
            type: 'radar',
            data: {
                labels: radarLabels,
                datasets: [{ label: 'Competency', data: radarScores, fill: true, backgroundColor: 'rgba(85, 230, 189, .15)', borderColor: '#55e6bd', pointBackgroundColor: '#55e6bd', pointBorderColor: '#080d18', pointRadius: 3, borderWidth: 2 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { r: { min: 0, max: 100, ticks: { stepSize: 25, color: chartText, backdropColor: 'transparent', font: { size: 8 } }, pointLabels: { color: chartText, font: { size: 9 } }, grid: { color: chartGrid }, angleLines: { color: chartGrid } } }
            }
        });
        @endif
    </script>
</body>
</html>
