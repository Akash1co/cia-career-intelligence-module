# CIA Career Intelligence Suite

`cynaris/cia-career-intelligence` is a standalone Laravel package for India-focused career planning, resume diagnostics, and placement preparation. Version 2.0 adds 2026 market signals, a role compensation comparison, AI-assisted resume analysis, skill mapping, and a practical portfolio roadmap.

The package keeps the `Cynaris\CareerIntelligence\` PSR-4 namespace, auto-discovered `CareerIntelligenceServiceProvider`, and named routes `cia-career.index` and `cia-career.analyze`.

## Features

- Six configurable technology role profiles, with demand signals, fresher and mid-level CTC estimates, GCC premium, hiring hubs, and core skills.
- Four India hiring-pulse metrics and interactive, charted fresher/mid-level compensation estimates.
- Resume analysis for role fit, ATS keywords, hiring readiness, estimated CTC, strengths, gaps, and differentiating skills.
- Competency radar, resume tips, evidence-based bullet rewrites, a four-week upskilling plan, and targeted interview practice.
- Groq JSON-mode requests with selectable models and automatic model fallback.
- A deterministic local heuristic engine when no API key is configured or a Groq request fails.
- Sample resumes, `.txt`/`.md` upload, word counter, and print-to-PDF report layout.

Market and compensation values are directional planning estimates, not guarantees of salary, callbacks, or placement outcomes.

## Installation

1. Require the package:

   ```bash
   composer require cynaris/cia-career-intelligence
   ```

2. Publish the configuration:

   ```bash
   php artisan vendor:publish --tag=cia-career-config
   ```

3. Configure the Groq API key in the host application's `.env` file to enable AI requests:

   ```dotenv
   GROQ_API_KEY=your-groq-api-key
   GROQ_MODEL=openai/gpt-oss-120b
   ```

   The package still works without `GROQ_API_KEY` using its local analysis engine.

4. Visit `/career-intelligence` (or the configured route prefix).

The package service provider is registered through Laravel package auto-discovery.

## Configuration

Published at `config/cia-career.php`:

| Key | Default | Description |
| --- | --- | --- |
| `groq_api_key` | `GROQ_API_KEY` environment value | Groq API credential. Leave empty to use local analysis only. |
| `groq_model` | `openai/gpt-oss-120b` | Initially selected model. |
| `groq_models` | GPT-OSS 120B, Llama 3.3 70B, Llama 3.1 8B | Allowed dropdown models and ordered fallback choices. |
| `route_prefix` | `career-intelligence` | URL prefix for package routes; can be set with `CIA_CAREER_PREFIX`. |
| `market_trends` | Six 2026 India technology profiles | Role labels, demand, CTC ranges, chart values, hubs, and skills. |
| `market_insights` | Four hiring-pulse metrics | Headline metrics shown on the dashboard. |

After editing model choices or role data, clear cached configuration if the host application uses config caching:

```bash
php artisan config:clear
```

## Analysis behavior

The analyser accepts resume text, a target role, experience band, company tier, and selected Groq model. When Groq is available, the service requests a JSON object and normalizes its scores and report sections before rendering. If requests fail or no key is set, local analysis compares resume text with the configured core skills and produces a deterministic report and roadmap.

Groq requests send resume content to Groq's API. Configure use of the AI option in accordance with your organization's privacy and data-handling requirements. The package does not persist submitted resume content itself.

## Routes

- `GET /career-intelligence` — dashboard (`cia-career.index`)
- `POST /career-intelligence/analyze` — resume analysis (`cia-career.analyze`)

Both named routes remain stable if the URL prefix is changed.
