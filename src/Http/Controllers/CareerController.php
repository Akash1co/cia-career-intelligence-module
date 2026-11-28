<?php

namespace Cynaris\CareerIntelligence\Http\Controllers;

use Cynaris\CareerIntelligence\Services\GroqCareerService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class CareerController extends Controller
{
    public function __construct(protected GroqCareerService $careerService)
    {
    }

    public function index()
    {
        return view('cia-career::dashboard', [
            'marketTrends' => $this->careerService->getMarketTrends(),
            'marketInsights' => $this->careerService->getMarketInsights(),
            'analysis' => null,
            'selectedRole' => 'Full Stack Developer',
            'resumeText' => '',
            'uploadedFormat' => 'Direct Text',
            'experienceLevel' => 'Fresher (0-1 Yr)',
            'companyTier' => 'Product Company / Unicorn',
            'selectedModel' => config('cia-career.groq_model', 'openai/gpt-oss-120b'),
        ]);
    }

    public function analyze(Request $request)
    {
        $validated = $request->validate([
            'target_role' => ['required', 'string', 'max:100', Rule::in(array_column($this->careerService->getMarketTrends(), 'role'))],
            'experience_level' => ['required', 'string', Rule::in([
                'Fresher (0-1 Yr)',
                'Junior Developer (1-3 Yrs)',
                'Mid-Level Engineer (3-5 Yrs)',
            ])],
            'company_tier' => ['required', 'string', Rule::in([
                'Product Company / Unicorn',
                'Global Capability Centre (GCC)',
                'IT Services & Consulting',
                'Early-Stage AI Startup',
            ])],
            'groq_model' => ['required', 'string', Rule::in(config('cia-career.groq_models', []))],
            'resume_file' => 'nullable|file|mimes:pdf,doc,docx,txt,md,png,jpg,jpeg,webp|max:10240',
            'resume_text' => 'required_without:resume_file|nullable|string|min:20',
            'uploaded_format' => 'nullable|string|max:60',
        ]);

        $resumeFile = $validated['resume_file'] ?? null;
        $resumeText = trim((string) ($validated['resume_text'] ?? ''));
        if ($resumeText === '' && $resumeFile instanceof UploadedFile) {
            $resumeText = $this->extractTextFromUploadedFile($resumeFile);
        }

        if (Str::length($resumeText) < 20) {
            throw ValidationException::withMessages([
                'resume_text' => 'At least 20 characters of resume text are required. Check the uploaded file or paste the resume text directly.',
            ]);
        }

        $uploadedFormat = trim((string) ($validated['uploaded_format'] ?? ''));
        if ($uploadedFormat === '' || ($uploadedFormat === 'Direct Text' && $resumeFile instanceof UploadedFile)) {
            $uploadedFormat = $resumeFile instanceof UploadedFile
                ? $this->formatForUploadedFile($resumeFile)
                : 'Direct Text';
        }

        $analysis = $this->careerService->analyzeProfile(
            $resumeText,
            $validated['target_role'],
            $validated['experience_level'],
            $validated['company_tier'],
            $validated['groq_model']
        );

        return view('cia-career::dashboard', [
            'marketTrends' => $this->careerService->getMarketTrends(),
            'marketInsights' => $this->careerService->getMarketInsights(),
            'analysis' => $analysis,
            'selectedRole' => $validated['target_role'],
            'resumeText' => $resumeText,
            'uploadedFormat' => $uploadedFormat,
            'experienceLevel' => $validated['experience_level'],
            'companyTier' => $validated['company_tier'],
            'selectedModel' => $validated['groq_model'],
        ]);
    }

    private function extractTextFromUploadedFile(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (in_array($extension, ['txt', 'md'], true)) {
            $text = file_get_contents($file->getPathname());
            if ($text === false) {
                throw ValidationException::withMessages([
                    'resume_file' => 'The uploaded text file could not be read.',
                ]);
            }

            return trim($text);
        }

        if ($extension === 'docx') {
            if (!class_exists(ZipArchive::class)) {
                throw ValidationException::withMessages([
                    'resume_file' => 'DOCX fallback extraction requires the PHP ZipArchive extension. Enable it or paste the resume text.',
                ]);
            }

            $archive = new ZipArchive();
            if ($archive->open($file->getPathname()) !== true) {
                throw ValidationException::withMessages([
                    'resume_file' => 'The uploaded DOCX file could not be opened.',
                ]);
            }

            try {
                $document = $archive->getFromName('word/document.xml');
            } finally {
                $archive->close();
            }

            if ($document === false) {
                throw ValidationException::withMessages([
                    'resume_file' => 'The uploaded DOCX file does not contain readable document text.',
                ]);
            }

            $document = preg_replace('/<\/w:p>|<w:tab[^>]*\/>|<w:br[^>]*\/>/i', ' ', $document);

            return trim(html_entity_decode(strip_tags($document), ENT_QUOTES | ENT_XML1, 'UTF-8'));
        }

        throw ValidationException::withMessages([
            'resume_file' => 'Text could not be extracted from this file. Enable browser extraction or paste the resume text directly.',
        ]);
    }

    private function formatForUploadedFile(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        return match ($extension) {
            'txt', 'md' => 'Text Document',
            'pdf' => 'PDF Document',
            'doc', 'docx' => 'Word Document (DOCX)',
            'png', 'jpg', 'jpeg', 'webp' => 'Image Resume (OCR)',
            default => 'Uploaded Document',
        };
    }
}
