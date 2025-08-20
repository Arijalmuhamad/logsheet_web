<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Exports\LSQualityExport;
use App\Models\LSQualityReport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class RptQualityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = LSQualityReport::query();

        // Gunakan hari ini jika filter_tanggal tidak diisi
        $tanggal = $request->filled('filter_tanggal')
            ? $request->filter_tanggal
            : Carbon::today()->format('Y-m-d');

        $query->whereDate('transaction_date', $tanggal);

        // Filter by time (jika diisi)
        if ($request->filled('filter_jam')) {
            $query->where('time', $request->filter_jam);
        }

        // Custom order: jam >= 08:00 dulu, lalu jam < 08:00
        $reports = $query
            ->orderBy('transaction_date', 'desc')
            ->orderByRaw("CASE WHEN time >= '08:00' THEN 0 ELSE 1 END")
            ->orderBy('time', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('rpt_quality.index', compact('reports'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $report = LSQualityReport::findOrFail($id);
        return view('rpt_quality.show', compact('report'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function exportExcel(Request $request)
    {
        // Ambil filter tanggal dari request
        $filterTanggal = $request->input('filter_tanggal', Carbon::today()->format('Y-m-d'));

        // Format nama file
        $filename = 'logsheet_quality_report_' . Carbon::parse($filterTanggal)->format('Y_m_d') . '.xlsx';

        // Kirim parameter tanggal ke export class
        return Excel::download(new LSQualityExport($filterTanggal), $filename);
    }

    public function exportLayoutPreview(Request $request)
    {
        $query = \App\Models\LSQualityReport::query();

        // Tangkap tanggal yang difilter, default ke hari ini
        $selectedDate = $request->input('filter_tanggal', now()->toDateString());

        // Filter by date
        $query->whereDate('transaction_date', $selectedDate);

        // Ambil data dan urutkan berdasarkan jam naik
        $data = $query->orderBy('time', 'asc')->get();

        // Ambil satu record untuk signature (misal record pertama)
        $sign = $data->first();

        // Kirim data, tanda tangan, dan tanggal terpilih ke view
        return view('rpt_quality.preview', compact('data', 'selectedDate', 'sign'));
    }


    public function exportPdf(Request $request)
    {
        $query = \App\Models\LSQualityReport::query();


        $selectedDate = $request->input('filter_tanggal', now()->toDateString());

        $query->whereDate('transaction_date', $selectedDate);

        $data = $query->orderBy('time', 'asc')->get();

        $pdf = Pdf::loadView('exports.report_quality_layout_pdf', compact('data', 'selectedDate'))
            ->setPaper('a4', 'landscape');

        // Cek mode
        $mode = $request->input('mode', 'preview'); // default preview

        // if ($mode === 'download') {
        //     return $pdf->download('quality_report_' . $selectedDate . '.pdf');
        // }

        return $pdf->stream('quality_report_' . $selectedDate . '.pdf');
    }
}
