<?php

namespace App\Http\Controllers\Admin\Transport;

use App\Exports\AdBlueDetailTemplateExport;
use App\Exports\FastTagTemplateExport;
use App\Exports\FuelDetailTemplateExport;
use App\Exports\OtherAmountDetailTemplateExport;
use App\Imports\AdBlueDetailImport;
use App\Imports\FastTagImport;
use App\Imports\FuelDetailImport;
use App\Imports\OtherAmountDetailImport;
use App\Exports\AdvanceDetailTemplateExport;
use App\Imports\AdvanceDetailImport;
use App\Exports\TripTemplateExport;
use App\Imports\TripImport;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdBlueCompany;
use App\Models\Bulty;
use App\Models\FuelCompany;
use App\Models\FuelPump;
use App\Models\Trip;
use App\Models\FuelPumpPayment;
use App\Models\TripFuelDetail;
use App\Models\TripAdvanceDetail;
use App\Models\Vehicle;
use App\Models\AdBlueCompanyPayment;
use App\Models\TripAdBlueDetail;
use App\Models\FastagTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('view trips') && !$user->can('view trip details') && !$user->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        $baseQuery = Bulty::where(function ($q) {
            $q->whereNotNull('material_document')->orWhereHas('trip');
        });

        $query = Bulty::with(['consignor', 'consignee', 'originCity', 'destinationCity', 'bultyItems', 'trip', 'vehicle'])
            ->where(function ($q) {
                $q->whereNotNull('material_document')->orWhereHas('trip');
            });

        if ($request->filled('search')) {
            $search = trim($request->search);
            $cleanSearch = str_replace(' ', '', $search);
            $query->where(function ($q) use ($search, $cleanSearch) {
                $q->where('lr_no', 'like', "%{$search}%")
                    ->orWhereHas('consignor', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('consignee', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('originCity', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('destinationCity', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vehicle', function ($q) use ($search, $cleanSearch) {
                        $q->where('vehicle_number', 'like', "%{$search}%")
                          ->orWhereRaw("REPLACE(vehicle_number, ' ', '') LIKE ?", ["%{$cleanSearch}%"]);
                    })
                    ->orWhereHas('driver', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });

                if (stripos('pending', $search) !== false) {
                    $q->orWhereDoesntHave('trip')
                      ->orWhereHas('trip', function ($sq) {
                          $sq->where('status', 'pending')->orWhereNull('status');
                      });
                }
                if (stripos('complete', $search) !== false) {
                    $q->orWhereHas('trip', function ($sq) {
                        $sq->where('status', 'complete');
                    });
                }
                if (stripos('reject', $search) !== false) {
                    $q->orWhereHas('trip', function ($sq) {
                        $sq->where('status', 'reject');
                    });
                }
            });
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'complete') {
                $query->whereHas('trip', function ($q) {
                    $q->where('status', 'complete');
                });
            } elseif ($status === 'reject') {
                $query->whereHas('trip', function ($q) {
                    $q->where('status', 'reject');
                });
            } elseif ($status === 'pending') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('trip')->orWhereHas('trip', function ($sq) {
                        $sq->where('status', 'pending')->orWhereNull('status');
                    });
                });
            }
        }

        $totalTrips = (clone $baseQuery)->count();
        $completedCount = (clone $baseQuery)->whereHas('trip', function ($q) {
            $q->where('status', 'complete');
        })->count();
        $rejectedCount = (clone $baseQuery)->whereHas('trip', function ($q) {
            $q->where('status', 'reject');
        })->count();
        $pendingCount = (clone $baseQuery)->where(function ($q) {
            $q->whereDoesntHave('trip')->orWhereHas('trip', function ($sq) {
                $sq->where('status', 'pending')->orWhereNull('status');
            });
        })->count();

        $statusCounts = [
            'pending' => $pendingCount,
            'complete' => $completedCount,
            'reject' => $rejectedCount,
        ];

        $dateSort = $request->get('date_sort', 'latest');
        if ($dateSort === 'oldest') {
            $query->orderBy('lr_date', 'asc')->orderBy('id', 'asc');
        } else {
            $query->orderBy('lr_date', 'desc')->orderBy('id', 'desc');
        }

        $trips = $query->paginate(15)->withQueryString();

        return view('admin.transport.trips.index', compact('trips', 'statusCounts', 'totalTrips', 'dateSort'));
    }

    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('view trips') && !$user->can('view trip details') && !$user->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        $query = Trip::with([
            'builty.consignor',
            'builty.consignee',
            'builty.originCity',
            'builty.destinationCity',
            'builty.vehicle',
            'builty.driver',
            'builty.branch',
            'builty.company',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $cleanSearch = str_replace(' ', '', $search);
            $query->where(function ($q) use ($search, $cleanSearch) {
                $q->where('trip_no', 'like', "%{$search}%")
                    ->orWhereHas('builty', function ($bq) use ($search, $cleanSearch) {
                        $bq->where('lr_no', 'like', "%{$search}%")
                            ->orWhereHas('consignor', fn($cq) => $cq->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('consignee', fn($cq) => $cq->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('vehicle', fn($vq) => $vq->where('vehicle_number', 'like', "%{$search}%")->orWhereRaw("REPLACE(vehicle_number, ' ', '') LIKE ?", ["%{$cleanSearch}%"]))
                            ->orWhereHas('driver', fn($dq) => $dq->where('name', 'like', "%{$search}%"));
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('branch_id')) {
            $query->whereHas('builty', function ($bq) use ($request) {
                $bq->where('branch_id', $request->branch_id);
            });
        }

        if ($request->filled('from_date')) {
            $query->whereHas('builty', fn($bq) => $bq->whereDate('lr_date', '>=', $request->from_date));
        }

        if ($request->filled('to_date')) {
            $query->whereHas('builty', fn($bq) => $bq->whereDate('lr_date', '<=', $request->to_date));
        }

        $dateSort = $request->get('date_sort', 'latest');
        if ($dateSort === 'oldest') {
            $query->orderBy('id', 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $trips = $query->get();

        $fileName = 'trip_records_' . date('Ymd_His') . '.xlsx';
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\TripExport($trips), $fileName);
    }

    public function show(Trip $trip)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('view trips') && !$user->can('view trip details') && !$user->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        $trip->load([
            'builty.consignor',
            'builty.consignee',
            'builty.originCity',
            'builty.destinationCity',
            'builty.bultyItems',
            'builty.vehicle',
            'builty.driver',
            'builty.branch',
            'builty.company',
            'fastTagDetails',
            'fuelDetails.fuelPump.fuelCompany',
            'otherAmountDetails',
            'adblueDetails.adBlueCompany',
            'advanceDetails'
        ]);

        return view('admin.transport.trips.show', compact('trip'));
    }

    public function create($builtyId)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('create trips') && !$user->can('create trip details') && !$user->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        $builty = Bulty::with(['consignor', 'consignee', 'originCity', 'destinationCity', 'bultyItems', 'vehicle', 'bultyDetail'])->findOrFail($builtyId);
        $fuelPumps = FuelPump::with('fuelCompany')->orderBy('name')->get();
        $fuelCompanies = FuelCompany::orderBy('name')->get();
        $adblueCompanies = AdBlueCompany::orderBy('name')->get();
        $cities = \App\Models\City::orderBy('name')->get();

        // FASTag transactions pre-population for this builty based on lr_date, delivery, and return journey
        $vehicleNumber = $builty->vehicle?->vehicle_number;
        $deliveryDateTime = $builty->delivered_at 
            ?? $builty->bultyDetail?->delivered_at
            ?? ($builty->delivery_date ? Carbon::parse($builty->delivery_date->format('Y-m-d') . ' ' . ($builty->delivery_time ?: '23:59:59')) : null);

        $startDateTime = $builty->lr_date ? Carbon::parse($builty->lr_date) : null;

        // Check if there is a next bilty for this truck to cap return journey
        $nextBuilty = $builty->vehicle_id && $builty->lr_date ? Bulty::where('vehicle_id', $builty->vehicle_id)
            ->where('id', '!=', $builty->id)
            ->where('lr_date', '>', $builty->lr_date)
            ->orderBy('lr_date', 'asc')
            ->first() : null;

        if ($deliveryDateTime) {
            $endDateTime = Carbon::parse($deliveryDateTime);
        } elseif ($nextBuilty && $nextBuilty->lr_date) {
            $nextParsed = Carbon::parse($nextBuilty->lr_date);
            $endDateTime = ($nextParsed->format('H:i:s') === '00:00:00') ? $nextParsed->endOfDay() : $nextParsed;
        } else {
            $endDateTime = now();
        }

        $fastTagTransactions = collect();
        if ($vehicleNumber && $startDateTime) {
            $thirtyDaysAgo = Carbon::now()->subDays(30)->startOfDay();

            // Only attempt API sync if the bilty range touches the 30-day window
            if ($endDateTime->gte($thirtyDaysAgo)) {
                $syncFrom = $startDateTime->lt($thirtyDaysAgo) ? $thirtyDaysAgo : $startDateTime;
                try {
                    $service = app(\App\Services\BlackBuckFastagService::class);
                    $service->syncVehicles([$vehicleNumber], $syncFrom, $endDateTime);
                } catch (\Exception $e) {
                    \Log::warning("Auto-sync FASTag error for {$vehicleNumber}: " . $e->getMessage());
                }
            }

            // Only fetch DEBIT transactions (toll deductions) from local DB
            $fastTagTransactions = FastagTransaction::forVehicle($vehicleNumber)
                ->where('transaction_type', 'DEBIT')
                ->whereBetween('transaction_date', [$startDateTime, $endDateTime])
                ->orderBy('transaction_date', 'asc')
                ->get();
        }

        $fastTagRows = $this->formatFastTagRows($fastTagTransactions, $deliveryDateTime);

        return view('admin.transport.trips.create', compact(
            'builty', 'fuelPumps', 'fuelCompanies', 'adblueCompanies', 'cities',
            'fastTagTransactions', 'fastTagRows', 'startDateTime', 'endDateTime', 'deliveryDateTime'
        ));
    }

    public function getBuiltyFastag(Request $request, $builtyId)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('create trips') && !$user->can('create trip details') && !$user->isSuperAdmin())) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $builty = Bulty::with(['vehicle', 'bultyDetail'])->findOrFail($builtyId);
        $vehicleNumber = $builty->vehicle?->vehicle_number;

        if (!$vehicleNumber) {
            return response()->json([
                'success' => false,
                'message' => 'No vehicle attached to this Bilty.',
                'transactions' => [],
            ]);
        }

        $deliveryDateTime = $builty->delivered_at 
            ?? $builty->bultyDetail?->delivered_at
            ?? ($builty->delivery_date ? Carbon::parse($builty->delivery_date->format('Y-m-d') . ' ' . ($builty->delivery_time ?: '23:59:59')) : null);

        $startDateTime = $builty->lr_date ? Carbon::parse($builty->lr_date) : null;

        // Check if there is a next bilty for this truck to cap return journey
        $nextBuilty = $builty->vehicle_id && $builty->lr_date ? Bulty::where('vehicle_id', $builty->vehicle_id)
            ->where('id', '!=', $builty->id)
            ->where('lr_date', '>', $builty->lr_date)
            ->orderBy('lr_date', 'asc')
            ->first() : null;

        if ($deliveryDateTime) {
            $endDateTime = Carbon::parse($deliveryDateTime);
        } elseif ($nextBuilty && $nextBuilty->lr_date) {
            $nextParsed = Carbon::parse($nextBuilty->lr_date);
            $endDateTime = ($nextParsed->format('H:i:s') === '00:00:00') ? $nextParsed->endOfDay() : $nextParsed;
        } else {
            $endDateTime = now();
        }

        if (!$startDateTime) {
            $startDateTime = now()->subDays(3)->startOfDay();
        }

        $thirtyDaysAgo = Carbon::now()->subDays(30)->startOfDay();
        $notice = null;

        if ($endDateTime->lt($thirtyDaysAgo)) {
            $notice = 'BlackBuck API only retains data for the last 30 days. Showing historical toll records from database for this trip.';
        } else {
            $syncFrom = $startDateTime->lt($thirtyDaysAgo) ? $thirtyDaysAgo : $startDateTime;
            if ($startDateTime->lt($thirtyDaysAgo)) {
                $notice = 'Note: Trip start date is older than 30 days. Live sync was limited to the last 30 days by BlackBuck API.';
            }
            try {
                $service = app(\App\Services\BlackBuckFastagService::class);
                $service->syncVehicles([$vehicleNumber], $syncFrom, $endDateTime);
            } catch (\Exception $e) {
                \Log::warning("Live FASTag sync error for {$vehicleNumber}: " . $e->getMessage());
            }
        }

        // Only fetch DEBIT transactions (toll deductions)
        $transactions = FastagTransaction::forVehicle($vehicleNumber)
            ->where('transaction_type', 'DEBIT')
            ->whereBetween('transaction_date', [$startDateTime, $endDateTime])
            ->orderBy('transaction_date', 'asc')
            ->get();

        $formatted = $this->formatFastTagRows($transactions, $deliveryDateTime);
        $totalAmount = collect($formatted)->sum('amount');

        return response()->json([
            'success' => true,
            'vehicle_number' => $vehicleNumber,
            'from_time' => $startDateTime->format('d M Y, h:i A'),
            'to_time' => $endDateTime->format('d M Y, h:i A'),
            'total_amount' => $totalAmount,
            'count' => count($formatted),
            'notice' => $notice,
            'transactions' => $formatted,
        ]);
    }

    /**
     * Format and pair FASTag toll transactions by location in ascending date order:
     * - Transactions are always sorted ascending by transaction_date.
     * - Detects where the return journey starts (via deliveryDateTime, or largest halt gap before first repeated plaza).
     * - First occurrence of a location before return start is One Way; subsequent occurrence of the same location is merged as Return.
     * - Any single-entry location occurring at or after return start is marked as Return.
     */
    protected function formatFastTagRows($transactions, $deliveryDateTime = null): array
    {
        $sortedTxns = collect($transactions)
            ->sortBy(fn ($t) => $t->transaction_date ? $t->transaction_date->timestamp : 0)
            ->values();

        $seenLocs = [];
        $firstRepeatIdx = null;
        $deliveryReturnIdx = null;
        $locKeys = [];

        foreach ($sortedTxns as $i => $txn) {
            $plazaName = $txn->toll_plaza_name;
            $raw = is_array($txn->raw_response) ? $txn->raw_response : [];
            if (empty($plazaName) || $plazaName === 'Unknown Plaza') {
                $plazaName = !empty($raw['entity_id']) ? "FASTag Toll ({$raw['entity_id']})" : 'FASTag Toll';
            }
            $plazaCode = $raw['plaza_code'] ?? null;
            $normalizedName = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', $plazaName)));
            $locKey = $plazaCode ? 'code_' . $plazaCode : 'name_' . $normalizedName;
            $locKeys[$i] = ['key' => $locKey, 'name' => $plazaName];

            if ($deliveryReturnIdx === null && $deliveryDateTime && $txn->transaction_date && $txn->transaction_date->gt($deliveryDateTime)) {
                $deliveryReturnIdx = $i;
            }
            if ($firstRepeatIdx === null && isset($seenLocs[$locKey])) {
                $firstRepeatIdx = $i;
            }
            $seenLocs[$locKey] = true;
        }

        $detectedReturnIdx = null;
        if ($firstRepeatIdx !== null) {
            $maxGap = -1;
            $maxGapIdx = $firstRepeatIdx;
            for ($i = 1; $i <= $firstRepeatIdx; $i++) {
                $prevTs = $sortedTxns[$i - 1]->transaction_date?->timestamp;
                $currTs = $sortedTxns[$i]->transaction_date?->timestamp;
                if ($prevTs && $currTs) {
                    $gap = $currTs - $prevTs;
                    if ($gap > $maxGap) {
                        $maxGap = $gap;
                        $maxGapIdx = $i;
                    }
                }
            }
            // If there is a halt/unloading gap >= 3 hours before the first repeated plaza, return started right after that halt
            $detectedReturnIdx = ($maxGap >= 10800) ? $maxGapIdx : $firstRepeatIdx;
        }

        if ($deliveryReturnIdx !== null && $detectedReturnIdx !== null) {
            $returnStartIdx = min($deliveryReturnIdx, $detectedReturnIdx);
        } else {
            $returnStartIdx = $deliveryReturnIdx ?? $detectedReturnIdx;
        }

        $rows = [];
        $locationIndexMap = [];

        foreach ($sortedTxns as $i => $txn) {
            $plazaName = $locKeys[$i]['name'];
            $locKey = $locKeys[$i]['key'];

            $isAfterDelivery = $deliveryDateTime && $txn->transaction_date && $txn->transaction_date->gt($deliveryDateTime);
            $amount = (float)$txn->amount;
            $txnTime = $txn->transaction_date ? $txn->transaction_date->format('Y-m-d H:i') : '';
            $txnId = (string)($txn->transaction_id ?? '');

            // If this same location has already been seen on this trip, pair into the same row as Return
            if (isset($locationIndexMap[$locKey])) {
                $idx = $locationIndexMap[$locKey];
                $rows[$idx]['return'] = (float)$rows[$idx]['return'] + $amount;
                $rows[$idx]['amount'] = (float)$rows[$idx]['one_way'] + (float)$rows[$idx]['return'];
                $rows[$idx]['has_return'] = true;
                $rows[$idx]['description'] = $rows[$idx]['location'] . ' (Round Trip)';
                if ($txnId && !str_contains($rows[$idx]['transaction_id'], $txnId)) {
                    $rows[$idx]['transaction_id'] .= ($rows[$idx]['transaction_id'] ? ', ' : '') . $txnId;
                }
            } else {
                $isReturn = ($returnStartIdx !== null && $i >= $returnStartIdx) || $isAfterDelivery;
                $row = [
                    'transaction_time' => $txnTime,
                    'amount' => $amount,
                    'location' => $plazaName,
                    'description' => $plazaName . ($isReturn ? ' (Return)' : ' (One Way)'),
                    'transaction_id' => $txnId,
                    'one_way' => $isReturn ? 0.0 : $amount,
                    'return' => $isReturn ? $amount : 0.0,
                    'is_return' => $isReturn,
                    'has_return' => $isReturn,
                ];
                $rows[] = $row;
                $locationIndexMap[$locKey] = count($rows) - 1;
            }
        }

        return $rows;
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('create trips') && !$user->can('create trip details') && !$user->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }
        $validated = $request->validate([
            'builty_id' => 'required|exists:bulties,id|unique:trips,builty_id',
            'status' => 'nullable|in:pending,complete,reject',
            'fasttag_total_amount' => 'nullable|numeric|min:0',
            'fuel_amount' => 'nullable|numeric|min:0',
            'other_amount' => 'nullable|numeric|min:0',
            'adblue_total_amount' => 'nullable|numeric|min:0',
            'advance_total_amount' => 'nullable|numeric|min:0',

            'fast_tag_details' => 'nullable|array',
            'fast_tag_details.*.transaction_time' => 'nullable|string|max:50',
            'fast_tag_details.*.amount' => 'nullable|numeric|min:0',
            'fast_tag_details.*.description' => 'nullable|string|max:255',
            'fast_tag_details.*.transaction_id' => 'nullable|string|max:255',
            'fast_tag_details.*.location' => 'nullable|string|max:255',
            'fast_tag_details.*.one_way' => 'nullable|numeric|min:0',
            'fast_tag_details.*.return' => 'nullable|numeric|min:0',

            'fuel_details' => 'nullable|array',
            'fuel_details.*.date' => "nullable|date|before_or_equal:9999-12-31",
            'fuel_details.*.fuel_company_id' => 'nullable|exists:fuel_companies,id',
            'fuel_details.*.fuel_pump_id' => 'nullable|exists:fuel_pumps,id',
            'fuel_details.*.quantity' => 'nullable|numeric|min:0',
            'fuel_details.*.rate' => 'nullable|numeric|min:0',
            'fuel_details.*.amount' => 'nullable|numeric|min:0',
            'fuel_details.*.km' => 'nullable|numeric|min:0',
            'fuel_details.*.payment_type' => 'nullable|string|in:credit,debit,cash',
            'fuel_details.*.remark' => 'nullable|string|max:500',

            'adblue_details' => 'nullable|array',
            'adblue_details.*.date' => "nullable|date|before_or_equal:9999-12-31",
            'adblue_details.*.adblue_company_id' => 'nullable|exists:adblue_companies,id',
            'adblue_details.*.quantity' => 'nullable|numeric|min:0',
            'adblue_details.*.rate' => 'nullable|numeric|min:0',
            'adblue_details.*.amount' => 'nullable|numeric|min:0',
            'adblue_details.*.km' => 'nullable|numeric|min:0',
            'adblue_details.*.payment_type' => 'nullable|string|in:credit,debit,cash',

            'other_details' => 'nullable|array',
            'other_details.*.title' => 'nullable|string|max:255',
            'other_details.*.amount' => 'nullable|numeric|min:0',
            'other_details.*.date' => "nullable|date|before_or_equal:9999-12-31",
            'other_details.*.remark' => 'nullable|string|max:500',

            'advance_details' => 'nullable|array',
            'advance_details.*.date' => "nullable|date|before_or_equal:9999-12-31",
            'advance_details.*.fuel_company_id' => 'nullable|exists:fuel_companies,id',
            'advance_details.*.fuel_pump_id' => 'nullable|exists:fuel_pumps,id',
            'advance_details.*.payment_type' => 'nullable|string|in:credit,debit,cash',
            'advance_details.*.advance_amount' => 'nullable|numeric|min:0',
            'advance_details.*.remark' => 'nullable|string|max:500',
        ]);

        $trip = DB::transaction(function () use ($validated, $request) {
            $trip = Trip::create([
                'builty_id' => $validated['builty_id'],
                'fasttag_total_amount' => $validated['fasttag_total_amount'] ?? 0,
                'fuel_amount' => $validated['fuel_amount'] ?? 0,
                'other_amount' => $validated['other_amount'] ?? 0,
                'adblue_total_amount' => $validated['adblue_total_amount'] ?? 0,
                'advance_total_amount' => $validated['advance_total_amount'] ?? 0,
                'status' => $validated['status'] ?? 'pending',
            ]);

            if ($request->has('fast_tag_details')) {
                foreach ($request->fast_tag_details as $detail) {
                    $tollOneWay = (float)($detail['one_way'] ?? 0);
                    $tollReturn = (float)($detail['return'] ?? 0);
                    $tollAmount = (float)($detail['amount'] ?? 0);
                    if ($tollAmount > 0 || $tollOneWay > 0 || $tollReturn > 0 || !empty($detail['location']) || !empty($detail['transaction_id'])) {
                        $trip->fastTagDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'transaction_time' => $this->parseDatetime($detail['transaction_time'] ?? null),
                            'amount' => $tollAmount > 0 ? $tollAmount : ($tollOneWay + $tollReturn),
                            'description' => $detail['description'] ?? null,
                            'transaction_id' => $detail['transaction_id'] ?? null,
                            'location' => $detail['location'] ?? null,
                            'one_way' => $tollOneWay,
                            'return' => $tollReturn,
                        ]);
                    }
                }
            }

            if ($request->has('fuel_details')) {
                foreach ($request->fuel_details as $detail) {
                    if (!empty($detail['fuel_pump_id'])) {
                        $trip->fuelDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'date' => $detail['date'] ?? null,
                            'fuel_company_id' => $detail['fuel_company_id'] ?? null,
                            'fuel_pump_id' => $detail['fuel_pump_id'],
                            'quantity' => $detail['quantity'] ?? 0,
                            'rate' => $detail['rate'] ?? 0,
                            'amount' => $detail['amount'] ?? 0,
                            'km' => $detail['km'] ?? 0,
                            'payment_type' => $detail['payment_type'] ?? null,
                            'remark' => $detail['remark'] ?? null,
                        ]);
                    }
                }
            }

            if ($request->has('adblue_details')) {
                foreach ($request->adblue_details as $detail) {
                    if (!empty($detail['adblue_company_id'])) {
                        $trip->adblueDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'date' => $detail['date'] ?? null,
                            'adblue_company_id' => $detail['adblue_company_id'],
                            'quantity' => $detail['quantity'] ?? 0,
                            'rate' => $detail['rate'] ?? 0,
                            'amount' => $detail['amount'] ?? 0,
                            'km' => $detail['km'] ?? 0,
                            'payment_type' => $detail['payment_type'] ?? null,
                        ]);
                    }
                }
            }

            if ($request->has('other_details')) {
                foreach ($request->other_details as $detail) {
                    if (!empty($detail['title'])) {
                        $trip->otherAmountDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'title' => $detail['title'],
                            'amount' => $detail['amount'] ?? 0,
                            'date' => $detail['date'] ?? null,
                            'remark' => $detail['remark'] ?? null,
                        ]);
                    }
                }
            }

            if ($request->has('advance_details')) {
                foreach ($request->advance_details as $detail) {
                    if (!empty($detail['fuel_pump_id'])) {
                        $trip->advanceDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'date' => $detail['date'] ?? null,
                            'fuel_company_id' => $detail['fuel_company_id'] ?? null,
                            'fuel_pump_id' => $detail['fuel_pump_id'],
                            'advance_amount' => $detail['advance_amount'] ?? 0,
                            'payment_type' => $detail['payment_type'] ?? null,
                            'remark' => $detail['remark'] ?? null,
                        ]);
                    }
                }
            }

            return $trip;
        });

        return redirect()->route('admin.transport.trips.index')
            ->with('success', 'Trip created successfully.');
    }

    public function edit(Trip $trip)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('edit trips') && !$user->can('edit trip details') && !$user->isSuperAdmin())) {
            if ($user && ($user->can('view trips') || $user->can('view trip details'))) {
                return redirect()->route('admin.transport.trips.show', $trip->id);
            }
            abort(403, 'Unauthorized action.');
        }

        $trip->load(['builty.consignor', 'builty.consignee', 'builty.originCity', 'builty.destinationCity', 'builty.bultyItems', 'fastTagDetails', 'fuelDetails.fuelPump', 'otherAmountDetails', 'adblueDetails', 'advanceDetails']);
        $fuelPumps = FuelPump::with('fuelCompany')->orderBy('name')->get();
        $fuelCompanies = FuelCompany::orderBy('name')->get();
        $adblueCompanies = AdBlueCompany::orderBy('name')->get();
        $cities = \App\Models\City::orderBy('name')->get();

        return view('admin.transport.trips.edit', compact('trip', 'fuelPumps', 'fuelCompanies', 'adblueCompanies', 'cities'));
    }

    public function update(Request $request, Trip $trip)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('edit trips') && !$user->can('edit trip details') && !$user->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }
        $validated = $request->validate([
            'status' => 'nullable|in:pending,complete,reject',
            'fasttag_total_amount' => 'nullable|numeric|min:0',
            'fuel_amount' => 'nullable|numeric|min:0',
            'other_amount' => 'nullable|numeric|min:0',
            'adblue_total_amount' => 'nullable|numeric|min:0',
            'advance_total_amount' => 'nullable|numeric|min:0',

            'fast_tag_details' => 'nullable|array',
            'fast_tag_details.*.transaction_time' => 'nullable|string|max:50',
            'fast_tag_details.*.amount' => 'nullable|numeric|min:0',
            'fast_tag_details.*.description' => 'nullable|string|max:255',
            'fast_tag_details.*.transaction_id' => 'nullable|string|max:255',
            'fast_tag_details.*.location' => 'nullable|string|max:255',
            'fast_tag_details.*.one_way' => 'nullable|numeric|min:0',
            'fast_tag_details.*.return' => 'nullable|numeric|min:0',

            'fuel_details' => 'nullable|array',
            'fuel_details.*.date' => "nullable|date|before_or_equal:9999-12-31",
            'fuel_details.*.fuel_company_id' => 'nullable|exists:fuel_companies,id',
            'fuel_details.*.fuel_pump_id' => 'nullable|exists:fuel_pumps,id',
            'fuel_details.*.quantity' => 'nullable|numeric|min:0',
            'fuel_details.*.rate' => 'nullable|numeric|min:0',
            'fuel_details.*.amount' => 'nullable|numeric|min:0',
            'fuel_details.*.km' => 'nullable|numeric|min:0',
            'fuel_details.*.payment_type' => 'nullable|string|in:credit,debit,cash',
            'fuel_details.*.remark' => 'nullable|string|max:500',

            'adblue_details' => 'nullable|array',
            'adblue_details.*.date' => "nullable|date|before_or_equal:9999-12-31",
            'adblue_details.*.adblue_company_id' => 'nullable|exists:adblue_companies,id',
            'adblue_details.*.quantity' => 'nullable|numeric|min:0',
            'adblue_details.*.rate' => 'nullable|numeric|min:0',
            'adblue_details.*.amount' => 'nullable|numeric|min:0',
            'adblue_details.*.km' => 'nullable|numeric|min:0',
            'adblue_details.*.payment_type' => 'nullable|string|in:credit,debit,cash',

            'other_details' => 'nullable|array',
            'other_details.*.title' => 'nullable|string|max:255',
            'other_details.*.amount' => 'nullable|numeric|min:0',
            'other_details.*.date' => "nullable|date|before_or_equal:9999-12-31",
            'other_details.*.remark' => 'nullable|string|max:500',

            'advance_details' => 'nullable|array',
            'advance_details.*.date' => "nullable|date|before_or_equal:9999-12-31",
            'advance_details.*.fuel_company_id' => 'nullable|exists:fuel_companies,id',
            'advance_details.*.fuel_pump_id' => 'nullable|exists:fuel_pumps,id',
            'advance_details.*.payment_type' => 'nullable|string|in:credit,debit,cash',
            'advance_details.*.advance_amount' => 'nullable|numeric|min:0',
            'advance_details.*.remark' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($trip, $validated, $request) {
            $trip->update([
                'fasttag_total_amount' => $validated['fasttag_total_amount'] ?? 0,
                'fuel_amount' => $validated['fuel_amount'] ?? 0,
                'other_amount' => $validated['other_amount'] ?? 0,
                'adblue_total_amount' => $validated['adblue_total_amount'] ?? 0,
                'advance_total_amount' => $validated['advance_total_amount'] ?? 0,
                'status' => $validated['status'] ?? $trip->status,
            ]);

            $trip->fastTagDetails()->delete();
            if ($request->has('fast_tag_details')) {
                foreach ($request->fast_tag_details as $detail) {
                    $tollOneWay = (float)($detail['one_way'] ?? 0);
                    $tollReturn = (float)($detail['return'] ?? 0);
                    $tollAmount = (float)($detail['amount'] ?? 0);
                    if ($tollAmount > 0 || $tollOneWay > 0 || $tollReturn > 0 || !empty($detail['location']) || !empty($detail['transaction_id'])) {
                        $trip->fastTagDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'transaction_time' => $this->parseDatetime($detail['transaction_time'] ?? null),
                            'amount' => $tollAmount > 0 ? $tollAmount : ($tollOneWay + $tollReturn),
                            'description' => $detail['description'] ?? null,
                            'transaction_id' => $detail['transaction_id'] ?? null,
                            'location' => $detail['location'] ?? null,
                            'one_way' => $tollOneWay,
                            'return' => $tollReturn,
                        ]);
                    }
                }
            }

            $trip->fuelDetails()->delete();
            if ($request->has('fuel_details')) {
                foreach ($request->fuel_details as $detail) {
                    if (!empty($detail['fuel_pump_id'])) {
                        $trip->fuelDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'date' => $detail['date'] ?? null,
                            'fuel_company_id' => $detail['fuel_company_id'] ?? null,
                            'fuel_pump_id' => $detail['fuel_pump_id'],
                            'quantity' => $detail['quantity'] ?? 0,
                            'rate' => $detail['rate'] ?? 0,
                            'amount' => $detail['amount'] ?? 0,
                            'km' => $detail['km'] ?? 0,
                            'payment_type' => $detail['payment_type'] ?? null,
                            'remark' => $detail['remark'] ?? null,
                        ]);
                    }
                }
            }

            $trip->adblueDetails()->delete();
            if ($request->has('adblue_details')) {
                foreach ($request->adblue_details as $detail) {
                    if (!empty($detail['adblue_company_id'])) {
                        $trip->adblueDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'date' => $detail['date'] ?? null,
                            'adblue_company_id' => $detail['adblue_company_id'],
                            'quantity' => $detail['quantity'] ?? 0,
                            'rate' => $detail['rate'] ?? 0,
                            'amount' => $detail['amount'] ?? 0,
                            'km' => $detail['km'] ?? 0,
                            'payment_type' => $detail['payment_type'] ?? null,
                        ]);
                    }
                }
            }

            $trip->otherAmountDetails()->delete();
            if ($request->has('other_details')) {
                foreach ($request->other_details as $detail) {
                    if (!empty($detail['title'])) {
                        $trip->otherAmountDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'title' => $detail['title'],
                            'amount' => $detail['amount'] ?? 0,
                            'date' => $detail['date'] ?? null,
                            'remark' => $detail['remark'] ?? null,
                        ]);
                    }
                }
            }

            $trip->advanceDetails()->delete();
            if ($request->has('advance_details')) {
                foreach ($request->advance_details as $detail) {
                    if (!empty($detail['fuel_pump_id'])) {
                        $trip->advanceDetails()->create([
                            'builty_id' => $trip->builty_id,
                            'date' => $detail['date'] ?? null,
                            'fuel_company_id' => $detail['fuel_company_id'] ?? null,
                            'fuel_pump_id' => $detail['fuel_pump_id'],
                            'advance_amount' => $detail['advance_amount'] ?? 0,
                            'payment_type' => $detail['payment_type'] ?? null,
                            'remark' => $detail['remark'] ?? null,
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.transport.trips.index')
            ->with('success', 'Trip updated successfully.');
    }

    public function toggleStatus(Request $request, Trip $trip)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('edit trips') && !$user->can('edit trip details') && !$user->isSuperAdmin())) {
            return response()->json(['message' => 'Unauthorized action.'], 403);
        }

        $newStatus = $request->input('status', 'pending');
        if (!in_array($newStatus, ['pending', 'complete', 'reject'])) {
            $newStatus = 'pending';
        }
        $trip->update(['status' => $newStatus]);

        return response()->json(['status' => $newStatus]);
    }

    public function destroy(Trip $trip)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('delete trips') && !$user->can('delete trip details') && !$user->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        DB::transaction(function () use ($trip) {
            $trip->fastTagDetails()->delete();
            $trip->fuelDetails()->delete();
            $trip->adblueDetails()->delete();
            $trip->otherAmountDetails()->delete();
            $trip->advanceDetails()->delete();
            $trip->delete();
        });

        return redirect()->route('admin.transport.trips.index')
            ->with('success', 'Trip deleted successfully.');
    }

    private function authorizeImportAction()
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }
        if ($user->isSuperAdmin()) {
            return true;
        }
        return $user->can('create trips') || $user->can('create trip details')
            || $user->can('edit trips') || $user->can('edit trip details')
            || $user->can('import trip data');
    }

    public function downloadTemplate()
    {
        if (!$this->authorizeImportAction()) {
            abort(403, 'Unauthorized action.');
        }

        ActivityLog::log('trip_template_downloaded', 'Downloaded trip import template');
        return Excel::download(new TripTemplateExport, 'trip_import_template.xlsx');
    }

    public function import(Request $request)
    {
        if (!$this->authorizeImportAction()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        $import = new TripImport;
        try {
            Excel::import($import, $request->file('file'));
            $imported = $import->getImportedCount();
            $updated = $import->getUpdatedCount();
            $skipped = $import->getSkippedCount();
            $unmatched = $import->getUnmatchedLrs();
            $failures = $import->getFailures();
            $headings = $import->getHeadings();

            $parts = [];
            if ($imported > 0) $parts[] = "{$imported} trip(s) created";
            if ($updated > 0) $parts[] = "{$updated} trip(s) updated";
            if ($skipped > 0) $parts[] = "{$skipped} row(s) skipped";

            $message = !empty($parts) ? implode(', ', $parts) . ' successfully.' : 'No rows processed.';

            if (!empty($unmatched)) {
                $uniqueUnmatched = array_unique($unmatched);
                $preview = implode(', ', array_slice($uniqueUnmatched, 0, 5));
                if (count($uniqueUnmatched) > 5) {
                    $preview .= ' ... and ' . (count($uniqueUnmatched) - 5) . ' more';
                }
                $message .= " Unmatched LR(s): {$preview}.";
            }

            if (!empty($failures)) {
                $errs = [];
                foreach ($failures as $f) {
                    $errs[] = "Row {$f->row()}: " . implode(', ', $f->errors());
                }
                $message .= ' Validation errors: ' . implode(' | ', array_slice($errs, 0, 5));
            }

            if ($imported === 0 && $updated === 0 && $skipped === 0 && empty($failures)) {
                $message .= ' No data found. Detected headers: ' . (!empty($headings) ? implode(', ', $headings) : 'none');
            }

            ActivityLog::log('trips_imported', "Imported trips from Excel: {$imported} created, {$updated} updated, {$skipped} skipped");
            return redirect()->route('admin.transport.trips.index')->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->route('admin.transport.trips.index')->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    public function downloadFastTagTemplate()
    {
        if (!$this->authorizeImportAction()) {
            abort(403, 'Unauthorized action.');
        }
        return Excel::download(new FastTagTemplateExport, 'fast_tag_import_template.xlsx');
    }

    public function importFastTag(Request $request)
    {
        if (!$this->authorizeImportAction()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        try {
            $import = new FastTagImport;
            $rows = Excel::toArray($import, $request->file('file'));

            $data = [];
            if (!empty($rows[0])) {
                foreach ($rows[0] as $row) {
                    $time = $this->parseDatetime($row['transaction_time'] ?? null);
                    $oneWay = floatval($row['one_way'] ?? 0);
                    $return = floatval($row['return'] ?? 0);
                    $amount = $oneWay + $return;

                    $data[] = [
                        'transaction_time' => $time,
                        'amount' => $amount,
                        'description' => $row['description'] ?? null,
                        'transaction_id' => $row['transaction_id'] ?? null,
                        'location' => $row['location'] ?? null,
                        'one_way' => $oneWay,
                        'return' => $return,
                    ];
                }
            }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function downloadFuelDetailTemplate()
    {
        if (!$this->authorizeImportAction()) {
            abort(403, 'Unauthorized action.');
        }
        return Excel::download(new FuelDetailTemplateExport, 'fuel_detail_import_template.xlsx');
    }

    public function importFuelDetail(Request $request)
    {
        if (!$this->authorizeImportAction()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        $defaultCompanyId = $request->input('fuel_company_id');
        $defaultPumpId = $request->input('fuel_pump_id');

        try {
            $import = new FuelDetailImport;
            $rows = Excel::toArray($import, $request->file('file'));

            $data = [];
            if (!empty($rows[0])) {
                foreach ($rows[0] as $row) {
                    $date = null;
                    if (!empty($row['date'])) {
                        $date = is_numeric($row['date'])
                            ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date'])->format('Y-m-d')
                            : Carbon::parse($row['date'])->format('Y-m-d');
                    }
                    $data[] = [
                        'date' => $date,
                        'fuel_company_id' => $defaultCompanyId ?: null,
                        'fuel_pump_id' => $defaultPumpId ?: null,
                        'quantity' => $row['quantity'] ?? 0,
                        'rate' => $row['rate'] ?? 0,
                        'amount' => $row['amount'] ?? 0,
                        'km' => $row['km'] ?? 0,
                    ];
                }
            }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function downloadAdBlueDetailTemplate()
    {
        if (!$this->authorizeImportAction()) {
            abort(403, 'Unauthorized action.');
        }
        return Excel::download(new AdBlueDetailTemplateExport, 'adblue_detail_import_template.xlsx');
    }

    public function importAdBlueDetail(Request $request)
    {
        if (!$this->authorizeImportAction()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        $defaultCompanyId = $request->input('adblue_company_id');

        try {
            $import = new AdBlueDetailImport;
            $rows = Excel::toArray($import, $request->file('file'));

            $data = [];
            if (!empty($rows[0])) {
                foreach ($rows[0] as $row) {
                    $date = null;
                    if (!empty($row['date'])) {
                        $date = is_numeric($row['date'])
                            ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date'])->format('Y-m-d')
                            : Carbon::parse($row['date'])->format('Y-m-d');
                    }
                    $data[] = [
                        'date' => $date,
                        'adblue_company_id' => $defaultCompanyId ?: null,
                        'quantity' => $row['quantity'] ?? 0,
                        'rate' => $row['rate'] ?? 0,
                        'amount' => $row['amount'] ?? 0,
                        'km' => $row['km'] ?? 0,
                        'payment_type' => $row['payment_type'] ?? null,
                    ];
                }
            }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function downloadOtherAmountDetailTemplate()
    {
        if (!$this->authorizeImportAction()) {
            abort(403, 'Unauthorized action.');
        }
        return Excel::download(new OtherAmountDetailTemplateExport, 'other_amount_detail_import_template.xlsx');
    }

    public function importOtherAmountDetail(Request $request)
    {
        if (!$this->authorizeImportAction()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        try {
            $import = new OtherAmountDetailImport;
            $rows = Excel::toArray($import, $request->file('file'));

            $data = [];
            if (!empty($rows[0])) {
                foreach ($rows[0] as $row) {
                    $date = null;
                    if (!empty($row['date'])) {
                        $date = is_numeric($row['date'])
                            ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date'])->format('Y-m-d')
                            : Carbon::parse($row['date'])->format('Y-m-d');
                    }
                    $data[] = [
                        'title' => $row['title'] ?? '',
                        'amount' => $row['amount'] ?? 0,
                        'date' => $date,
                        'remark' => $row['remark'] ?? '',
                    ];
                }
            }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function downloadAdvanceDetailTemplate()
    {
        if (!$this->authorizeImportAction()) {
            abort(403, 'Unauthorized action.');
        }
        return Excel::download(new AdvanceDetailTemplateExport, 'advance_detail_import_template.xlsx');
    }

    public function importAdvanceDetail(Request $request)
    {
        if (!$this->authorizeImportAction()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $request->validate(['file' => 'required|mimes:xlsx,xls,csv']);

        $defaultCompanyId = $request->input('fuel_company_id');
        $defaultPumpId = $request->input('fuel_pump_id');

        try {
            $import = new AdvanceDetailImport;
            $rows = Excel::toArray($import, $request->file('file'));

            $data = [];
            if (!empty($rows[0])) {
                foreach ($rows[0] as $row) {
                    $date = null;
                    if (!empty($row['date'])) {
                        $date = is_numeric($row['date'])
                            ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date'])->format('Y-m-d')
                            : Carbon::parse($row['date'])->format('Y-m-d');
                    }
                    $data[] = [
                        'date' => $date,
                        'fuel_company_id' => $defaultCompanyId ?: null,
                        'fuel_pump_id' => $defaultPumpId ?: null,
                        'advance_amount' => $row['advance_amount'] ?? 0,
                        'payment_type' => $row['payment_type'] ?? null,
                        'remark' => $row['remark'] ?? '',
                    ];
                }
            }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function getPumpsByCompany($companyId)
    {
        if (!FuelCompany::where('id', $companyId)->exists()) {
            return response()->json(['success' => false, 'message' => 'Company not found.'], 404);
        }

        $pumps = FuelPump::where('fuel_company_id', $companyId)->orderBy('name')->get(['id', 'name']);
        return response()->json($pumps);
    }

    private function parseDatetime($value)
    {
        if (!$value) return null;
        try {
            return Carbon::createFromFormat('d-M-y h:i A', $value)->format('Y-m-d H:i');
        } catch (\Exception $e) {
            try {
                return Carbon::parse($value)->format('Y-m-d H:i');
            } catch (\Exception $e) {
                return $value;
            }
        }
    }

    public function fuelOutstanding(Request $request)
    {
        if (!auth()->user()->can('view fuel outstanding')) {
            abort(403, 'Unauthorized action.');
        }

        $vehicleList = Vehicle::orderBy('vehicle_number')->get();
        $fuelCompanies = FuelCompany::orderBy('name')->get();
        $fuelPumps = FuelPump::with('fuelCompany')->orderBy('name')->get();
        
        $user = auth()->user();
        if ($user && $user->hasAllCompanyAccess()) {
            $companies = \App\Models\Company::orderBy('name')->get();
        } elseif ($user && $user->company_id) {
            $companies = \App\Models\Company::where('id', $user->company_id)->get();
        } else {
            $companies = \App\Models\Company::orderBy('name')->get();
        }

        $targetCompanyId = $request->filled('company_id') ? $request->company_id : (session('current_company_id') && session('current_company_id') !== 'all' ? session('current_company_id') : null);

        // 1. Calculate Opening Balances if date_from is set
        $openingBalancesMap = [];
        $openingBalanceAll = 0.0;

        if ($request->filled('date_from')) {
            $opFuelQuery = TripFuelDetail::query()->where('payment_type', 'credit')->where('date', '<', $request->date_from);
            $opAdvanceQuery = TripAdvanceDetail::query()->where(function ($q) { $q->whereNull('payment_type')->orWhere('payment_type', 'credit'); })->where('date', '<', $request->date_from);
            $opPaymentQuery = FuelPumpPayment::query()->withoutGlobalScope('company')->where('date', '<', $request->date_from);

            if ($targetCompanyId) {
                $opFuelQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                });
                $opAdvanceQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                });
                $opPaymentQuery->where('company_id', $targetCompanyId);
            }

            if ($request->filled('fuel_company_id')) {
                $opFuelQuery->where('fuel_company_id', $request->fuel_company_id);
                $opAdvanceQuery->where('fuel_company_id', $request->fuel_company_id);
                $opPaymentQuery->where('fuel_company_id', $request->fuel_company_id);
            }
            if ($request->filled('fuel_pump_id')) {
                $opFuelQuery->where('fuel_pump_id', $request->fuel_pump_id);
                $opAdvanceQuery->where('fuel_pump_id', $request->fuel_pump_id);
                $opPaymentQuery->where('fuel_pump_id', $request->fuel_pump_id);
            }
            if ($request->filled('vehicle_id')) {
                $opFuelQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('vehicle_id', $request->vehicle_id);
                });
                $opAdvanceQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('vehicle_id', $request->vehicle_id);
                });
            }
            if ($request->filled('lr_no')) {
                $opFuelQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('lr_no', 'like', "%{$request->lr_no}%");
                });
                $opAdvanceQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('lr_no', 'like', "%{$request->lr_no}%");
                });
            }

            $opFuels = $opFuelQuery->select('fuel_company_id', 'fuel_pump_id')->selectRaw('SUM(amount) as total')->groupBy('fuel_company_id', 'fuel_pump_id')->get();
            $opAdvances = $opAdvanceQuery->select('fuel_company_id', 'fuel_pump_id')->selectRaw('SUM(advance_amount) as total')->groupBy('fuel_company_id', 'fuel_pump_id')->get();
            $opPayments = $opPaymentQuery->select('fuel_company_id', 'fuel_pump_id')->selectRaw('SUM(amount) as total')->groupBy('fuel_company_id', 'fuel_pump_id')->get();

            foreach ($opFuels as $o) {
                $k = ($o->fuel_company_id ?? 0) . '-' . ($o->fuel_pump_id ?? 0);
                $openingBalancesMap[$k] = ($openingBalancesMap[$k] ?? 0.0) + (float)$o->total;
            }
            foreach ($opAdvances as $o) {
                $k = ($o->fuel_company_id ?? 0) . '-' . ($o->fuel_pump_id ?? 0);
                $openingBalancesMap[$k] = ($openingBalancesMap[$k] ?? 0.0) + (float)$o->total;
            }
            foreach ($opPayments as $o) {
                $k = ($o->fuel_company_id ?? 0) . '-' . ($o->fuel_pump_id ?? 0);
                $openingBalancesMap[$k] = ($openingBalancesMap[$k] ?? 0.0) - (float)$o->total;
            }
        }

        // 2. Calculate Summary Table (Overview) of all pumps/companies for the selected period
        $fuelQuery = TripFuelDetail::query()->where('payment_type', 'credit');
        $advanceQuery = TripAdvanceDetail::query()->where(function ($q) { $q->whereNull('payment_type')->orWhere('payment_type', 'credit'); });
        $paymentQuery = FuelPumpPayment::query()->withoutGlobalScope('company');

        if ($targetCompanyId) {
            $fuelQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
            });
            $advanceQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
            });
            $paymentQuery->where('company_id', $targetCompanyId);
        }

        // Apply filters to summary query if filtered
        if ($request->filled('fuel_company_id')) {
            $fuelQuery->where('fuel_company_id', $request->fuel_company_id);
            $advanceQuery->where('fuel_company_id', $request->fuel_company_id);
            $paymentQuery->where('fuel_company_id', $request->fuel_company_id);
        }
        if ($request->filled('fuel_pump_id')) {
            $fuelQuery->where('fuel_pump_id', $request->fuel_pump_id);
            $advanceQuery->where('fuel_pump_id', $request->fuel_pump_id);
            $paymentQuery->where('fuel_pump_id', $request->fuel_pump_id);
        }
        if ($request->filled('date_from')) {
            $fuelQuery->where('date', '>=', $request->date_from);
            $advanceQuery->where('date', '>=', $request->date_from);
            $paymentQuery->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $fuelQuery->where('date', '<=', $request->date_to);
            $advanceQuery->where('date', '<=', $request->date_to);
            $paymentQuery->where('date', '<=', $request->date_to);
        }
        if ($request->filled('vehicle_id')) {
            $fuelQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('vehicle_id', $request->vehicle_id);
            });
            $advanceQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('vehicle_id', $request->vehicle_id);
            });
        }
        if ($request->filled('lr_no')) {
            $fuelQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('lr_no', 'like', "%{$request->lr_no}%");
            });
            $advanceQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('lr_no', 'like', "%{$request->lr_no}%");
            });
        }

        $fuelPurchases = $fuelQuery->select('fuel_company_id', 'fuel_pump_id')
            ->selectRaw('SUM(amount) as total_amount')
            ->selectRaw('SUM(quantity) as total_qty')
            ->groupBy('fuel_company_id', 'fuel_pump_id')
            ->get();

        $driverAdvances = $advanceQuery->select('fuel_company_id', 'fuel_pump_id')
            ->selectRaw('SUM(advance_amount) as total_amount')
            ->groupBy('fuel_company_id', 'fuel_pump_id')
            ->get();

        $pumpPayments = $paymentQuery->select('fuel_company_id', 'fuel_pump_id')
            ->selectRaw('SUM(amount) as total_amount')
            ->groupBy('fuel_company_id', 'fuel_pump_id')
            ->get();

        $overviewData = [];

        foreach ($fuelPurchases as $fp) {
            $key = ($fp->fuel_company_id ?? 0) . '-' . ($fp->fuel_pump_id ?? 0);
            $overviewData[$key] = [
                'fuel_company_id' => $fp->fuel_company_id,
                'fuel_pump_id' => $fp->fuel_pump_id,
                'total_qty' => (float)$fp->total_qty,
                'fuel_amount' => (float)$fp->total_amount,
                'advance_amount' => 0.0,
                'payment_amount' => 0.0,
            ];
        }

        foreach ($driverAdvances as $da) {
            $key = ($da->fuel_company_id ?? 0) . '-' . ($da->fuel_pump_id ?? 0);
            if (!isset($overviewData[$key])) {
                $overviewData[$key] = [
                    'fuel_company_id' => $da->fuel_company_id,
                    'fuel_pump_id' => $da->fuel_pump_id,
                    'total_qty' => 0.0,
                    'fuel_amount' => 0.0,
                    'advance_amount' => 0.0,
                    'payment_amount' => 0.0,
                ];
            }
            $overviewData[$key]['advance_amount'] = (float)$da->total_amount;
        }

        foreach ($pumpPayments as $pp) {
            $key = ($pp->fuel_company_id ?? 0) . '-' . ($pp->fuel_pump_id ?? 0);
            if (!isset($overviewData[$key])) {
                $overviewData[$key] = [
                    'fuel_company_id' => $pp->fuel_company_id,
                    'fuel_pump_id' => $pp->fuel_pump_id,
                    'total_qty' => 0.0,
                    'fuel_amount' => 0.0,
                    'advance_amount' => 0.0,
                    'payment_amount' => 0.0,
                ];
            }
            $overviewData[$key]['payment_amount'] = (float)$pp->total_amount;
        }

        $companiesMap = $fuelCompanies->keyBy('id');
        $pumpsMap = $fuelPumps->keyBy('id');

        $totalFuelAmountAll = 0;
        $totalAdvanceAmountAll = 0;
        $totalPaymentAmountAll = 0;
        $openingBalanceAll = 0;

        foreach ($overviewData as $key => &$item) {
            $item['company_name'] = isset($companiesMap[$item['fuel_company_id']]) ? $companiesMap[$item['fuel_company_id']]->name : 'Direct / Unknown';
            $item['pump_name'] = isset($pumpsMap[$item['fuel_pump_id']]) ? $pumpsMap[$item['fuel_pump_id']]->name : 'Unknown Pump';
            
            $opBal = $openingBalancesMap[$key] ?? 0.0;
            $item['opening_balance'] = $opBal;
            $item['net_outstanding'] = $opBal + ($item['fuel_amount'] + $item['advance_amount']) - $item['payment_amount'];

            $totalFuelAmountAll += $item['fuel_amount'];
            $totalAdvanceAmountAll += $item['advance_amount'];
            $totalPaymentAmountAll += $item['payment_amount'];
            $openingBalanceAll += $opBal;
        }
        unset($item);

        usort($overviewData, function ($a, $b) {
            return strcmp($a['company_name'] . $a['pump_name'], $b['company_name'] . $b['pump_name']);
        });

        // 3. Detailed Ledger
        $ledgerItems = [];
        $fuelLedgerQuery = TripFuelDetail::with(['trip.builty.vehicle', 'fuelCompany', 'fuelPump'])
            ->where('payment_type', 'credit');

        $advanceLedgerQuery = TripAdvanceDetail::with(['trip.builty.vehicle', 'fuelCompany', 'fuelPump'])
            ->where(function ($q) { $q->whereNull('payment_type')->orWhere('payment_type', 'credit'); });
        $paymentLedgerQuery = FuelPumpPayment::with(['fuelCompany', 'fuelPump', 'company'])
            ->withoutGlobalScope('company');

        if ($targetCompanyId) {
            $fuelLedgerQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
            });
            $advanceLedgerQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
            });
            $paymentLedgerQuery->where('company_id', $targetCompanyId);
        }

        if ($request->filled('fuel_company_id')) {
            $fuelLedgerQuery->where('fuel_company_id', $request->fuel_company_id);
            $advanceLedgerQuery->where('fuel_company_id', $request->fuel_company_id);
            $paymentLedgerQuery->where('fuel_company_id', $request->fuel_company_id);
        }
        if ($request->filled('fuel_pump_id')) {
            $fuelLedgerQuery->where('fuel_pump_id', $request->fuel_pump_id);
            $advanceLedgerQuery->where('fuel_pump_id', $request->fuel_pump_id);
            $paymentLedgerQuery->where('fuel_pump_id', $request->fuel_pump_id);
        }
        if ($request->filled('date_from')) {
            $fuelLedgerQuery->where('date', '>=', $request->date_from);
            $advanceLedgerQuery->where('date', '>=', $request->date_from);
            $paymentLedgerQuery->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $fuelLedgerQuery->where('date', '<=', $request->date_to);
            $advanceLedgerQuery->where('date', '<=', $request->date_to);
            $paymentLedgerQuery->where('date', '<=', $request->date_to);
        }
        if ($request->filled('vehicle_id')) {
            $fuelLedgerQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('vehicle_id', $request->vehicle_id);
            });
            $advanceLedgerQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('vehicle_id', $request->vehicle_id);
            });
        }
        if ($request->filled('lr_no')) {
            $fuelLedgerQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('lr_no', 'like', "%{$request->lr_no}%");
            });
            $advanceLedgerQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('lr_no', 'like', "%{$request->lr_no}%");
            });
        }

        // Calculate single overall opening balance for the ledger view
        $singleOpeningBalance = 0.0;
        if ($request->filled('date_from')) {
            $singleOpFuelQuery = TripFuelDetail::query()->where('payment_type', 'credit')->where('date', '<', $request->date_from);
            $singleOpAdvanceQuery = TripAdvanceDetail::query()->where(function ($q) { $q->whereNull('payment_type')->orWhere('payment_type', 'credit'); })->where('date', '<', $request->date_from);
            $singleOpPaymentQuery = FuelPumpPayment::query()->withoutGlobalScope('company')->where('date', '<', $request->date_from);

            if ($targetCompanyId) {
                $singleOpFuelQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                });
                $singleOpAdvanceQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                });
                $singleOpPaymentQuery->where('company_id', $targetCompanyId);
            }

            if ($request->filled('fuel_company_id')) {
                $singleOpFuelQuery->where('fuel_company_id', $request->fuel_company_id);
                $singleOpAdvanceQuery->where('fuel_company_id', $request->fuel_company_id);
                $singleOpPaymentQuery->where('fuel_company_id', $request->fuel_company_id);
            }
            if ($request->filled('fuel_pump_id')) {
                $singleOpFuelQuery->where('fuel_pump_id', $request->fuel_pump_id);
                $singleOpAdvanceQuery->where('fuel_pump_id', $request->fuel_pump_id);
                $singleOpPaymentQuery->where('fuel_pump_id', $request->fuel_pump_id);
            }
            if ($request->filled('vehicle_id')) {
                $singleOpFuelQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('vehicle_id', $request->vehicle_id);
                });
                $singleOpAdvanceQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('vehicle_id', $request->vehicle_id);
                });
            }
            if ($request->filled('lr_no')) {
                $singleOpFuelQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('lr_no', 'like', "%{$request->lr_no}%");
                });
                $singleOpAdvanceQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('lr_no', 'like', "%{$request->lr_no}%");
                });
            }

            $singleOpDebit = (float)$singleOpFuelQuery->sum('amount') + (float)$singleOpAdvanceQuery->sum('advance_amount');
            $singleOpCredit = (float)$singleOpPaymentQuery->sum('amount');
            $singleOpeningBalance = $singleOpDebit - $singleOpCredit;
        }

        // Add opening balance to ledger items if date_from is set
        if ($request->filled('date_from')) {
            $ledgerItems[] = [
                'date' => $request->date_from,
                'date_raw' => Carbon::parse($request->date_from)->startOfDay(),
                'type' => 'Opening Balance',
                'ref_no' => '-',
                'vehicle' => '-',
                'company' => '-',
                'pump' => '-',
                'qty' => 0.00,
                'rate' => 0.00,
                'debit' => $singleOpeningBalance >= 0 ? $singleOpeningBalance : 0.00,
                'credit' => $singleOpeningBalance < 0 ? abs($singleOpeningBalance) : 0.00,
                'remark' => 'Outstanding balance before ' . date('d-m-Y', strtotime($request->date_from)),
            ];
        }

        $fuels = $fuelLedgerQuery->get();
        foreach ($fuels as $f) {
            $ledgerItems[] = [
                'date' => $f->date ? $f->date->format('Y-m-d') : null,
                'date_raw' => $f->date,
                'type' => 'Fuel Purchase',
                'ref_no' => $f->trip?->builty?->lr_no ?? '-',
                'vehicle' => $f->trip?->builty?->vehicle?->vehicle_number ?? '-',
                'company' => $f->fuelCompany?->name ?? '-',
                'pump' => $f->fuelPump?->name ?? '-',
                'qty' => (float)$f->quantity,
                'rate' => (float)$f->rate,
                'debit' => (float)$f->amount,
                'credit' => 0.00,
                'remark' => $f->remark ?? '-',
            ];
        }

        $advances = $advanceLedgerQuery->get();
        foreach ($advances as $a) {
            $ledgerItems[] = [
                'date' => $a->date ? $a->date->format('Y-m-d') : null,
                'date_raw' => $a->date,
                'type' => 'Driver Advance',
                'ref_no' => $a->trip?->builty?->lr_no ?? '-',
                'vehicle' => $a->trip?->builty?->vehicle?->vehicle_number ?? '-',
                'company' => $a->fuelCompany?->name ?? '-',
                'pump' => $a->fuelPump?->name ?? '-',
                'qty' => 0.00,
                'rate' => 0.00,
                'debit' => (float)$a->advance_amount,
                'credit' => 0.00,
                'remark' => $a->remark ?? '-',
            ];
        }

        $paymentsList = $paymentLedgerQuery->get();
        foreach ($paymentsList as $p) {
            $ledgerItems[] = [
                'date' => $p->date ? $p->date->format('Y-m-d') : null,
                'date_raw' => $p->date,
                'type' => 'Credit Payment',
                'ref_no' => $p->payment_method ?? 'Payment',
                'vehicle' => '-',
                'company' => $p->fuelCompany?->name ?? '-',
                'pump' => $p->fuelPump?->name ?? '-',
                'qty' => 0.00,
                'rate' => 0.00,
                'debit' => 0.00,
                'credit' => (float)$p->amount,
                'remark' => $p->remark ?? '-',
                'payment_id' => $p->id,
            ];
        }

        usort($ledgerItems, function ($a, $b) {
            $dateA = $a['date_raw'] ? $a['date_raw']->timestamp : 0;
            $dateB = $b['date_raw'] ? $b['date_raw']->timestamp : 0;
            if ($dateA == $dateB) {
                // Keep Opening Balance first, then purchases/advances, then payments
                if ($a['type'] === 'Opening Balance') return -1;
                if ($b['type'] === 'Opening Balance') return 1;
                $valA = $a['type'] === 'Credit Payment' ? 1 : 0;
                $valB = $b['type'] === 'Credit Payment' ? 1 : 0;
                return $valA - $valB;
            }
            return $dateA - $dateB;
        });

        $balance = 0.0;
        foreach ($ledgerItems as &$item) {
            if ($item['type'] === 'Opening Balance') {
                $balance = $item['debit'] - $item['credit'];
            } else {
                $balance += ($item['debit'] - $item['credit']);
            }
            $item['balance'] = $balance;
        }
        unset($item);

        $dateSort = $request->get('date_sort', 'latest');
        if ($dateSort === 'latest') {
            $ledgerItems = array_reverse($ledgerItems);
        }

        // 4. Paginated Credit Payments tab
        $paymentsQuery = FuelPumpPayment::with(['fuelCompany', 'fuelPump', 'company'])
            ->withoutGlobalScope('company')
            ->orderBy('date', $dateSort === 'oldest' ? 'asc' : 'desc')
            ->orderBy('id', $dateSort === 'oldest' ? 'asc' : 'desc');

        if ($targetCompanyId) {
            $paymentsQuery->where('company_id', $targetCompanyId);
        }
        if ($request->filled('fuel_company_id')) {
            $paymentsQuery->where('fuel_company_id', $request->fuel_company_id);
        }
        if ($request->filled('fuel_pump_id')) {
            $paymentsQuery->where('fuel_pump_id', $request->fuel_pump_id);
        }
        if ($request->filled('date_from')) {
            $paymentsQuery->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $paymentsQuery->where('date', '<=', $request->date_to);
        }
        $payments = $paymentsQuery->paginate(15)->withQueryString();
        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\FuelLedgerExport($ledgerItems), 'fuel_ledger_'.date('YmdHis').'.xlsx');
        } elseif ($request->export === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.transport.trips.exports.fuel-ledger', compact('ledgerItems'));
            return $pdf->download('fuel_ledger_'.date('YmdHis').'.pdf');
        }

        return view('admin.transport.trips.fuel-outstanding', compact(
            'vehicleList',
            'fuelCompanies',
            'fuelPumps',
            'overviewData',
            'ledgerItems',
            'payments',
            'totalFuelAmountAll',
            'totalAdvanceAmountAll',
            'totalPaymentAmountAll',
            'openingBalanceAll',
            'companies'
        ));
    }

    public function storeFuelPayment(Request $request)
    {
        if (!auth()->user()->can('create fuel outstanding') && !auth()->user()->isSuperAdmin()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'date' => 'required|date|before_or_equal:9999-12-31',
            'fuel_company_id' => 'required|exists:fuel_companies,id',
            'fuel_pump_id' => 'required|exists:fuel_pumps,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:50',
            'remark' => 'nullable|string|max:500',
        ]);

        $sessionCompanyId = $request->input('company_id') ?: session('current_company_id');
        $sessionBranchId = session('current_branch_id');

        if (!$sessionCompanyId || $sessionCompanyId === 'all') {
            $sessionCompanyId = auth()->user()->company_id;
        }
        if (!$sessionBranchId || $sessionBranchId === 'all') {
            $sessionBranchId = auth()->user()->branch_id;
        }

        if (!$sessionCompanyId) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Please select a specific company from the top bar to record payment.']);
            }
            return redirect()->back()->with('error', 'Please select a specific company to record payment.');
        }

        $payment = FuelPumpPayment::create([
            'company_id' => $sessionCompanyId,
            'date' => $validated['date'],
            'fuel_company_id' => $validated['fuel_company_id'],
            'fuel_pump_id' => $validated['fuel_pump_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'] ?? 'Bank Transfer',
            'remark' => $validated['remark'] ?? null,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Payment recorded successfully.', 'payment' => $payment]);
        }

        return redirect()->back()->with('success', 'Payment recorded successfully.');
    }

    public function editFuelPayment($id)
    {
        if (!auth()->user()->can('edit fuel outstanding') && !auth()->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized action.'], 403);
        }

        $payment = FuelPumpPayment::with('company')->findOrFail($id);
        return response()->json($payment);
    }

    public function updateFuelPayment(Request $request, $id)
    {
        if (!auth()->user()->can('edit fuel outstanding') && !auth()->user()->isSuperAdmin()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $payment = FuelPumpPayment::findOrFail($id);

        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'date' => 'required|date|before_or_equal:9999-12-31',
            'fuel_company_id' => 'required|exists:fuel_companies,id',
            'fuel_pump_id' => 'required|exists:fuel_pumps,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:50',
            'remark' => 'nullable|string|max:500',
        ]);

        if ($request->filled('company_id')) {
            $validated['company_id'] = $request->company_id;
        }

        $payment->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Payment updated successfully.', 'payment' => $payment]);
        }

        return redirect()->back()->with('success', 'Payment updated successfully.');
    }

    public function destroyFuelPayment($id)
    {
        if (!auth()->user()->can('delete fuel outstanding') && !auth()->user()->isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $payment = FuelPumpPayment::findOrFail($id);
        $payment->delete();

        return response()->json(['success' => true, 'message' => 'Payment deleted successfully.']);
    }

    public function adblueOutstanding(Request $request)
    {
        if (!auth()->user()->can('view adblue outstanding')) {
            abort(403, 'Unauthorized action.');
        }

        $vehicleList = Vehicle::orderBy('vehicle_number')->get();
        $adblueCompanies = AdBlueCompany::orderBy('name')->get();
        
        $user = auth()->user();
        if ($user && $user->hasAllCompanyAccess()) {
            $companies = \App\Models\Company::orderBy('name')->get();
        } elseif ($user && $user->company_id) {
            $companies = \App\Models\Company::where('id', $user->company_id)->get();
        } else {
            $companies = \App\Models\Company::orderBy('name')->get();
        }

        $targetCompanyId = $request->filled('company_id') ? $request->company_id : (session('current_company_id') && session('current_company_id') !== 'all' ? session('current_company_id') : null);

        // 1. Calculate Opening Balances if date_from is set
        $openingBalancesMap = [];
        $openingBalanceAll = 0.0;

        if ($request->filled('date_from')) {
            $opAdBlueQuery = TripAdBlueDetail::query()->where(function ($q) { $q->whereNull('payment_type')->orWhere('payment_type', 'credit'); })->where('date', '<', $request->date_from);
            $opPaymentQuery = AdBlueCompanyPayment::query()->withoutGlobalScope('company')->where('date', '<', $request->date_from);

            if ($targetCompanyId) {
                $opAdBlueQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                });
                $opPaymentQuery->where('company_id', $targetCompanyId);
            }

            if ($request->filled('adblue_company_id')) {
                $opAdBlueQuery->where('adblue_company_id', $request->adblue_company_id);
                $opPaymentQuery->where('adblue_company_id', $request->adblue_company_id);
            }
            if ($request->filled('vehicle_id')) {
                $opAdBlueQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('vehicle_id', $request->vehicle_id);
                });
            }
            if ($request->filled('lr_no')) {
                $opAdBlueQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('lr_no', 'like', "%{$request->lr_no}%");
                });
            }

            $opAdBlues = $opAdBlueQuery->select('adblue_company_id')->selectRaw('SUM(amount) as total')->groupBy('adblue_company_id')->get();
            $opPayments = $opPaymentQuery->select('adblue_company_id')->selectRaw('SUM(amount) as total')->groupBy('adblue_company_id')->get();

            foreach ($opAdBlues as $o) {
                $k = $o->adblue_company_id;
                $openingBalancesMap[$k] = ($openingBalancesMap[$k] ?? 0.0) + (float)$o->total;
            }
            foreach ($opPayments as $o) {
                $k = $o->adblue_company_id;
                $openingBalancesMap[$k] = ($openingBalancesMap[$k] ?? 0.0) - (float)$o->total;
            }
        }

        // 2. Calculate Summary Table (Overview) of all companies for the selected period
        $adblueQuery = TripAdBlueDetail::query()->where(function ($q) { $q->whereNull('payment_type')->orWhere('payment_type', 'credit'); });
        $paymentQuery = AdBlueCompanyPayment::query()->withoutGlobalScope('company');

        if ($targetCompanyId) {
            $adblueQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
            });
            $paymentQuery->where('company_id', $targetCompanyId);
        }

        // Apply filters to summary query if filtered
        if ($request->filled('adblue_company_id')) {
            $adblueQuery->where('adblue_company_id', $request->adblue_company_id);
            $paymentQuery->where('adblue_company_id', $request->adblue_company_id);
        }
        if ($request->filled('date_from')) {
            $adblueQuery->where('date', '>=', $request->date_from);
            $paymentQuery->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $adblueQuery->where('date', '<=', $request->date_to);
            $paymentQuery->where('date', '<=', $request->date_to);
        }
        if ($request->filled('vehicle_id')) {
            $adblueQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('vehicle_id', $request->vehicle_id);
            });
        }
        if ($request->filled('lr_no')) {
            $adblueQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('lr_no', 'like', "%{$request->lr_no}%");
            });
        }

        $adbluePurchases = $adblueQuery->select('adblue_company_id')
            ->selectRaw('SUM(amount) as total_amount')
            ->selectRaw('SUM(quantity) as total_qty')
            ->groupBy('adblue_company_id')
            ->get();

        $companyPayments = $paymentQuery->select('adblue_company_id')
            ->selectRaw('SUM(amount) as total_amount')
            ->groupBy('adblue_company_id')
            ->get();

        $overviewData = [];

        foreach ($adbluePurchases as $ab) {
            $key = $ab->adblue_company_id;
            $overviewData[$key] = [
                'adblue_company_id' => $ab->adblue_company_id,
                'total_qty' => (float)$ab->total_qty,
                'adblue_amount' => (float)$ab->total_amount,
                'payment_amount' => 0.0,
            ];
        }

        foreach ($companyPayments as $cp) {
            $key = $cp->adblue_company_id;
            if (!isset($overviewData[$key])) {
                $overviewData[$key] = [
                    'adblue_company_id' => $cp->adblue_company_id,
                    'total_qty' => 0.0,
                    'adblue_amount' => 0.0,
                    'payment_amount' => 0.0,
                ];
            }
            $overviewData[$key]['payment_amount'] = (float)$cp->total_amount;
        }

        foreach ($openingBalancesMap as $k => $opVal) {
            if (!isset($overviewData[$k]) && abs($opVal) > 0.001) {
                $overviewData[$k] = [
                    'adblue_company_id' => $k,
                    'total_qty' => 0.0,
                    'adblue_amount' => 0.0,
                    'payment_amount' => 0.0,
                ];
            }
        }

        $companiesMap = $adblueCompanies->keyBy('id');

        $totalAdBlueAmountAll = 0;
        $totalPaymentAmountAll = 0;
        $openingBalanceAll = 0;

        foreach ($overviewData as $key => &$item) {
            $item['company_name'] = isset($companiesMap[$item['adblue_company_id']]) ? $companiesMap[$item['adblue_company_id']]->name : 'Unknown Company';
            
            $opBal = $openingBalancesMap[$key] ?? 0.0;
            $item['opening_balance'] = $opBal;
            $item['net_outstanding'] = $opBal + $item['adblue_amount'] - $item['payment_amount'];

            $totalAdBlueAmountAll += $item['adblue_amount'];
            $totalPaymentAmountAll += $item['payment_amount'];
            $openingBalanceAll += $opBal;
        }
        unset($item);

        usort($overviewData, function ($a, $b) {
            return strcmp($a['company_name'], $b['company_name']);
        });

        // 3. Detailed Ledger
        $ledgerItems = [];
        $adblueLedgerQuery = TripAdBlueDetail::with(['trip.builty.vehicle', 'adblueCompany'])
            ->where(function ($q) { $q->whereNull('payment_type')->orWhere('payment_type', 'credit'); });
        $paymentLedgerQuery = AdBlueCompanyPayment::with(['adblueCompany', 'company'])->withoutGlobalScope('company');

        if ($targetCompanyId) {
            $adblueLedgerQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                $q->where('company_id', $targetCompanyId);
            });
            $paymentLedgerQuery->where('company_id', $targetCompanyId);
        }

        if ($request->filled('adblue_company_id')) {
            $adblueLedgerQuery->where('adblue_company_id', $request->adblue_company_id);
            $paymentLedgerQuery->where('adblue_company_id', $request->adblue_company_id);
        }
        if ($request->filled('date_from')) {
            $adblueLedgerQuery->where('date', '>=', $request->date_from);
            $paymentLedgerQuery->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $adblueLedgerQuery->where('date', '<=', $request->date_to);
            $paymentLedgerQuery->where('date', '<=', $request->date_to);
        }
        if ($request->filled('vehicle_id')) {
            $adblueLedgerQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('vehicle_id', $request->vehicle_id);
            });
        }
        if ($request->filled('lr_no')) {
            $adblueLedgerQuery->whereHas('builty', function ($q) use ($request) {
                $q->where('lr_no', 'like', "%{$request->lr_no}%");
            });
        }

        // Calculate single overall opening balance for the ledger view
        $singleOpeningBalance = 0.0;
        if ($request->filled('date_from')) {
            $singleOpAdBlueQuery = TripAdBlueDetail::query()->where(function ($q) { $q->whereNull('payment_type')->orWhere('payment_type', 'credit'); })->where('date', '<', $request->date_from);
            $singleOpPaymentQuery = AdBlueCompanyPayment::query()->withoutGlobalScope('company')->where('date', '<', $request->date_from);

            if ($targetCompanyId) {
                $singleOpAdBlueQuery->whereHas('builty', function ($q) use ($targetCompanyId) {
                    $q->where('company_id', $targetCompanyId);
                });
                $singleOpPaymentQuery->where('company_id', $targetCompanyId);
            }

            if ($request->filled('adblue_company_id')) {
                $singleOpAdBlueQuery->where('adblue_company_id', $request->adblue_company_id);
                $singleOpPaymentQuery->where('adblue_company_id', $request->adblue_company_id);
            }
            if ($request->filled('vehicle_id')) {
                $singleOpAdBlueQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('vehicle_id', $request->vehicle_id);
                });
            }
            if ($request->filled('lr_no')) {
                $singleOpAdBlueQuery->whereHas('builty', function ($q) use ($request) {
                    $q->where('lr_no', 'like', "%{$request->lr_no}%");
                });
            }

            $singleOpDebit = (float)$singleOpAdBlueQuery->sum('amount');
            $singleOpCredit = (float)$singleOpPaymentQuery->sum('amount');
            $singleOpeningBalance = $singleOpDebit - $singleOpCredit;
        }

        // Add opening balance to ledger items if date_from is set
        if ($request->filled('date_from')) {
            $ledgerItems[] = [
                'date' => $request->date_from,
                'date_raw' => Carbon::parse($request->date_from)->startOfDay(),
                'type' => 'Opening Balance',
                'ref_no' => '-',
                'vehicle' => '-',
                'company' => '-',
                'qty' => 0.00,
                'rate' => 0.00,
                'debit' => $singleOpeningBalance >= 0 ? $singleOpeningBalance : 0.00,
                'credit' => $singleOpeningBalance < 0 ? abs($singleOpeningBalance) : 0.00,
                'remark' => 'Outstanding balance before ' . date('d-m-Y', strtotime($request->date_from)),
            ];
        }

        $adblues = $adblueLedgerQuery->get();
        foreach ($adblues as $ab) {
            $ledgerItems[] = [
                'date' => $ab->date ? $ab->date->format('Y-m-d') : null,
                'date_raw' => $ab->date,
                'type' => 'AdBlue Purchase',
                'ref_no' => $ab->trip?->builty?->lr_no ?? '-',
                'vehicle' => $ab->trip?->builty?->vehicle?->vehicle_number ?? '-',
                'company' => $ab->adblueCompany?->name ?? '-',
                'qty' => (float)$ab->quantity,
                'rate' => (float)$ab->rate,
                'debit' => (float)$ab->amount,
                'credit' => 0.00,
                'remark' => '-',
            ];
        }

        $paymentsList = $paymentLedgerQuery->get();
        foreach ($paymentsList as $p) {
            $ledgerItems[] = [
                'date' => $p->date ? $p->date->format('Y-m-d') : null,
                'date_raw' => $p->date,
                'type' => 'Payment',
                'ref_no' => $p->payment_method ?? 'Payment',
                'vehicle' => '-',
                'company' => $p->adblueCompany?->name ?? '-',
                'qty' => 0.00,
                'rate' => 0.00,
                'debit' => 0.00,
                'credit' => (float)$p->amount,
                'remark' => $p->remark ?? '-',
                'payment_id' => $p->id,
            ];
        }

        usort($ledgerItems, function ($a, $b) {
            $dateA = $a['date_raw'] ? $a['date_raw']->timestamp : 0;
            $dateB = $b['date_raw'] ? $b['date_raw']->timestamp : 0;
            if ($dateA == $dateB) {
                if ($a['type'] === 'Opening Balance') return -1;
                if ($b['type'] === 'Opening Balance') return 1;
                $valA = $a['type'] === 'Payment' ? 1 : 0;
                $valB = $b['type'] === 'Payment' ? 1 : 0;
                return $valA - $valB;
            }
            return $dateA - $dateB;
        });

        $balance = 0.0;
        foreach ($ledgerItems as &$item) {
            if ($item['type'] === 'Opening Balance') {
                $balance = $item['debit'] - $item['credit'];
            } else {
                $balance += ($item['debit'] - $item['credit']);
            }
            $item['balance'] = $balance;
        }
        unset($item);

        $dateSort = $request->get('date_sort', 'latest');
        if ($dateSort === 'latest') {
            $ledgerItems = array_reverse($ledgerItems);
        }

        // 4. Paginated Payments tab
        $paymentsQuery = AdBlueCompanyPayment::with(['adblueCompany', 'company'])
            ->withoutGlobalScope('company')
            ->orderBy('date', $dateSort === 'oldest' ? 'asc' : 'desc')
            ->orderBy('id', $dateSort === 'oldest' ? 'asc' : 'desc');

        if ($targetCompanyId) {
            $paymentsQuery->where('company_id', $targetCompanyId);
        }
        if ($request->filled('adblue_company_id')) {
            $paymentsQuery->where('adblue_company_id', $request->adblue_company_id);
        }
        if ($request->filled('date_from')) {
            $paymentsQuery->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $paymentsQuery->where('date', '<=', $request->date_to);
        }
        $payments = $paymentsQuery->paginate(15)->withQueryString();

        if ($request->export === 'excel') {
            return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\AdBlueLedgerExport($ledgerItems), 'adblue_ledger_'.date('YmdHis').'.xlsx');
        } elseif ($request->export === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.transport.trips.exports.adblue-ledger', compact('ledgerItems'));
            return $pdf->download('adblue_ledger_'.date('YmdHis').'.pdf');
        }

        return view('admin.transport.trips.adblue-outstanding', compact(
            'vehicleList',
            'adblueCompanies',
            'overviewData',
            'ledgerItems',
            'payments',
            'totalAdBlueAmountAll',
            'totalPaymentAmountAll',
            'openingBalanceAll',
            'companies'
        ));
    }

    public function storeAdBluePayment(Request $request)
    {
        if (!auth()->user()->can('create adblue outstanding') && !auth()->user()->isSuperAdmin()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'date' => 'required|date|before_or_equal:9999-12-31',
            'adblue_company_id' => 'required|exists:adblue_companies,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:50',
            'remark' => 'nullable|string|max:500',
        ]);

        $sessionCompanyId = $request->input('company_id') ?: session('current_company_id');
        $sessionBranchId = session('current_branch_id');

        if (!$sessionCompanyId || $sessionCompanyId === 'all') {
            $sessionCompanyId = auth()->user()->company_id;
        }
        if (!$sessionBranchId || $sessionBranchId === 'all') {
            $sessionBranchId = auth()->user()->branch_id;
        }

        if (!$sessionCompanyId) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Please select a specific company from the top bar to record payment.']);
            }
            return redirect()->back()->with('error', 'Please select a specific company to record payment.');
        }

        $payment = AdBlueCompanyPayment::create([
            'company_id' => $sessionCompanyId,
            'date' => $validated['date'],
            'adblue_company_id' => $validated['adblue_company_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'] ?? 'Bank Transfer',
            'remark' => $validated['remark'] ?? null,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Payment recorded successfully.', 'payment' => $payment]);
        }

        return redirect()->back()->with('success', 'Payment recorded successfully.');
    }

    public function editAdBluePayment($id)
    {
        if (!auth()->user()->can('edit adblue outstanding') && !auth()->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized action.'], 403);
        }

        $payment = AdBlueCompanyPayment::with('company')->findOrFail($id);
        return response()->json($payment);
    }

    public function updateAdBluePayment(Request $request, $id)
    {
        if (!auth()->user()->can('edit adblue outstanding') && !auth()->user()->isSuperAdmin()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $payment = AdBlueCompanyPayment::findOrFail($id);

        $validated = $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'date' => 'required|date|before_or_equal:9999-12-31',
            'adblue_company_id' => 'required|exists:adblue_companies,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:50',
            'remark' => 'nullable|string|max:500',
        ]);

        if ($request->filled('company_id')) {
            $validated['company_id'] = $request->company_id;
        }

        $payment->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Payment updated successfully.', 'payment' => $payment]);
        }

        return redirect()->back()->with('success', 'Payment updated successfully.');
    }

    public function destroyAdBluePayment($id)
    {
        if (!auth()->user()->can('delete adblue outstanding') && !auth()->user()->isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }

        $payment = AdBlueCompanyPayment::findOrFail($id);
        $payment->delete();

        return response()->json(['success' => true, 'message' => 'Payment deleted successfully.']);
    }
}
