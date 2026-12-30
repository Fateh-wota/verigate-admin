<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Models\Leave;
use Carbon\CarbonPeriod;

class RecapController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);

        return view('pages.recap', $filters + [
            'logs' => $this->query($filters)->get(),
            'summary' => $this->summary($filters),
            'departments' => Employee::distinct()->orderBy('department')->pluck('department'),
        ]);
    }

    public function export(Request $request)
    {
        $filters = $this->filters($request);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $rows = [['Tanggal', 'Nama', 'Departemen', 'Masuk', 'Pulang', 'Status']];

        foreach ($this->query($filters)->get() as $log) {
            $rows[] = [
                $log->check_in_time->format('d/m/Y'),
                $log->employee->name,
                $log->employee->department,
                $log->check_in_time->format('H:i'),
                $log->check_out_time?->format('H:i') ?? '-',
                $log->status === 'LATE' ? 'Terlambat' : 'Tepat waktu',
            ];
        }

        foreach ($rows as $r => $row) {
            foreach ($row as $c => $value) {
                // Ditulis sebagai teks, jadi tidak akan dibaca sebagai rumus
                $sheet->setCellValueExplicit(chr(65 + $c) . ($r + 1), $value, DataType::TYPE_STRING);
            }

            if ($r > 0) {
                $sheet->getStyle('F' . ($r + 1))->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB($row[5] === 'Terlambat' ? 'FFDBCA' : 'C5FFCA');
            }
        }

        $last = count($rows);
        $header = $sheet->getStyle('A1:F1');
        $header->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $header->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1D4ED8');
        $sheet->getStyle("A1:F$last")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'F') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:F$last");

                $second = $spreadsheet->createSheet();
        $second->setTitle('Ringkasan');
        $second->fromArray(array_merge(
            [['Nama', 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Cuti']],
            $this->summary($filters)
        ), null, 'A1', true);
        $second->getStyle('A1:F1')->getFont()->setBold(true);

        foreach (range('A', 'F') as $column) {
            $second->getColumnDimension($column)->setAutoSize(true);
        }

        return response()->streamDownload(
            fn () => (new Xlsx($spreadsheet))->save('php://output'),
            "rekap-absensi-{$filters['from']}-sd-{$filters['to']}.xlsx"
        );
    }

        private function summary(array $filters): array
    {
        $logs = $this->query($filters)->get()->groupBy('employee_id');
        $leaves = Leave::whereDate('start_date', '<=', $filters['to'])
            ->whereDate('end_date', '>=', $filters['from'])
            ->get()->groupBy('employee_id');

        $employees = Employee::where(fn ($q) => $q->where('is_active', true)
                ->orWhereIn('id', $logs->keys()))
            ->when($filters['department'], fn ($q, $d) => $q->where('department', $d))
            ->orderBy('name')->get();

        $rows = [];
        foreach ($employees as $employee) {
            $mine = $logs->get($employee->id, collect());
            $present = $mine->map(fn ($log) => $log->check_in_time->toDateString());
            $count = ['Izin' => 0, 'Sakit' => 0, 'Cuti' => 0];

            foreach ($leaves->get($employee->id, []) as $leave) {
                $start = max($leave->start_date->toDateString(), $filters['from']);
                $end = min($leave->end_date->toDateString(), $filters['to']);

                foreach (CarbonPeriod::create($start, $end) as $day) {
                    if ($day->isWeekday() && ! $present->contains($day->toDateString())) {
                        $count[$leave->type]++;
                    }
                }
            }

            $rows[] = [$employee->name, $mine->count(), $mine->where('status', 'LATE')->count(),
                $count['Izin'], $count['Sakit'], $count['Cuti']];
        }

        return $rows;
    }

    private function filters(Request $request): array
    {
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
            'department' => ['nullable', 'string'],
        ]);

        return [
            'from' => $request->input('from') ?: today()->startOfMonth()->toDateString(),
            'to' => $request->input('to') ?: today()->toDateString(),
            'department' => $request->input('department'),
        ];
    }

    private function query(array $filters)
    {
        return Attendance::with('employee')
            ->whereBetween('date', [$filters['from'], $filters['to']])
            ->when($filters['department'], fn ($query, $department) =>
                $query->whereHas('employee', fn ($q) => $q->where('department', $department)))
            ->orderByDesc('date')
            ->orderBy('check_in_time');
    }
}