<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReportTemplate;
use App\Models\Kpi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReportTemplateController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        $query = ReportTemplate::query()->withCount(['teams', 'kpis']);
        
        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }
        
        $templates = $query->orderBy('name')->paginate(10);

        return view('admin.report_templates.index', compact('templates', 'search'));
    }

    public function create()
    {
        return view('admin.report_templates.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'kpis' => ['nullable', 'array'],
            'kpis.*.name' => ['required_with:kpis', 'string', 'max:255'],
            'kpis.*.question_text' => ['required_with:kpis', 'string'],
            'kpis.*.cycle' => ['required_with:kpis', 'in:daily,weekly,monthly'],
            'kpis.*.type' => ['required_with:kpis', 'in:number,text'],
        ]);

        $data['slug'] = Str::slug($data['name']);

        $template = ReportTemplate::create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'],
        ]);

        if (!empty($data['kpis'])) {
            foreach ($data['kpis'] as $kpiData) {
                $template->kpis()->create([
                    'name' => $kpiData['name'],
                    'question_text' => $kpiData['question_text'],
                    'cycle' => $kpiData['cycle'],
                    'type' => $kpiData['type'],
                ]);
            }
        }

        return redirect()->route('admin.report-templates.index')->with('success', 'Thêm kịch bản báo cáo thành công.');
    }

    public function edit(ReportTemplate $reportTemplate)
    {
        $reportTemplate->load('kpis');
        return view('admin.report_templates.edit', compact('reportTemplate'));
    }

    public function update(Request $request, ReportTemplate $reportTemplate)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'kpis' => ['nullable', 'array'],
            'kpis.*.id' => ['nullable', 'exists:kpis,id'],
            'kpis.*.name' => ['required_with:kpis', 'string', 'max:255'],
            'kpis.*.question_text' => ['required_with:kpis', 'string'],
            'kpis.*.cycle' => ['required_with:kpis', 'in:daily,weekly,monthly'],
            'kpis.*.type' => ['required_with:kpis', 'in:number,text'],
        ]);

        $reportTemplate->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'],
        ]);

        // Sync KPIs
        $existingKpiIds = [];
        
        if (!empty($data['kpis'])) {
            foreach ($data['kpis'] as $kpiData) {
                if (isset($kpiData['id'])) {
                    // Update existing
                    $kpi = Kpi::find($kpiData['id']);
                    if ($kpi && $kpi->report_template_id == $reportTemplate->id) {
                        $kpi->update([
                            'name' => $kpiData['name'],
                            'question_text' => $kpiData['question_text'],
                            'cycle' => $kpiData['cycle'],
                            'type' => $kpiData['type'],
                        ]);
                        $existingKpiIds[] = $kpi->id;
                    }
                } else {
                    // Create new
                    $newKpi = $reportTemplate->kpis()->create([
                        'name' => $kpiData['name'],
                        'question_text' => $kpiData['question_text'],
                        'cycle' => $kpiData['cycle'],
                        'type' => $kpiData['type'],
                    ]);
                    $existingKpiIds[] = $newKpi->id;
                }
            }
        }

        // Delete KPIs that were removed
        $reportTemplate->kpis()->whereNotIn('id', $existingKpiIds)->delete();

        return redirect()->route('admin.report-templates.index')->with('success', 'Cập nhật kịch bản báo cáo thành công.');
    }

    public function destroy(ReportTemplate $reportTemplate)
    {
        // Khi xóa Kịch bản, database đã được set constrained onDelete('cascade') ở bảng KPIs, nên kpis sẽ tự xóa
        // Các Team đang dùng Kịch bản này sẽ bị set `report_template_id = null` nhờ nullOnDelete()
        $reportTemplate->delete();

        return redirect()->route('admin.report-templates.index')->with('success', 'Xóa kịch bản báo cáo thành công.');
    }
}
