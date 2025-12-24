<?php

namespace App\Controllers;

use App\Models\ReportModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Reports extends BaseController
{
    protected ReportModel $reportModel;

    public function __construct()
    {
        $this->reportModel = new ReportModel();
        helper(['form', 'number']);
    }

    public function index(): string
    {
        $reports = $this->reportModel
            ->orderBy('start_date', 'DESC')
            ->findAll();

        $filters = [
            ['label' => '1 Bulan Terakhir', 'active' => true],
            ['label' => '3 Bulan Terakhir', 'active' => false],
            ['label' => 'Tanggal Custom', 'active' => false],
        ];

        $summary = $this->reportModel->getSummary($reports);

        return view('admin/reports/index', [
            'title'        => 'Laporan | Laundish',
            'pageTitle'    => 'Laporan',
            'pageSubtitle' => 'Laporan penjualan dan pendapatan',
            'active'       => 'reports',
            'filters'      => $filters,
            'reports'      => $reports,
            'summary'      => $summary,
        ]);
    }

    public function create(): string
    {
        return view('admin/reports/form', [
            'title'        => 'Tambah Laporan | Laundish',
            'pageTitle'    => 'Tambah Laporan',
            'pageSubtitle' => 'Catat laporan penjualan baru',
            'active'       => 'reports',
            'report'       => null,
            'validation'   => service('validation'),
            'formAction'   => site_url('admin/reports'),
            'formMethod'   => 'post',
        ]);
    }
    public function export()
    {
        $reports = $this->reportModel
            ->orderBy('start_date', 'DESC')
            ->findAll();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Penjualan.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";
        echo "<tr>
                <th>Kode Laporan</th>
                <th>Periode</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Pesanan</th>
                <th>Pendapatan</th>
            </tr>";

        foreach ($reports as $report) {
            echo "<tr>
                    <td>{$report['code']}</td>
                    <td>{$report['period_label']}</td>
                    <td>{$report['start_date']}</td>
                    <td>{$report['end_date']}</td>
                    <td>{$report['orders_count']}</td>
                    <td>{$report['revenue_amount']}</td>
                </tr>";
        }

        echo "</table>";
        exit;
    }

    public function store()
    {
        $data = $this->getReportPayload();

        if (!$this->reportModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->reportModel->errors());
        }

        return redirect()->to(site_url('admin/reports'))
            ->with('success', 'Data laporan berhasil ditambahkan.');
    }

    public function show(int $id): string
    {
        $report = $this->reportModel->find($id);

        if (!$report) {
            throw PageNotFoundException::forPageNotFound('Laporan tidak ditemukan.');
        }

        return view('admin/reports/show', [
            'title'        => 'Detail Laporan | Laundish',
            'pageTitle'    => 'Detail Laporan',
            'pageSubtitle' => 'Ringkasan laporan penjualan',
            'active'       => 'reports',
            'report'       => $report,
        ]);
    }

    public function edit(int $id): string
    {
        $report = $this->reportModel->find($id);

        if (!$report) {
            throw PageNotFoundException::forPageNotFound('Laporan tidak ditemukan.');
        }

        return view('admin/reports/form', [
            'title'        => 'Edit Laporan | Laundish',
            'pageTitle'    => 'Edit Laporan',
            'pageSubtitle' => 'Perbarui data laporan penjualan',
            'active'       => 'reports',
            'report'       => $report,
            'validation'   => service('validation'),
            'formAction'   => site_url("admin/reports/{$id}/update"),
            'formMethod'   => 'post',
        ]);
    }

    public function update(int $id)
    {
        $report = $this->reportModel->find($id);

        if (!$report) {
            throw PageNotFoundException::forPageNotFound('Laporan tidak ditemukan.');
        }

        $data      = $this->getReportPayload();
        $data['id'] = $id;

        if (!$this->reportModel->save($data)) {
            return redirect()->back()->withInput()->with('errors', $this->reportModel->errors());
        }

        return redirect()->to(site_url('admin/reports'))
            ->with('success', 'Data laporan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $report = $this->reportModel->find($id);

        if (!$report) {
            throw PageNotFoundException::forPageNotFound('Laporan tidak ditemukan.');
        }

        $this->reportModel->delete($id);

        return redirect()->to(site_url('admin/reports'))
            ->with('success', 'Data laporan berhasil dihapus.');
    }

    private function getReportPayload(): array
    {
        $input = $this->request->getPost();

        return [
            'code'           => trim($input['code'] ?? ''),
            'period_label'   => trim($input['period_label'] ?? ''),
            'start_date'     => $input['start_date'] ?? '',
            'end_date'       => $input['end_date'] ?? '',
            'orders_count'   => (int) ($input['orders_count'] ?? 0),
            'revenue_amount' => $this->normalizeCurrency($input['revenue_amount'] ?? '0'),
            'notes'          => trim($input['notes'] ?? ''),
        ];
    }

    private function normalizeCurrency(string $value): string
    {
        $clean = preg_replace('/[^0-9.,]/', '', $value ?? '');
        if ($clean === '') {
            return '0';
        }

        $lastComma = strrpos($clean, ',');
        $lastDot   = strrpos($clean, '.');
        $decimalPos = max($lastComma === false ? -1 : $lastComma, $lastDot === false ? -1 : $lastDot);

        if ($decimalPos === -1) {
            return str_replace(['.', ','], '', $clean);
        }

        $integer = substr($clean, 0, $decimalPos);
        $decimal = substr($clean, $decimalPos + 1);

        $integer = str_replace(['.', ','], '', $integer);
        $decimal = preg_replace('/[^0-9]/', '', $decimal);

        return $integer . '.' . $decimal;
    }
}


