<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BiltyAdvanceDetail;
use App\Models\Bulty;
use App\Models\Company;
use App\Models\Branch;
use App\Exports\Reports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class BiltyAdvanceDetailController extends Controller
{
    public function index(Request $request)
    {
        $query = BiltyAdvanceDetail::with(['builty', 'company', 'branch']);

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('bulty_id')) {
            $query->where('bulty_id', $request->bulty_id);
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $totalAdvance = (clone $query)->sum('advance_amount');
        $dateSort = $request->get('date_sort', 'latest');
        $records = (clone $query)->orderBy('date', $dateSort === 'oldest' ? 'asc' : 'desc')
            ->orderBy('id', $dateSort === 'oldest' ? 'asc' : 'desc')
            ->paginate(20)
            ->withQueryString();

        $editRecord = null;
        if ($request->filled('edit')) {
            $editRecord = BiltyAdvanceDetail::with(['builty.company', 'builty.branch', 'company', 'branch'])->find($request->edit);
        }

        $bulties = Bulty::withoutGlobalScope('company')->with(['company', 'branch'])->orderBy('id', 'desc')->limit(100)->get();
        $companies = Company::active()->get();
        $branches = Branch::active()->get();

        return view('admin.reports.bilty_advance_details', compact(
            'records',
            'totalAdvance',
            'editRecord',
            'bulties',
            'companies',
            'branches'
        ));
    }

    private function validateAdvanceRequest(Request $request): array
    {
        $validated = $request->validate([
            'bulty_id' => 'required|exists:bulties,id',
            'date' => 'required|date',
            'advance_amount' => 'required|numeric|min:0',
            'utr_number' => 'nullable|string|max:100',
            'utr_numbers' => 'nullable|array|max:4',
            'utr_numbers.*' => 'nullable|string|max:100',
            'bank_name' => 'nullable|string|max:150',
            'bank_account_no' => 'nullable|string|max:50',
            'bank_ifsc' => 'nullable|string|max:20',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $rawUtrs = $validated['utr_numbers'] ?? [];
        if (empty($rawUtrs) && !empty($validated['utr_number'])) {
            $rawUtrs = explode(',', (string) $validated['utr_number']);
        }

        $cleanUtrs = array_slice(
            array_values(array_filter(array_map(fn ($v) => trim((string) $v), $rawUtrs), fn ($v) => $v !== '')),
            0,
            4
        );

        $validated['utr_numbers'] = !empty($cleanUtrs) ? $cleanUtrs : null;
        $validated['utr_number'] = !empty($cleanUtrs) ? mb_substr(implode(', ', $cleanUtrs), 0, 100) : null;

        return $validated;
    }

    public function store(Request $request)
    {
        $validated = $this->validateAdvanceRequest($request);

        $bulty = Bulty::withoutGlobalScope('company')->findOrFail($request->bulty_id);

        $validated['company_id'] = $bulty->company_id;
        $validated['branch_id'] = $bulty->branch_id;

        $detail = BiltyAdvanceDetail::create($validated);

        // Sync total advance amount and remaining amount on LR
        $totalAdv = (float)$bulty->biltyAdvanceDetails()->sum('advance_amount');
        $bulty->update([
            'advance_amount' => $totalAdv,
            'remaining_amount' => max(0, (float)$bulty->total_amount - $totalAdv),
        ]);

        return redirect()->route('admin.reports.bilty-advance-details.index')
            ->with('success', 'Bilty Advance detail recorded successfully.');
    }

    public function update(Request $request, $id)
    {
        $record = BiltyAdvanceDetail::findOrFail($id);

        $validated = $this->validateAdvanceRequest($request);

        $bulty = Bulty::withoutGlobalScope('company')->findOrFail($request->bulty_id);

        $validated['company_id'] = $bulty->company_id;
        $validated['branch_id'] = $bulty->branch_id;

        $oldBultyId = $record->bulty_id;
        $record->update($validated);

        // Sync advance amount and remaining amount on LR(s)
        $totalAdv = (float)$bulty->biltyAdvanceDetails()->sum('advance_amount');
        $bulty->update([
            'advance_amount' => $totalAdv,
            'remaining_amount' => max(0, (float)$bulty->total_amount - $totalAdv),
        ]);

        if ($oldBultyId != $bulty->id) {
            $oldBulty = Bulty::find($oldBultyId);
            if ($oldBulty) {
                $oldAdv = (float)$oldBulty->biltyAdvanceDetails()->sum('advance_amount');
                $oldBulty->update([
                    'advance_amount' => $oldAdv,
                    'remaining_amount' => max(0, (float)$oldBulty->total_amount - $oldAdv),
                ]);
            }
        }

        return redirect()->route('admin.reports.bilty-advance-details.index')
            ->with('success', 'Bilty Advance detail updated successfully.');
    }

    public function destroy($id)
    {
        $record = BiltyAdvanceDetail::findOrFail($id);
        $bultyId = $record->bulty_id;
        $record->delete();

        $bulty = Bulty::withoutGlobalScope('company')->find($bultyId);
        if ($bulty) {
            $totalAdv = (float)$bulty->biltyAdvanceDetails()->sum('advance_amount');
            $bulty->update([
                'advance_amount' => $totalAdv,
                'remaining_amount' => max(0, (float)$bulty->total_amount - $totalAdv),
            ]);
        }

        return redirect()->route('admin.reports.bilty-advance-details.index')
            ->with('success', 'Bilty Advance detail deleted successfully.');
    }

    public function exportExcel(Request $request)
    {
        $query = BiltyAdvanceDetail::with(['builty', 'company', 'branch']);

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        if ($request->filled('bulty_id')) {
            $query->where('bulty_id', $request->bulty_id);
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $dateSort = $request->get('date_sort', 'latest');
        $records = $query->orderBy('date', $dateSort === 'oldest' ? 'asc' : 'desc')
            ->orderBy('id', $dateSort === 'oldest' ? 'asc' : 'desc')
            ->get();

        $headings = [
            'S.No.',
            'LR Number',
            'Date',
            'Company',
            'Branch',
            'Advance Amount (Rs.)',
            'UTR Number',
            'Bank Name',
            'Account No.',
            'IFSC Code',
            'Remarks',
        ];

        $data = [];
        foreach ($records as $index => $row) {
            $data[] = [
                $index + 1,
                $row->builty?->lr_no ?? '-',
                $row->date?->format('d-m-Y') ?? '-',
                $row->company?->name ?? '-',
                $row->branch?->name ?? '-',
                number_format($row->advance_amount, 2, '.', ''),
                implode(', ', $row->all_utr_numbers),
                $row->bank_name ?? '',
                $row->bank_account_no ?? '',
                $row->bank_ifsc ?? '',
                $row->remarks ?? '',
            ];
        }

        return Excel::download(
            new ReportExport($headings, $data, 'Bilty Advance Details Report'),
            'bilty_advance_details_' . date('Y-m-d') . '.xlsx'
        );
    }

    public function searchLrs(Request $request)
    {
        $term = trim((string) $request->input('q', $request->input('term', '')));
        $branchId = $request->input('branch_id');
        $perPage = 20;

        $user = auth()->user();
        $query = Bulty::withoutGlobalScope('company')
            ->with([
                'company:id,name',
                'branch:id,name',
                'consignor:id,name,phone',
                'consignee:id,name,phone',
                'vehicle:id,vehicle_number',
            ]);

        if ($user && !$user->isSuperAdmin() && !$user->isBranchManager() && $user->company_id) {
            $accessibleCompanyIds = collect([$user->company_id]);
            if (method_exists($user, 'accessibleCompanies')) {
                $accessibleCompanyIds = $accessibleCompanyIds->merge($user->accessibleCompanies()->pluck('companies.id'));
            }
            $query->whereIn('company_id', $accessibleCompanyIds->filter()->unique()->values()->all());
        }

        if (!empty($branchId) && $branchId !== 'all') {
            $query->where('branch_id', $branchId);
        }

        if ($term !== '') {
            $query->where(function ($q) use ($term) {
                $q->where('lr_no', 'like', "%{$term}%")
                    ->orWhereHas('consignor', function ($cq) use ($term) {
                        $cq->where('name', 'like', "%{$term}%")
                            ->orWhere('phone', 'like', "%{$term}%");
                    })
                    ->orWhereHas('consignee', function ($cq) use ($term) {
                        $cq->where('name', 'like', "%{$term}%")
                            ->orWhere('phone', 'like', "%{$term}%");
                    })
                    ->orWhereHas('vehicle', function ($vq) use ($term) {
                        $vq->where('vehicle_number', 'like', "%{$term}%");
                    })
                    ->orWhereHas('driver', function ($dq) use ($term) {
                        $dq->where('phone', 'like', "%{$term}%");
                    });
            });
        }

        $paginator = $query->orderByDesc('lr_date')->orderByDesc('id')->paginate($perPage);

        $results = $paginator->getCollection()->map(function ($b) {
            $companyName = $b->company?->name ?? 'No Company';
            $branchName = $b->branch?->name ?? 'No Branch';
            $lrDate = $b->lr_date ? \Carbon\Carbon::parse($b->lr_date)->format('d-m-Y') : '-';
            return [
                'id' => $b->id,
                'text' => "{$b->lr_no} ({$companyName} - {$branchName})",
                'lr_no' => $b->lr_no,
                'company_name' => $companyName,
                'branch_name' => $branchName,
                'lr_date' => $lrDate,
                'consignor' => $b->consignor?->name ?? '-',
                'consignee' => $b->consignee?->name ?? '-',
                'vehicle_number' => $b->vehicle?->vehicle_number ?? '-',
                'status' => ucfirst(str_replace('_', ' ', (string) ($b->status ?? '-'))),
            ];
        })->values();

        return response()->json([
            'results' => $results,
            'pagination' => [
                'more' => $paginator->hasMorePages(),
            ],
        ]);
    }

    public function getBultyInfo($id)
    {
        $bulty = Bulty::withoutGlobalScope('company')->with(['company', 'branch'])->find($id);

        if (!$bulty) {
            return response()->json(['error' => 'LR not found'], 444);
        }

        return response()->json([
            'id' => $bulty->id,
            'lr_no' => $bulty->lr_no,
            'company_id' => $bulty->company_id,
            'company_name' => $bulty->company?->name ?? '-',
            'branch_id' => $bulty->branch_id,
            'branch_name' => $bulty->branch?->name ?? '-',
        ]);
    }
}
