<?php

namespace App\Http\Controllers\Admin\Transport;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Bulty;
use App\Models\Company;
use App\Models\Driver;
use App\Models\LrAdvanceDetailSlip;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LrAdvanceDetailSlipController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeView();

        $query = LrAdvanceDetailSlip::with(['company', 'branch', 'vehicle', 'driver', 'items']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('slip_no', 'like', "%{$search}%")
                  ->orWhere('vehicle_number', 'like', "%{$search}%")
                  ->orWhere('driver_name', 'like', "%{$search}%")
                  ->orWhere('primary_lr_no', 'like', "%{$search}%")
                  ->orWhere('origin', 'like', "%{$search}%")
                  ->orWhere('destination', 'like', "%{$search}%")
                  ->orWhere('staff_name', 'like', "%{$search}%")
                  ->orWhereHas('items', fn($iq) => $iq->where('lr_no', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $summary = (clone $query)->selectRaw('
            COUNT(*) as total_slips,
            COALESCE(SUM(gross_advance), 0) as total_gross,
            COALESCE(SUM(hp_pump_advance), 0) as total_hp_pump,
            COALESCE(SUM(three_bulty_amount), 0) as total_three_bulty,
            COALESCE(SUM(net_advance), 0) as total_net
        ')->first();

        $slips = $query->orderByDesc('date')->orderByDesc('id')->paginate(20)->withQueryString();
        $branches = Branch::where('status', 'active')->orderBy('name')->get();

        return view('admin.transport.lr_advance_slips.index', compact('slips', 'summary', 'branches'));
    }

    public function create()
    {
        $this->authorizeCreate();

        $user = auth()->user();
        $companies = $user->hasAllCompanyAccess()
            ? Company::where('status', 'active')->orderBy('name')->get()
            : ($user->company_id ? Company::where('id', $user->company_id)->get() : collect());
        $branches = $this->accessibleBranches($user);
        $defaultParticulars = LrAdvanceDetailSlip::DEFAULT_PARTICULARS;
        $nextSlipNo = LrAdvanceDetailSlip::generateSlipNo();

        return view('admin.transport.lr_advance_slips.create', compact(
            'companies',
            'branches',
            'defaultParticulars',
            'nextSlipNo'
        ));
    }

    public function store(Request $request)
    {
        $this->authorizeCreate();

        $validated = $this->validateSlip($request);

        $slip = DB::transaction(function () use ($request, $validated) {
            $user = auth()->user();
            $itemsData = $this->prepareItems($request->input('items', []));
            $deductionsData = $this->prepareDeductions($request->input('deductions', []));
            $gross = collect($itemsData)->sum('amount');
            $hpPump = (float) ($validated['hp_pump_advance'] ?? 0);
            $threeBulty = (float) ($validated['three_bulty_amount'] ?? 0);
            $deductionsSum = collect($deductionsData)->sum('amount');
            $calculatedLess = $hpPump + $threeBulty + $deductionsSum;
            $manualLess = ($request->filled('manual_less_amount') && $request->input('manual_less_amount') !== '')
                ? (float) $validated['manual_less_amount']
                : null;
            $totalLess = $manualLess !== null ? $manualLess : $calculatedLess;
            $net = $gross - $totalLess;

            $primaryLrNo = strtoupper(trim((string) ($validated['primary_lr_no'] ?? '')));
            if ($primaryLrNo === '' && !empty($validated['primary_bulty_id'])) {
                $primaryLrNo = strtoupper(trim((string) (Bulty::withoutGlobalScope('company')->where('id', $validated['primary_bulty_id'])->value('lr_no') ?? '')));
            }

            $slip = LrAdvanceDetailSlip::create([
                'company_id' => $validated['company_id'] ?? ($user->company_id ?: session('current_company_id')),
                'branch_id' => $validated['branch_id'] ?? ($user->branch_id ?: session('current_branch_id')),
                'slip_no' => !empty($validated['slip_no']) ? $validated['slip_no'] : LrAdvanceDetailSlip::generateSlipNo(),
                'date' => $validated['date'],
                'vehicle_id' => $validated['vehicle_id'] ?? null,
                'vehicle_number' => strtoupper(trim((string) ($validated['vehicle_number'] ?? ''))),
                'driver_id' => $validated['driver_id'] ?? null,
                'driver_name' => trim((string) ($validated['driver_name'] ?? '')),
                'diesel_liter' => trim((string) ($validated['diesel_liter'] ?? 'NO')) ?: 'NO',
                'pump_location' => trim((string) ($validated['pump_location'] ?? 'NO')) ?: 'NO',
                'origin' => trim((string) ($validated['origin'] ?? '')),
                'destination' => trim((string) ($validated['destination'] ?? '')),
                'primary_bulty_id' => $validated['primary_bulty_id'] ?? null,
                'primary_lr_no' => $primaryLrNo,
                'gross_advance' => $gross,
                'hp_pump_advance' => $hpPump,
                'three_bulty_amount' => $threeBulty,
                'manual_less_amount' => $manualLess,
                'total_less_amount' => $totalLess,
                'net_advance' => $net,
                'staff_id' => $validated['staff_id'] ?? $user->id,
                'staff_name' => trim((string) ($validated['staff_name'] ?? $user->name)),
                'remarks' => $validated['remarks'] ?? null,
                'created_by' => $user->id,
            ]);

            $allItems = array_merge($itemsData, $deductionsData);
            if (!empty($allItems)) {
                $slip->allItems()->createMany($allItems);
            }

            return $slip;
        });

        return redirect()
            ->route('admin.transport.lr-advance-slips.show', $slip)
            ->with('success', "LR Advance Detail Slip ({$slip->slip_no}) created successfully.");
    }

    public function show(LrAdvanceDetailSlip $lrAdvanceSlip)
    {
        $this->authorizeView();
        $lrAdvanceSlip->load(['company', 'branch', 'vehicle', 'driver', 'primaryBulty', 'items.bulty', 'deductionItems']);

        return view('admin.transport.lr_advance_slips.show', ['slip' => $lrAdvanceSlip]);
    }

    public function edit(LrAdvanceDetailSlip $lrAdvanceSlip)
    {
        $this->authorizeEdit();
        $lrAdvanceSlip->load(['items', 'deductionItems']);

        $user = auth()->user();
        $companies = $user->hasAllCompanyAccess()
            ? Company::where('status', 'active')->orderBy('name')->get()
            : ($user->company_id ? Company::where('id', $user->company_id)->get() : collect());
        $branches = $this->accessibleBranches($user);
        $defaultParticulars = LrAdvanceDetailSlip::DEFAULT_PARTICULARS;

        return view('admin.transport.lr_advance_slips.edit', [
            'slip' => $lrAdvanceSlip,
            'companies' => $companies,
            'branches' => $branches,
            'defaultParticulars' => $defaultParticulars,
        ]);
    }

    public function update(Request $request, LrAdvanceDetailSlip $lrAdvanceSlip)
    {
        $this->authorizeEdit();

        $validated = $this->validateSlip($request, $lrAdvanceSlip->id);

        DB::transaction(function () use ($request, $validated, $lrAdvanceSlip) {
            $itemsData = $this->prepareItems($request->input('items', []));
            $deductionsData = $this->prepareDeductions($request->input('deductions', []));
            $gross = collect($itemsData)->sum('amount');
            $hpPump = (float) ($validated['hp_pump_advance'] ?? 0);
            $threeBulty = (float) ($validated['three_bulty_amount'] ?? 0);
            $deductionsSum = collect($deductionsData)->sum('amount');
            $calculatedLess = $hpPump + $threeBulty + $deductionsSum;
            $manualLess = ($request->filled('manual_less_amount') && $request->input('manual_less_amount') !== '')
                ? (float) $validated['manual_less_amount']
                : null;
            $totalLess = $manualLess !== null ? $manualLess : $calculatedLess;
            $net = $gross - $totalLess;

            $primaryLrNo = strtoupper(trim((string) ($validated['primary_lr_no'] ?? '')));
            if ($primaryLrNo === '' && !empty($validated['primary_bulty_id'])) {
                $primaryLrNo = strtoupper(trim((string) (Bulty::withoutGlobalScope('company')->where('id', $validated['primary_bulty_id'])->value('lr_no') ?? '')));
            }

            $lrAdvanceSlip->update([
                'company_id' => $validated['company_id'] ?? $lrAdvanceSlip->company_id,
                'branch_id' => $validated['branch_id'] ?? $lrAdvanceSlip->branch_id,
                'date' => $validated['date'],
                'vehicle_id' => $validated['vehicle_id'] ?? null,
                'vehicle_number' => strtoupper(trim((string) ($validated['vehicle_number'] ?? ''))),
                'driver_id' => $validated['driver_id'] ?? null,
                'driver_name' => trim((string) ($validated['driver_name'] ?? '')),
                'diesel_liter' => trim((string) ($validated['diesel_liter'] ?? 'NO')) ?: 'NO',
                'pump_location' => trim((string) ($validated['pump_location'] ?? 'NO')) ?: 'NO',
                'origin' => trim((string) ($validated['origin'] ?? '')),
                'destination' => trim((string) ($validated['destination'] ?? '')),
                'primary_bulty_id' => $validated['primary_bulty_id'] ?? null,
                'primary_lr_no' => $primaryLrNo,
                'gross_advance' => $gross,
                'hp_pump_advance' => $hpPump,
                'three_bulty_amount' => $threeBulty,
                'manual_less_amount' => $manualLess,
                'total_less_amount' => $totalLess,
                'net_advance' => $net,
                'staff_name' => trim((string) ($validated['staff_name'] ?? $lrAdvanceSlip->staff_name)),
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $lrAdvanceSlip->allItems()->delete();
            $allItems = array_merge($itemsData, $deductionsData);
            if (!empty($allItems)) {
                $lrAdvanceSlip->allItems()->createMany($allItems);
            }
        });

        return redirect()
            ->route('admin.transport.lr-advance-slips.show', $lrAdvanceSlip)
            ->with('success', "LR Advance Detail Slip ({$lrAdvanceSlip->slip_no}) updated successfully.");
    }

    public function destroy(LrAdvanceDetailSlip $lrAdvanceSlip)
    {
        $this->authorizeDelete();
        $slipNo = $lrAdvanceSlip->slip_no;
        $lrAdvanceSlip->delete();

        return redirect()
            ->route('admin.transport.lr-advance-slips.index')
            ->with('success', "LR Advance Detail Slip ({$slipNo}) deleted.");
    }

    public function searchLrs(Request $request)
    {
        $this->authorizeView();
        $term = trim((string) $request->input('term', ''));
        $vehicleId = $request->input('vehicle_id');

        $query = Bulty::withoutGlobalScope('company')
            ->with(['vehicle:id,vehicle_number', 'driver:id,name', 'originCity:id,name', 'destinationCity:id,name'])
            ->where('status', '!=', 'rejected');

        if ($term !== '') {
            $query->where('lr_no', 'like', "%{$term}%");
        }
        if ($vehicleId) {
            $query->where('vehicle_id', $vehicleId);
        }

        $bulties = $query->orderByDesc('id')->limit(20)->get()->map(function ($b) {
            return [
                'id' => $b->id,
                'lr_no' => $b->lr_no,
                'vehicle_id' => $b->vehicle_id,
                'vehicle_number' => $b->vehicle?->vehicle_number ?? $b->vehicle_number,
                'driver_id' => $b->driver_id,
                'driver_name' => $b->driver?->name ?? $b->driver_name,
                'origin' => $b->originCity?->name ?? $b->from_location ?? '',
                'destination' => $b->destinationCity?->name ?? $b->to_location ?? '',
            ];
        });

        return response()->json($bulties);
    }

    private function validateSlip(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'branch_id' => 'nullable|exists:branches,id',
            'slip_no' => 'nullable|string|max:50|unique:lr_advance_detail_slips,slip_no,' . ($ignoreId ?? 'NULL'),
            'date' => 'required|date',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'vehicle_number' => 'required|string|max:50',
            'driver_id' => 'nullable|exists:drivers,id',
            'driver_name' => 'nullable|string|max:120',
            'diesel_liter' => 'nullable|string|max:50',
            'pump_location' => 'nullable|string|max:150',
            'origin' => 'nullable|string|max:120',
            'destination' => 'nullable|string|max:120',
            'primary_bulty_id' => 'nullable|exists:bulties,id',
            'primary_lr_no' => 'nullable|string|max:80',
            'hp_pump_advance' => 'nullable|numeric|min:0',
            'three_bulty_amount' => 'nullable|numeric|min:0',
            'manual_less_amount' => 'nullable|numeric|min:0',
            'staff_id' => 'nullable|exists:users,id',
            'staff_name' => 'nullable|string|max:120',
            'remarks' => 'nullable|string|max:1000',
            'items' => 'nullable|array',
            'items.*.particular_name' => 'nullable|string|max:200',
            'items.*.amount' => 'nullable|numeric|min:0',
            'items.*.bulty_id' => 'nullable|exists:bulties,id',
            'items.*.lr_no' => 'nullable|string|max:80',
            'deductions' => 'nullable|array',
            'deductions.*.particular_name' => 'nullable|string|max:200',
            'deductions.*.amount' => 'nullable|numeric|min:0',
        ]);
    }

    private function prepareItems(array $rawItems): array
    {
        $prepared = [];
        $sort = 1;
        foreach ($rawItems as $row) {
            $name = trim((string) ($row['particular_name'] ?? ''));
            $amount = (float) ($row['amount'] ?? 0);
            $lrNo = strtoupper(trim((string) ($row['lr_no'] ?? '')));

            if ($name === '') {
                continue;
            }
            // Save all standard/custom rows (even 0 if user entered an LR or wants standard slip layout preserved,
            // or skip completely blank rows? Keeping rows with amount > 0 or lr_no != '' keeps DB clean,
            // while show() can still display standard rows or saved rows cleanly.)
            if ($amount <= 0 && $lrNo === '') {
                continue;
            }

            $bultyId = !empty($row['bulty_id']) ? (int) $row['bulty_id'] : null;
            if ($lrNo === '' && $bultyId) {
                $lrNo = strtoupper(trim((string) (Bulty::withoutGlobalScope('company')->where('id', $bultyId)->value('lr_no') ?? '')));
            }

            $prepared[] = [
                'item_type' => 'addition',
                'particular_name' => $name,
                'amount' => $amount,
                'bulty_id' => $bultyId,
                'lr_no' => $lrNo !== '' ? $lrNo : null,
                'sort_order' => $sort++,
            ];
        }

        return $prepared;
    }

    private function prepareDeductions(array $rawDeductions): array
    {
        $prepared = [];
        $sort = 1;
        foreach ($rawDeductions as $row) {
            $name = trim((string) ($row['particular_name'] ?? ''));
            $amount = (float) ($row['amount'] ?? 0);

            if ($name === '' && $amount <= 0) {
                continue;
            }
            if ($name === '') {
                $name = 'LESS / DEDUCTION';
            }

            $prepared[] = [
                'item_type' => 'deduction',
                'particular_name' => $name,
                'amount' => $amount,
                'bulty_id' => null,
                'lr_no' => null,
                'sort_order' => $sort++,
            ];
        }

        return $prepared;
    }

    private function accessibleBranches($user)
    {
        if ($user->hasAllCompanyAccess()) {
            return Branch::where('status', 'active')->orderBy('name')->get();
        }
        if ($user->isCompanyAdmin() && $user->company_id) {
            return Branch::where('company_id', $user->company_id)->where('status', 'active')->orderBy('name')->get();
        }
        if (!empty($user->assigned_branch_ids)) {
            return Branch::whereIn('id', $user->assigned_branch_ids)->where('status', 'active')->orderBy('name')->get();
        }

        return Branch::where('id', $user->branch_id)->where('status', 'active')->get();
    }

    private function authorizeView(): void
    {
        $u = auth()->user();
        if (!$u->isSuperAdmin() && !$u->isBranchManager() && !$u->can('view lr advance details') && !$u->can('view bulties') && !$u->can('view trips')) {
            abort(403, 'Unauthorized action.');
        }
    }

    private function authorizeCreate(): void
    {
        $u = auth()->user();
        if (!$u->isSuperAdmin() && !$u->isBranchManager() && !$u->can('create lr advance details') && !$u->can('create bulties') && !$u->can('create trips')) {
            abort(403, 'Unauthorized action.');
        }
    }

    private function authorizeEdit(): void
    {
        $u = auth()->user();
        if (!$u->isSuperAdmin() && !$u->isBranchManager() && !$u->can('edit lr advance details') && !$u->can('edit bulties') && !$u->can('edit trips')) {
            abort(403, 'Unauthorized action.');
        }
    }

    private function authorizeDelete(): void
    {
        $u = auth()->user();
        if (!$u->isSuperAdmin() && !$u->isBranchManager() && !$u->can('delete lr advance details') && !$u->can('delete bulties') && !$u->can('delete trips')) {
            abort(403, 'Unauthorized action.');
        }
    }
}
