<?php

namespace App\Exports;

use App\Models\Invoice;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class InvoiceExport implements FromView, ShouldAutoSize, WithEvents
{
    protected $invoice;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }

    public function view(): View
    {
        $viewName = 'excel';
        if ($this->invoice->invoice_type === 'toll') {
            $viewName = 'toll-excel';
        } elseif ($this->invoice->template_type === 'nathdwara') {
            $viewName = 'excel_nathdwara';
        } elseif ($this->invoice->template_type === 'gypsum') {
            $viewName = 'excel_gypsum';
        }
        
        return view('admin.transport.billing.invoices.' . $viewName, [
            'invoice' => $this->invoice
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestCol = $sheet->getHighestColumn();

                $sheet->getStyle("A1:{$highestCol}{$highestRow}")
                    ->getAlignment()
                    ->setWrapText(true);

                for ($row = 1; $row <= $highestRow; $row++) {
                    $maxLines = 1;
                    foreach ($sheet->getRowIterator($row, $row) as $r) {
                        foreach ($r->getCellIterator() as $cell) {
                            $val = (string) $cell->getValue();
                            if ($val !== '') {
                                $lines = substr_count($val, "\n") + 1;
                                if ($lines > $maxLines) {
                                    $maxLines = $lines;
                                }
                            }
                        }
                    }
                    if ($maxLines > 1) {
                        $sheet->getRowDimension($row)->setRowHeight(max(18, $maxLines * 15));
                    }
                }

                $lastColDim = $sheet->getColumnDimension($highestCol);
                if ($lastColDim->getWidth() > 0 && $lastColDim->getWidth() < 22) {
                    $lastColDim->setAutoSize(false);
                    $lastColDim->setWidth(22);
                }
            },
        ];
    }
}
