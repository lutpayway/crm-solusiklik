<?php

namespace App\Exports;

use App\Models\ClientDeal;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DealsExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    protected $user;
    protected $filters;

    public function __construct(User $user, array $filters = [])
    {
        $this->user = $user;
        $this->filters = $filters;
    }

    public function query()
    {
        $query = ClientDeal::query()->forUser($this->user)->with(['lead', 'sales', 'division']);

        if (!empty($this->filters['start_date']) && !empty($this->filters['end_date'])) {
            $query->whereBetween('tanggal_transaksi', [$this->filters['start_date'], $this->filters['end_date']]);
        }

        if ($this->user->isSuperadmin() && !empty($this->filters['division_id'])) {
            $query->where('division_id', $this->filters['division_id']);
        }

        return $query->orderBy('tanggal_transaksi', 'desc');
    }

    public function headings(): array
    {
        return [
            'ID Deal',
            'Nama Lead (Klien)',
            'Instansi/Perusahaan',
            'No WhatsApp',
            'Pembelian Barang',
            'Nominal Omzet (Rp)',
            'Metode Pembayaran',
            'Tanggal Transaksi',
            'Nama Sales',
            'Divisi'
        ];
    }

    public function map($deal): array
    {
        return [
            $deal->id,
            $deal->lead->name,
            $deal->lead->instansi ?? '-',
            $deal->lead->whatsapp ?? '-',
            $deal->pembelian_barang,
            $deal->nominal_omzet,
            $deal->metode_label,
            $deal->tanggal_transaksi->format('Y-m-d'),
            $deal->sales->name,
            $deal->division->name,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}
