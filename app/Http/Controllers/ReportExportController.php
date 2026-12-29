<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use Symfony\Component\HttpFoundation\Response;

class ReportExportController extends Controller
{
    /**
     * Export filtered report data as PDF or Excel (.xlsx) (UC-38).
     */
    public function export(ReportFilterRequest $request, string $type): Response
    {
        $format = $request->string('format', 'pdf')->toString();
        abort_unless(in_array($format, ['pdf', 'xlsx'], true), 422);

        return response("Export {$type} ({$format}) siap diproses oleh ReportService.", 200);
    }
}
