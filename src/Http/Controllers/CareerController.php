<?php

namespace Cynaris\CareerIntelligence\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Cynaris\CareerIntelligence\Services\GroqCareerService;

class CareerController extends Controller
{
    public function __construct(protected GroqCareerService $careerService)
    {
    }

    public function index()
    {
        return view('cia-career::dashboard', [
            'marketTrends' => $this->careerService->getMarketTrends(),
            'analysis'     => null,
            'selectedRole' => 'Full Stack Developer',
            'resumeText'   => '',
        ]);
    }

    public function analyze(Request $request)
    {
        $validated = $request->validate([
            'target_role' => 'required|string|max:100',
            'resume_text' => 'required|string|min:20',
        ]);

        $analysis = $this->careerService->analyzeProfile(
            $validated['resume_text'],
            $validated['target_role']
        );

        return view('cia-career::dashboard', [
            'marketTrends' => $this->careerService->getMarketTrends(),
            'analysis'     => $analysis,
            'selectedRole' => $validated['target_role'],
            'resumeText'   => $validated['resume_text'],
        ]);
    }
}
