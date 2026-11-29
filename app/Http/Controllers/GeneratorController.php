<?php

namespace App\Http\Controllers;

use App\Models\DiagramGeneration;
use App\Services\AiService;
use App\Services\DrawioXmlService;
use App\Services\GraphLayoutService;
use App\Services\GuardrailService;
use App\Services\UmlValidatorService;
use Illuminate\Http\Request;

class GeneratorController extends Controller
{
    protected AiService $aiService;
    protected UmlValidatorService $validatorService;
    protected GraphLayoutService $layoutService;
    protected DrawioXmlService $xmlService;
    protected GuardrailService $guardrailService;

    public function __construct(
        AiService $aiService,
        UmlValidatorService $validatorService,
        GraphLayoutService $layoutService,
        DrawioXmlService $xmlService,
        ?GuardrailService $guardrailService = null
    ) {
        $this->aiService = $aiService;
        $this->validatorService = $validatorService;
        $this->layoutService = $layoutService;
        $this->xmlService = $xmlService;
        $this->guardrailService = $guardrailService ?? new GuardrailService();
    }

    public function index()
    {
        $recentGenerations = DiagramGeneration::latest()->take(5)->get();
        return view('generator', [
            'recentGenerations' => $recentGenerations,
            'currentResult' => null,
            'svgPreview' => null,
        ]);
    }

    public function generate(Request $request)
    {
        @set_time_limit(120);

        $request->validate([
            'narrative' => 'required|string|min:20|max:10000',
        ], [
            'narrative.required' => 'Narasi proses wajib diisi.',
            'narrative.min' => 'Narasi proses minimal 20 karakter agar alur dapat dimodelkan.',
            'narrative.max' => 'Narasi proses maksimal 10.000 karakter.',
        ]);

        $narrative = $request->input('narrative');
        $trace = [];

        // Guardrail Lapis 1: Input Gateway inspection
        $inputGuard = $this->guardrailService->inspectInput($narrative);
        if (!$inputGuard['allowed']) {
            return redirect()->route('generator.index')
                ->withInput()
                ->with('error', $inputGuard['message']);
        }
        $trace[] = [
            'step' => 'L1_input_gateway',
            'status' => 'passed',
            'detail' => 'Narasi lolos pemeriksaan panjang dan penyaringan payload berbahaya.',
        ];

        // Step 1: AI / Deterministic Processing
        $t0 = microtime(true);
        $aiResult = $this->aiService->generateDiagram($narrative);
        $aiDurationMs = (int) round((microtime(true) - $t0) * 1000);

        if ($aiResult['status'] === 'needs_clarification') {
            $trace[] = [
                'step' => 'L2_synthesis',
                'status' => 'needs_clarification',
                'detail' => $aiResult['message'],
                'duration_ms' => $aiDurationMs,
            ];

            DiagramGeneration::create([
                'narrative' => $narrative,
                'status' => 'needs_clarification',
                'clarification_message' => $aiResult['message'],
                'validation_notes' => ['execution_trace' => $trace],
            ]);

            return redirect()->route('generator.index')
                ->withInput()
                ->with('warning', "Memerlukan Klarifikasi: " . $aiResult['message']);
        }

        $diagramData = $aiResult['data'];
        $engine = $aiResult['engine'] ?? 'deterministic';
        $attempts = $aiResult['attempts'] ?? 1;
        $trace[] = [
            'step' => 'L2_synthesis',
            'status' => 'completed',
            'detail' => "Engine={$engine}, percobaan={$attempts}, rag_refs=" . count($aiResult['references'] ?? []),
            'duration_ms' => $aiDurationMs,
        ];

        // Step 2: Backend UML & Schema Validator
        $validation = $this->validatorService->validate($diagramData);
        $trace[] = [
            'step' => 'L3_uml_validator',
            'status' => $validation['valid'] ? 'passed' : 'failed',
            'detail' => 'Errors=' . count($validation['errors']) . ', Warnings=' . count($validation['warnings']),
        ];

        // Step 3: Dagre Graph Layout Engine
        $layout = $this->layoutService->layout($diagramData);
        $svgPreview = $this->layoutService->renderSvg($layout);
        $trace[] = [
            'step' => 'L4_graph_layout',
            'status' => 'completed',
            'detail' => 'Nodes=' . count($layout['nodes'] ?? []) . ', Edges=' . count($layout['edges'] ?? []),
        ];

        // Step 4: Draw.io XML Generator & Validator
        $xmlContent = $this->xmlService->generateXml($layout);
        $isXmlValid = $this->xmlService->isValidXml($xmlContent);
        $trace[] = [
            'step' => 'L4_xml_validator',
            'status' => $isXmlValid ? 'passed' : 'failed',
            'detail' => $isXmlValid ? 'XML mxGraph valid.' : 'XML gagal melewati validasi struktur.',
        ];

        $finalStatus = ($validation['valid'] && $isXmlValid) ? 'success' : 'failed';

        // Step 5: Save to database
        $generation = DiagramGeneration::create([
            'narrative' => $narrative,
            'status' => $finalStatus,
            'diagram_data' => $diagramData,
            'xml_content' => $xmlContent,
            'validation_notes' => [
                'is_valid' => $validation['valid'],
                'errors' => $validation['errors'],
                'warnings' => $validation['warnings'],
                'is_xml_valid' => $isXmlValid,
                'rag_references' => $aiResult['references'] ?? [],
                'engine' => $engine,
                'attempts' => $attempts,
                'token_usage' => $aiResult['usage'] ?? null,
                'execution_trace' => $trace,
            ],
        ]);

        $flashKey = $finalStatus === 'success' ? 'info' : 'warning';
        $flashMessage = $finalStatus === 'success'
            ? 'Rancangan Activity Diagram berhasil dibuat dan divalidasi!'
            : 'Diagram dibuat, namun belum lolos validasi UML/XML. Periksa temuan validasi sebelum mengunduh.';

        return view('generator', [
            'recentGenerations' => DiagramGeneration::latest()->take(5)->get(),
            'currentResult' => $generation,
            'svgPreview' => $svgPreview,
            'validation' => array_merge($validation, ['is_xml_valid' => $isXmlValid]),
        ])->with($flashKey, $flashMessage);
    }

    public function show(int $id)
    {
        $generation = DiagramGeneration::findOrFail($id);
        $layout = $this->layoutService->layout($generation->diagram_data ?? []);
        $svgPreview = $this->layoutService->renderSvg($layout);

        return view('generator', [
            'recentGenerations' => DiagramGeneration::latest()->take(5)->get(),
            'currentResult' => $generation,
            'svgPreview' => $svgPreview,
            'validation' => $generation->validation_notes ?? ['valid' => true, 'errors' => [], 'warnings' => []],
        ]);
    }

    public function download(int $id)
    {
        $generation = DiagramGeneration::findOrFail($id);

        if (empty($generation->xml_content)) {
            return redirect()->route('generator.index')->with('error', 'File XML tidak tersedia.');
        }

        $filename = "adapt_activity_diagram_{$generation->id}.drawio";

        return response($generation->xml_content, 200, [
            'Content-Type' => 'application/xml',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
