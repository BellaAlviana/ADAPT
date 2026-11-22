<?php

namespace App\Http\Controllers;

use App\Models\DiagramGeneration;
use App\Models\DiagramAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function history()
    {
        $generations = DiagramGeneration::latest()->paginate(10, ['*'], 'gen_page');
        $audits = DiagramAudit::latest()->paginate(10, ['*'], 'audit_page');

        return view('history', compact('generations', 'audits'));
    }

    public function destroyGeneration(int $id)
    {
        $generation = DiagramGeneration::findOrFail($id);
        $generation->delete();

        return redirect()->route('history', ['gen_page' => request('gen_page')])
            ->with('info', 'Satu riwayat perancangan berhasil dihapus.');
    }

    public function destroyAudit(int $id)
    {
        $audit = DiagramAudit::findOrFail($id);

        if (!empty($audit->image_path)) {
            Storage::disk('public')->delete($audit->image_path);
        }

        $audit->delete();

        return redirect()->route('history', ['audit_page' => request('audit_page')])
            ->with('info', 'Satu riwayat pemeriksaan berhasil dihapus.');
    }

    public function destroyAllGenerations()
    {
        DB::transaction(fn () => DiagramGeneration::query()->delete());

        return redirect()->route('history')
            ->with('info', 'Seluruh riwayat perancangan berhasil dihapus.');
    }

    public function destroyAllAudits()
    {
        $audits = DiagramAudit::all();

        DB::transaction(function () use ($audits) {
            foreach ($audits as $audit) {
                if (!empty($audit->image_path)) {
                    Storage::disk('public')->delete($audit->image_path);
                }
            }

            DiagramAudit::query()->delete();
        });

        return redirect()->route('history')
            ->with('info', 'Seluruh riwayat pemeriksaan berhasil dihapus.');
    }
}
