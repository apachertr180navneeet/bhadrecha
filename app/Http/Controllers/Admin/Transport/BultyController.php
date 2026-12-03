<?php

namespace App\Http\Controllers\Admin\Transport;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Branch;
use App\Models\Bulty;
use App\Models\Consignee;
use App\Models\Consignor;
use App\Models\City;
use App\Models\Company;
use App\Models\GstMaster;
use App\Models\Item;
use App\Models\Packaging;
use App\Models\Unit;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\BultyMail;
use App\Services\BultyDocumentParserService;

class BultyController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->user()->can('view bulties')) {
            abort(403, 'Unauthorized action.');
        }

        $query = Bulty::with(['company', 'branch', 'consignor', 'consignee', 'originCity', 'destinationCity', 'bultyItems', 'vehicle', 'driver', 'invoice', 'tollInvoice']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lr_no', 'like', "%{$search}%")
                    ->orWhereHas('consignor', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('consignee', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vehicle', function ($q) use ($search) {
                        $q->where('vehicle_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bill_status')) {
            $this->applyBillStatusFilter($query, $request->bill_status);
        }

        if ($request->filled('company_id')) {
            if (method_exists(auth()->user(), 'canAccessCompany') && !auth()->user()->canAccessCompany($request->company_id)) {
                abort(403, 'Unauthorized access to this company records.');
            }
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('branch_id')) {
            if (!auth()->user()->canAccessBranch($request->branch_id)) {
                abort(403, 'Unauthorized access to this branch records.');
            }
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('lr_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('lr_date', '<=', $request->to_date);
        }

        if ($request->filled('bill_status')) {
            $this->applyBillStatusFilter($query, $request->bill_status);
        }

        $yearFilter = session('current_year');
        if ($yearFilter && $yearFilter !== 'all') {
            $query->whereYear('lr_date', $yearFilter);
        }

        $statusCounts = Bulty::selectRaw("status, COUNT(*) as count")
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $totalRemainingAmount = (float) (clone $query)->sum('remaining_amount');

        $dateSort = $request->get('date_sort', 'latest');
        if ($dateSort === 'oldest') {
            $query->orderBy('lr_date', 'asc')->orderBy('id', 'asc');
        } else {
            $query->orderBy('lr_date', 'desc')->orderBy('id', 'desc');
        }

        $bulties = $query->paginate(15)->withQueryString();

        $user = auth()->user();
        if ($user->isSuperAdmin() || empty($user->company_id) || $user->hasRole(['Admin', 'Super Admin']) || $user->can('manage companies')) {
            $companies = Company::where('status', 'active')->orderBy('name')->get(['id', 'name']);
        } else {
            $companyIds = collect([$user->company_id])->filter();
            if (method_exists($user, 'accessibleCompanies')) {
                $companyIds = $companyIds->merge($user->accessibleCompanies()->pluck('companies.id'));
            }
            $companies = Company::where('status', 'active')->whereIn('id', $companyIds->unique())->orderBy('name')->get(['id', 'name']);
        }

        $branchQuery = Branch::where('status', 'active')->orderBy('name');
        if ($user->isSuperAdmin()) {
            // All active branches
        } elseif ($user->isCompanyAdmin() && $user->company_id) {
            $branchQuery->where('company_id', $user->company_id);
        } elseif (!empty($user->assigned_branch_ids)) {
            $branchQuery->whereIn('id', $user->assigned_branch_ids);
        } elseif ($user->branch_id) {
            $branchQuery->where('id', $user->branch_id);
        } else {
            $branchQuery->whereRaw('1 = 0');
        }
        if ($request->filled('company_id')) {
            $branchQuery->where('company_id', $request->company_id);
        }
        $branches = $branchQuery->get(['id', 'name', 'company_id']);

        return view('admin.transport.bulties.index', compact('bulties', 'statusCounts', 'dateSort', 'totalRemainingAmount', 'companies', 'branches'));
    }

    private function applyBillStatusFilter($query, string $billStatus): void
    {
        if ($billStatus === 'paid') {
            $query->where(function ($q) {
                $q->whereHas('invoice', fn($iq) => $iq->where('status', 'paid'))
                    ->orWhereHas('tollInvoice', fn($iq) => $iq->where('status', 'paid'))
                    ->orWhere(function ($sq) {
                        $sq->where('bill_status', 'billed')
                            ->where('total_amount', '>', 0)
                            ->where(function ($rq) {
                                $rq->whereNull('remaining_amount')->orWhere('remaining_amount', '<=', 0);
                            });
                    });
            });
        } elseif ($billStatus === 'billed') {
            $query->where(function ($q) {
                $q->where('bill_status', 'billed')
                    ->orWhereNotNull('invoice_id')
                    ->orWhereNotNull('toll_invoice_id');
            })->where(function ($q) {
                $q->whereDoesntHave('invoice', fn($iq) => $iq->where('status', 'paid'))
                    ->whereDoesntHave('tollInvoice', fn($iq) => $iq->where('status', 'paid'))
                    ->where(function ($sq) {
                        $sq->where('bill_status', '!=', 'billed')
                            ->orWhere('total_amount', '<=', 0)
                            ->orWhere('remaining_amount', '>', 0);
                    });
            });
        } elseif ($billStatus === 'pending') {
            $query->where(function ($q) {
                $q->whereNull('bill_status')->orWhere('bill_status', 'unbilled');
            })->whereNull('invoice_id')->whereNull('toll_invoice_id');
        }
    }

    public function exportExcel(Request $request)
    {
        if (!auth()->user()->can('view bulties')) {
            abort(403, 'Unauthorized action.');
        }

        $query = Bulty::with(['company', 'branch', 'consignor', 'consignee', 'originCity', 'destinationCity', 'bultyItems', 'vehicle', 'driver', 'invoice', 'tollInvoice']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('lr_no', 'like', "%{$search}%")
                    ->orWhereHas('consignor', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('consignee', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vehicle', function ($q) use ($search) {
                        $q->where('vehicle_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bill_status')) {
            $this->applyBillStatusFilter($query, $request->bill_status);
        }

        if ($request->filled('company_id')) {
            if (method_exists(auth()->user(), 'canAccessCompany') && !auth()->user()->canAccessCompany($request->company_id)) {
                abort(403, 'Unauthorized access to this company records.');
            }
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('branch_id')) {
            if (!auth()->user()->canAccessBranch($request->branch_id)) {
                abort(403, 'Unauthorized access to this branch records.');
            }
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('lr_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('lr_date', '<=', $request->to_date);
        }

        if ($request->filled('bill_status')) {
            $this->applyBillStatusFilter($query, $request->bill_status);
        }

        $yearFilter = session('current_year');
        if ($yearFilter && $yearFilter !== 'all') {
            $query->whereYear('lr_date', $yearFilter);
        }

        $dateSort = $request->get('date_sort', 'latest');
        if ($dateSort === 'oldest') {
            $query->orderBy('lr_date', 'asc')->orderBy('id', 'asc');
        } else {
            $query->orderBy('lr_date', 'desc')->orderBy('id', 'desc');
        }

        $bulties = $query->get();

        $fileName = 'bilty_records_' . date('Ymd_His') . '.xlsx';
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\BiltyExport($bulties), $fileName);
    }

    public function nextLRNumber($branchId)
    {
        $nextNumber = Bulty::generateLRNumber($branchId);

        $year = date('Y');
        $branch = Branch::find($branchId);
        $prefix = ($branch && !empty($branch->name)) ? strtoupper(substr(trim($branch->name), 0, 1)) : 'LR';

        $existing = Bulty::withTrashed()
            ->where('lr_no', 'like', "{$prefix}-{$year}-%")
            ->pluck('lr_no')
            ->map(function ($lr) {
                if (preg_match('/(\d+)$/', trim($lr), $m)) {
                    return (int) $m[1];
                }
                return (int) substr($lr, -4);
            })
            ->filter(fn($n) => $n > 0)
            ->sort()
            ->values()
            ->toArray();

        $missing = [];
        if (!empty($existing)) {
            $maxExisting = max($existing);
            for ($i = 1; $i <= $maxExisting; $i++) {
                if (!in_array($i, $existing)) {
                    $missing[] = $prefix . '-' . $year . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);
                }
            }
        }

        return response()->json([
            'missing' => $missing,
            'next' => $nextNumber,
        ]);
    }

    public function checkLRNumber(Request $request)
    {
        $lrNo = trim($request->input('lr_no', ''));
        $excludeId = $request->input('exclude_id');

        if (empty($lrNo)) {
            return response()->json(['exists' => false, 'message' => '']);
        }

        $exists = Bulty::withTrashed()
            ->where('lr_no', $lrNo)
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->exists();

        return response()->json([
            'exists' => $exists,
            'message' => $exists ? "LR Number '{$lrNo}' already exists in the system." : 'LR Number is available.'
        ]);
    }

    public function create()
    {
        if (!auth()->user()->can('create bulties')) {
            abort(403, 'Unauthorized action.');
        }

        $companies = [];
        if (auth()->user()->isSuperAdmin() || empty(auth()->user()->company_id) || auth()->user()->hasRole(['Admin', 'Super Admin']) || auth()->user()->can('manage companies')) {
            $companies = Company::where('status', 'active')->get();
        }

        $user = auth()->user();
        if ($user->isSuperAdmin() || $user->isCompanyAdmin()) {
            $branches = Branch::where('status', 'active');
            if ($user->isCompanyAdmin() && $user->company_id) {
                $branches->where('company_id', $user->company_id);
            }
            $branches = $branches->get();
        } else {
            $branches = Branch::where('status', 'active')->whereIn('id', $user->assigned_branch_ids)->get();
        }

        $consignors = Consignor::where('status', 'active')->get();
        $consignees = Consignee::where('status', 'active')->get();
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();
        $cities = City::where('status', 'active')->orderBy('name')->get();
        $packagings = Packaging::where('status', 'active')->orderBy('name')->get();
        $units = Unit::where('status', 'active')->orderBy('name')->get();

        $sessionBranch = session('current_branch_id');
        if ($sessionBranch && $sessionBranch !== 'all' && $user->canAccessBranch($sessionBranch)) {
            $branchId = (int) $sessionBranch;
        } else {
            $branchId = $user->branch_id ?: ($user->assigned_branch_ids[0] ?? ($branches->first()?->id));
        }
        $nextBultyNo = $branchId ? Bulty::generateLRNumber($branchId) : Bulty::generateLRNumber();

        return view('admin.transport.bulties.create', compact('branches', 'companies', 'consignors', 'consignees', 'suppliers', 'cities', 'packagings', 'units', 'nextBultyNo', 'branchId'));
    }

    public function parseDocument(Request $request, BultyDocumentParserService $parser)
    {
        if (!auth()->user()->can('create bulties')) {
            return response()->json(['message' => 'Unauthorized action.'], 403);
        }

        $validated = $request->validate([
            'raw_text' => 'required|string|max:150000',
            'company_id' => 'nullable|integer|exists:companies,id',
            'branch_id' => 'nullable|integer|exists:branches,id',
        ]);

        $user = auth()->user();
        $companyId = $validated['company_id'] ?? ($user->company_id ?: (session('current_company_id') !== 'all' ? session('current_company_id') : null));
        $branchId = $validated['branch_id'] ?? ($user->branch_id ?: (session('current_branch_id') !== 'all' ? session('current_branch_id') : null));

        $result = $parser->parseAndMatchMasters(
            $validated['raw_text'],
            $companyId ? (int) $companyId : null,
            $branchId ? (int) $branchId : null
        );

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    public function calculateRoute(Request $request)
    {
        $validated = $request->validate([
            'from_city' => 'required|integer|exists:cities,id',
            'to_city' => 'required|integer|exists:cities,id',
        ]);

        $metrics = $this->computeRouteMetrics((int) $validated['from_city'], (int) $validated['to_city']);

        if (!$metrics) {
            return response()->json([
                'success' => false,
                'message' => 'Could not calculate route distance for the selected cities.',
            ]);
        }

        return response()->json(array_merge(['success' => true], $metrics));
    }

    private function computeRouteMetrics(int $fromCityId, int $toCityId): ?array
    {
        if ($fromCityId === $toCityId) {
            return [
                'distance_km' => 0.0,
                'travel_time' => '0 mins',
                'travel_time_minutes' => 0,
                'source' => 'same_city',
            ];
        }

        $fromCity = City::find($fromCityId);
        $toCity = City::find($toCityId);
        if (!$fromCity || !$toCity) {
            return null;
        }

        $fromCoords = $this->resolveCityCoordinates($fromCity);
        $toCoords = $this->resolveCityCoordinates($toCity);
        if (!$fromCoords || !$toCoords) {
            return null;
        }

        // Try OSRM public driving route API for real road distance & duration
        try {
            $url = sprintf(
                'https://router.project-osrm.org/route/v1/driving/%s,%s;%s,%s?overview=false',
                $fromCoords['lng'],
                $fromCoords['lat'],
                $toCoords['lng'],
                $toCoords['lat']
            );
            $res = Http::timeout(6)->get($url);
            if ($res->successful()) {
                $route = $res->json('routes.0');
                if ($route && isset($route['distance'], $route['duration'])) {
                    $distanceKm = round(((float) $route['distance']) / 1000, 2);
                    // Commercial truck speed adjustment (~1.2x car driving duration)
                    $minutes = max(1, (int) round((((float) $route['duration']) / 60) * 1.2));
                    return [
                        'distance_km' => $distanceKm,
                        'travel_time' => $this->formatTravelTime($minutes),
                        'travel_time_minutes' => $minutes,
                        'source' => 'osrm',
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('OSRM route lookup failed, falling back to Haversine: ' . $e->getMessage());
        }

        // Fallback: Haversine * 1.25 road factor, estimated at 45 km/h average truck speed
        $straightKm = $this->haversineKm($fromCoords['lat'], $fromCoords['lng'], $toCoords['lat'], $toCoords['lng']);
        $distanceKm = round($straightKm * 1.25, 2);
        $minutes = max(1, (int) round(($distanceKm / 45) * 60));

        return [
            'distance_km' => $distanceKm,
            'travel_time' => $this->formatTravelTime($minutes),
            'travel_time_minutes' => $minutes,
            'source' => 'estimated',
        ];
    }

    private function resolveCityCoordinates(City $city): ?array
    {
        if ($city->latitude !== null && $city->longitude !== null) {
            return ['lat' => (float) $city->latitude, 'lng' => (float) $city->longitude];
        }

        $queries = array_filter([
            trim("{$city->name}, {$city->state}, India"),
            trim("{$city->name}, India"),
        ]);

        foreach ($queries as $q) {
            try {
                $res = Http::timeout(6)
                    ->withHeaders(['User-Agent' => 'BhadrechaTransportERP/1.0'])
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'format' => 'json',
                        'limit' => 1,
                        'q' => $q,
                    ]);
                if ($res->successful()) {
                    $first = $res->json('0');
                    if ($first && isset($first['lat'], $first['lon'])) {
                        $lat = round((float) $first['lat'], 7);
                        $lng = round((float) $first['lon'], 7);
                        $city->update(['latitude' => $lat, 'longitude' => $lng]);
                        return ['lat' => $lat, 'lng' => $lng];
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Nominatim geocode failed for {$q}: " . $e->getMessage());
            }

            try {
                $res = Http::timeout(6)->get('https://photon.komoot.io/api/', [
                    'q' => $q,
                    'limit' => 1,
                ]);
                if ($res->successful()) {
                    $coords = $res->json('features.0.geometry.coordinates');
                    if (is_array($coords) && count($coords) >= 2) {
                        $lng = round((float) $coords[0], 7);
                        $lat = round((float) $coords[1], 7);
                        $city->update(['latitude' => $lat, 'longitude' => $lng]);
                        return ['lat' => $lat, 'lng' => $lng];
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Photon geocode failed for {$q}: " . $e->getMessage());
            }
        }

        return null;
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function formatTravelTime(int $totalMinutes): string
    {
        if ($totalMinutes < 60) {
            return "{$totalMinutes} mins";
        }
        $hours = intdiv($totalMinutes, 60);
        $mins = $totalMinutes % 60;
        if ($hours >= 24) {
            $days = intdiv($hours, 24);
            $remHours = $hours % 24;
            $parts = [$days . ($days === 1 ? ' day' : ' days')];
            if ($remHours > 0) $parts[] = "{$remHours} hrs";
            if ($mins > 0) $parts[] = "{$mins} mins";
            return implode(' ', $parts);
        }
        return $mins > 0 ? "{$hours} hrs {$mins} mins" : "{$hours} hrs";
    }

    public function store(Request $request)
    {
        $request->validate([
            'consignor_pod' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'consignee_pod' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $validated = $this->validatedData($request, [
            'company_id' => 'nullable|exists:companies,id',
            'lr_no' => 'required|string',
        ]);

        $user = auth()->user();
        $companyId = $request->input('company_id') ?: $user->company_id;
        $branchId = $request->input('branch_id') ?: ($user->branch_id ?: ($user->assigned_branch_ids[0] ?? null));

        if ($branchId && !$user->isBranchManager() && !$user->canAccessBranch($branchId)) {
            return back()->withErrors(['branch_id' => 'You are not authorized to create bilties for this branch.'])->withInput();
        }

        if ($companyId) {
            $validated['company_id'] = $companyId;
        }
        if ($branchId) {
            $validated['branch_id'] = $branchId;
        }

        // Concurrency duplicate check: if LR already exists and matches auto-suggested, auto-increment to avoid collision
        if (Bulty::withTrashed()->where('lr_no', $validated['lr_no'])->exists()) {
            $autoGen = Bulty::generateLRNumber($validated['branch_id'] ?? null);
            if ($validated['lr_no'] === $request->input('suggested_lr_no') || empty($request->input('lr_no'))) {
                $validated['lr_no'] = $autoGen;
            } else {
                return back()->withErrors(['lr_no' => "LR Number '{$validated['lr_no']}' already exists. Please choose a unique LR number."])->withInput();
            }
        }
        $validated['status'] = 'pending';

        if ($request->hasFile('consignor_pod')) {
            $path = $request->file('consignor_pod')->store('pods', 'uploads');
            $validated['consignor_pod'] = asset('uploads/' . $path);
        }
        if ($request->hasFile('consignee_pod')) {
            $path = $request->file('consignee_pod')->store('pods', 'uploads');
            $validated['consignee_pod'] = asset('uploads/' . $path);
        }
        if (!empty($validated['vehicle_id'])) {
            $conflictingBulty = Bulty::where('vehicle_id', $validated['vehicle_id'])
                ->whereNotIn('status', ['delivered', 'rejected'])
                ->whereHas('trip', fn($q) => $q->where('status', 'pending'))
                ->first();
            if ($conflictingBulty) {
                return back()->withErrors(['vehicle_id' => "This vehicle already has an open trip on Bilty LR: {$conflictingBulty->lr_no}. Please complete or close that trip first."])->withInput();
            }
        }

        $items = $validated['items'] ?? [];
        unset($validated['items']);

        $bulty = DB::transaction(function () use ($validated, $items, $request) {
            $parser = app(BultyDocumentParserService::class);
            $compId = !empty($validated['company_id']) ? (int) $validated['company_id'] : null;
            $brId = !empty($validated['branch_id']) ? (int) $validated['branch_id'] : null;

            if (empty($validated['consignor_id']) && ($request->filled('consignor_name') || $request->filled('consignor_gstin') || $request->filled('consignor_phone'))) {
                $consignor = $parser->resolveOrCreateConsignor([
                    'name' => $request->input('consignor_name'),
                    'phone' => $request->input('consignor_phone'),
                    'gstin' => $request->input('consignor_gstin'),
                    'address' => $request->input('consignor_address'),
                ], $compId, $brId);
                if ($consignor) {
                    $validated['consignor_id'] = $consignor->id;
                }
            }

            if (empty($validated['consignee_id']) && ($request->filled('consignee_name') || $request->filled('consignee_gstin') || $request->filled('consignee_phone'))) {
                $consignee = $parser->resolveOrCreateConsignee([
                    'name' => $request->input('consignee_name'),
                    'phone' => $request->input('consignee_phone'),
                    'gstin' => $request->input('consignee_gstin'),
                    'address' => $request->input('consignee_address'),
                ], $compId, $brId);
                if ($consignee) {
                    $validated['consignee_id'] = $consignee->id;
                }
            }

            if (empty($validated['distance_km']) && !empty($validated['from_city']) && !empty($validated['to_city'])) {
                $metrics = $this->computeRouteMetrics((int) $validated['from_city'], (int) $validated['to_city']);
                if ($metrics) {
                    $validated['distance_km'] = $metrics['distance_km'];
                    $validated['travel_time'] = $metrics['travel_time'];
                    $validated['travel_time_minutes'] = $metrics['travel_time_minutes'];
                }
            }

            $bulty = Bulty::create($validated);
            $this->syncItems($bulty, $items);
            $this->syncBultyDetail($bulty, $request);

            return $bulty;
        });

        ActivityLog::log('bulty_created', "Created bulty: {$bulty->lr_no}", $bulty);

        return redirect()->route('admin.transport.bulties.index')->with('success', 'Bulty created successfully. LR No: ' . $bulty->lr_no);
    }

    public function show(Bulty $bulty)
    {
        $user = auth()->user();
        if (!$user || (!$user->can('view bulties') && !$user->can('view trips') && !$user->can('view trip details') && !$user->isSuperAdmin())) {
            abort(403, 'Unauthorized action.');
        }

        if (!$bulty->share_token) {
            $bulty->share_token = (string) \Illuminate\Support\Str::uuid();
            $bulty->save();
        }

        $bulty->load([
            'branch',
            'consignor',
            'consignee',
            'vehicle',
            'driver',
            'originCity',
            'destinationCity',
            'bultyItems.item',
        ]);

        return view('admin.transport.bulties.show', compact('bulty'));
    }

    public function edit(Bulty $bulty)
    {
        if (!auth()->user()->can('edit bulties')) {
            abort(403, 'Unauthorized action.');
        }

        if (!auth()->user()->isBranchManager() && !auth()->user()->canAccessBranch($bulty->branch_id)) {
            abort(403, 'Unauthorized access to this bilty branch.');
        }

        $companies = [];
        if (auth()->user()->isSuperAdmin() || empty(auth()->user()->company_id) || auth()->user()->hasRole(['Admin', 'Super Admin']) || auth()->user()->can('manage companies')) {
            $companies = Company::where('status', 'active')->get();
        }

        $user = auth()->user();
        if ($user->isSuperAdmin() || $user->isCompanyAdmin()) {
            $branches = Branch::where('status', 'active');
            if ($user->isCompanyAdmin() && $user->company_id) {
                $branches->where('company_id', $user->company_id);
            }
            $branches = $branches->get();
        } else {
            $branches = Branch::where('status', 'active')->whereIn('id', $user->assigned_branch_ids)->get();
        }

        $consignors = Consignor::where('status', 'active')->get();
        $consignees = Consignee::where('status', 'active')->get();
        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();
        $cities = City::where('status', 'active')->orderBy('name')->get();
        $packagings = Packaging::where('status', 'active')->orderBy('name')->get();
        $units = Unit::where('status', 'active')->orderBy('name')->get();

        $bulty->load(['consignor', 'consignee', 'vehicle', 'driver', 'bultyItems.item', 'bultyDetail']);

        return view('admin.transport.bulties.edit', compact('bulty', 'companies', 'branches', 'consignors', 'consignees', 'suppliers', 'cities', 'packagings', 'units'));
    }

    public function update(Request $request, Bulty $bulty)
    {
        if (!auth()->user()->can('edit bulties')) {
            abort(403, 'Unauthorized action.');
        }

        if (!auth()->user()->isBranchManager() && !auth()->user()->canAccessBranch($bulty->branch_id)) {
            abort(403, 'Unauthorized access to this bilty branch.');
        }

        $request->validate([
            'material_documents' => 'nullable|array',
            'material_documents.*' => 'file|mimes:jpg,jpeg,png,pdf|max:10240',
            'material_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'pod_files' => 'nullable|array',
            'pod_files.*' => 'file|mimes:jpg,jpeg,png,pdf|max:10240',
            'pod_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'consignor_pod' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'consignee_pod' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        $validated = $this->validatedData($request, [
            'company_id' => 'nullable|exists:companies,id',
            'lr_no' => 'required|string|unique:bulties,lr_no,' . $bulty->id,
        ]);

        $user = auth()->user();
        $companyId = $request->input('company_id') ?: ($user->company_id ?: $bulty->company_id);
        $branchId = $request->input('branch_id') ?: ($user->branch_id ?: $bulty->branch_id);

        if ($branchId && !$user->isBranchManager() && !$user->canAccessBranch($branchId)) {
            return back()->withErrors(['branch_id' => 'You are not authorized to assign this branch.'])->withInput();
        }
        if ($companyId) {
            $validated['company_id'] = $companyId;
        }
        if ($branchId) {
            $validated['branch_id'] = $branchId;
        }

        if (!empty($validated['vehicle_id'])) {
            $conflictingBulty = Bulty::where('vehicle_id', $validated['vehicle_id'])
                ->where('id', '!=', $bulty->id)
                ->whereNotIn('status', ['delivered', 'rejected'])
                ->whereHas('trip', fn($q) => $q->where('status', 'pending'))
                ->first();
            if ($conflictingBulty) {
                return back()->withErrors(['vehicle_id' => "This vehicle already has an open trip on Bilty LR: {$conflictingBulty->lr_no}. Please complete or close that trip first."])->withInput();
            }
        }

        $items = $validated['items'] ?? [];
        unset($validated['items']);

        if ($request->hasFile('material_documents') || $request->hasFile('material_document')) {
            Bulty::deleteStoredDocumentFiles($bulty->material_document);
            $matFiles = $request->hasFile('material_documents') ? $request->file('material_documents') : [$request->file('material_document')];
            $uploadedMatUrls = [];
            foreach ($matFiles as $f) {
                if ($f && $f->isValid()) {
                    $path = $f->store('material-documents', 'uploads');
                    $uploadedMatUrls[] = asset('uploads/' . $path);
                }
            }
            if (!empty($uploadedMatUrls)) {
                $validated['material_document'] = count($uploadedMatUrls) === 1 ? $uploadedMatUrls[0] : json_encode($uploadedMatUrls);
                $validated['material_document_status'] = false;
            }
        }

        if ($request->hasFile('pod_files') || $request->hasFile('pod_document')) {
            Bulty::deleteStoredDocumentFiles($bulty->pod_document);
            $podFiles = $request->hasFile('pod_files') ? $request->file('pod_files') : [$request->file('pod_document')];
            $uploadedPodUrls = [];
            foreach ($podFiles as $f) {
                if ($f && $f->isValid()) {
                    $path = $f->store('pods', 'uploads');
                    $uploadedPodUrls[] = asset('uploads/' . $path);
                }
            }
            if (!empty($uploadedPodUrls)) {
                $validated['pod_document'] = count($uploadedPodUrls) === 1 ? $uploadedPodUrls[0] : json_encode($uploadedPodUrls);
                $validated['pod_document_status'] = false;
            }
        }
        if ($request->hasFile('consignor_pod')) {
            $path = $request->file('consignor_pod')->store('pods', 'uploads');
            $validated['consignor_pod'] = asset('uploads/' . $path);
        }
        if ($request->hasFile('consignee_pod')) {
            $path = $request->file('consignee_pod')->store('pods', 'uploads');
            $validated['consignee_pod'] = asset('uploads/' . $path);
        }

        DB::transaction(function () use ($bulty, $validated, $items, $request) {
            if (empty($validated['distance_km']) && !empty($validated['from_city']) && !empty($validated['to_city'])) {
                $metrics = $this->computeRouteMetrics((int) $validated['from_city'], (int) $validated['to_city']);
                if ($metrics) {
                    $validated['distance_km'] = $metrics['distance_km'];
                    $validated['travel_time'] = $metrics['travel_time'];
                    $validated['travel_time_minutes'] = $metrics['travel_time_minutes'];
                }
            }

            $bulty->update($validated);
            $this->syncItems($bulty, $items);
            $this->syncBultyDetail($bulty, $request);
        });

        ActivityLog::log('bulty_updated', "Updated bulty: {$bulty->lr_no}", $bulty);

        return redirect()->route('admin.transport.bulties.index')->with('success', 'Bulty updated successfully. LR No: ' . $bulty->lr_no);
    }

    private function authorizeBultyAction(Bulty $bulty, ?string $permission = null): void
    {
        $user = auth()->user();
        if (!$user) {
            abort(401);
        }

        if ($user->isSuperAdmin()) {
            return;
        }

        // Verify company access for non-superadmin
        if ($bulty->company_id && method_exists($user, 'canAccessCompany') && !$user->canAccessCompany($bulty->company_id)) {
            abort(403, 'Unauthorized action. You do not have access to this company.');
        }

        if ($permission) {
            if ($permission === 'approve bulty material document' || $permission === 'approve bilty material document') {
                $canApproveMaterial = $user->isCompanyAdmin()
                    || $user->can('approve bulty material document')
                    || $user->can('approve bilty material document')
                    || $user->can('approve material document')
                    || $user->can('approve material documents')
                    || $user->can('approve bulty documents')
                    || $user->can('approve bilty documents')
                    || $user->can('approve documents')
                    || $user->can('edit bulties')
                    || $user->can('edit bilties')
                    || ($user->isBranchManager() && method_exists($user, 'canAccessBranch') && $user->canAccessBranch($bulty->branch_id));

                if (!$canApproveMaterial) {
                    abort(403, 'Unauthorized action. You do not have permission to approve material documents.');
                }
                return;
            }

            if ($permission === 'approve bulty pod' || $permission === 'approve bilty pod') {
                $canApprovePod = $user->isCompanyAdmin()
                    || $user->can('approve bulty pod')
                    || $user->can('approve bilty pod')
                    || $user->can('approve pod')
                    || $user->can('approve pod document')
                    || $user->can('approve bulty documents')
                    || $user->can('approve bilty documents')
                    || $user->can('approve documents')
                    || $user->can('edit bulties')
                    || $user->can('edit bilties')
                    || ($user->isBranchManager() && method_exists($user, 'canAccessBranch') && $user->canAccessBranch($bulty->branch_id));

                if (!$canApprovePod) {
                    abort(403, 'Unauthorized action. You do not have permission to approve POD documents.');
                }
                return;
            }

            if ($permission === 'print bulties' || $permission === 'print bilties') {
                $canPrint = $user->isCompanyAdmin()
                    || $user->can('print bulties')
                    || $user->can('print bilties')
                    || $user->can('view bulties')
                    || $user->can('view bilties')
                    || $user->can('edit bulties')
                    || $user->can('edit bilties')
                    || $user->can('print invoices');

                if (!$canPrint) {
                    abort(403, 'Unauthorized action. You do not have permission to print bills.');
                }
                return;
            }

            $altPermission = str_contains($permission, 'bulty')
                ? str_replace('bulty', 'bilty', $permission)
                : (str_contains($permission, 'bilty') ? str_replace('bilty', 'bulty', $permission) : null);

            if (!$user->can($permission) && (!$altPermission || !$user->can($altPermission)) && !$user->isCompanyAdmin()) {
                abort(403, 'Unauthorized action. You do not have the required permission.');
            }
        }
    }

    public function approveDocument(Bulty $bulty)
    {
        return $this->approveMaterialDocument($bulty);
    }

    public function rejectDocument(Bulty $bulty)
    {
        return $this->rejectMaterialDocument($bulty);
    }

    public function approveMaterialDocument(Bulty $bulty)
    {
        $this->authorizeBultyAction($bulty, 'approve bulty material document');

        if (!$bulty->material_document) {
            return back()->with('error', 'Cannot approve material document: no document uploaded.');
        }

        $bulty->material_document_status = true;
        $bulty->status = 'dispatched';
        $bulty->save();

        ActivityLog::log('material_document_approved', "Approved material document for bulty: {$bulty->lr_no}", $bulty);

        return back()->with('success', 'Material document approved successfully. Status updated to Dispatched.');
    }

    public function rejectMaterialDocument(Bulty $bulty)
    {
        $this->authorizeBultyAction($bulty, 'approve bulty material document');

        Bulty::deleteStoredDocumentFiles($bulty->material_document);

        $bulty->material_document = null;
        $bulty->material_document_status = false;
        $bulty->save();

        ActivityLog::log('material_document_rejected', "Rejected material document for bulty: {$bulty->lr_no}", $bulty);

        return back()->with('success', 'Material document rejected and removed.');
    }

    public function approvePodDocument(Request $request, Bulty $bulty)
    {
        $this->authorizeBultyAction($bulty, 'approve bulty pod');

        if (!$bulty->pod_document) {
            return back()->with('error', 'Cannot approve POD: no POD document uploaded.');
        }

        $bulty->pod_document_status = true;
        $bulty->status = 'delivered';

        if ($request->filled('delivered_at')) {
            $ts = strtotime($request->input('delivered_at'));
            if ($ts !== false) {
                $bulty->delivered_at = date('Y-m-d H:i:s', $ts);
                $bulty->delivery_date = date('Y-m-d', $ts);
                $bulty->delivery_time = date('h:i A', $ts);
            }
        } elseif ($request->filled('delivery_date')) {
            $d = $request->input('delivery_date');
            $t = $request->input('delivery_time', '00:00:00');
            $ts = strtotime("$d $t");
            if ($ts !== false) {
                $bulty->delivered_at = date('Y-m-d H:i:s', $ts);
                $bulty->delivery_date = date('Y-m-d', $ts);
                $bulty->delivery_time = date('h:i A', $ts);
            }
        } else {
            if (empty($bulty->delivered_at)) {
                $now = now();
                $bulty->delivered_at = $now;
                if (empty($bulty->delivery_date)) {
                    $bulty->delivery_date = $now->toDateString();
                }
                if (empty($bulty->delivery_time)) {
                    $bulty->delivery_time = $now->format('h:i A');
                }
            }
        }

        $bulty->save();

        if ($bulty->bultyDetail) {
            $bulty->bultyDetail->update([
                'delivered_at' => $bulty->delivered_at,
                'delivery_date' => $bulty->delivery_date,
                'delivery_time' => $bulty->delivery_time,
            ]);
        }

        if ($bulty->trip) {
            $bulty->trip->update(['status' => 'complete']);
        }

        ActivityLog::log('pod_approved', "Approved POD for bulty: {$bulty->lr_no}", $bulty);

        return back()->with('success', 'POD approved successfully with delivery date & time. Status updated to Delivered.');
    }

    public function updateDeliveryDateTime(Request $request, Bulty $bulty)
    {
        $this->authorizeBultyAction($bulty, 'edit bulties');

        $request->validate([
            'delivered_at' => 'nullable',
            'delivery_date' => 'nullable|date',
            'delivery_time' => 'nullable|string|max:50',
        ]);

        if ($request->filled('delivered_at')) {
            $ts = strtotime($request->input('delivered_at'));
            if ($ts !== false) {
                $bulty->delivered_at = date('Y-m-d H:i:s', $ts);
                $bulty->delivery_date = date('Y-m-d', $ts);
                $bulty->delivery_time = date('h:i A', $ts);
            }
        } elseif ($request->filled('delivery_date')) {
            $d = $request->input('delivery_date');
            $t = $request->input('delivery_time', '00:00:00');
            $ts = strtotime("$d $t");
            if ($ts !== false) {
                $bulty->delivered_at = date('Y-m-d H:i:s', $ts);
                $bulty->delivery_date = date('Y-m-d', $ts);
                $bulty->delivery_time = date('h:i A', $ts);
            }
        }

        $bulty->save();

        if ($bulty->bultyDetail) {
            $bulty->bultyDetail->update([
                'delivered_at' => $bulty->delivered_at,
                'delivery_date' => $bulty->delivery_date,
                'delivery_time' => $bulty->delivery_time,
            ]);
        }

        ActivityLog::log('delivery_datetime_updated', "Updated delivery date/time for bulty: {$bulty->lr_no}", $bulty);

        return back()->with('success', 'Delivery date & time updated successfully.');
    }

    public function rejectPodDocument(Bulty $bulty)
    {
        $this->authorizeBultyAction($bulty, 'approve bulty pod');

        Bulty::deleteStoredDocumentFiles($bulty->pod_document);

        $bulty->pod_document = null;
        $bulty->pod_document_status = false;
        $bulty->save();

        ActivityLog::log('pod_rejected', "Rejected POD for bulty: {$bulty->lr_no}", $bulty);

        return back()->with('success', 'POD rejected. Driver can re-upload.');
    }

    public function generatePdf(Bulty $bulty)
    {
        $bulty->load([
            'branch', 'consignor', 'consignee', 'vehicle', 'driver',
            'originCity', 'destinationCity', 'bultyItems', 'company', 'bultyDetail',
        ]);

        $pdf = Pdf::loadView('admin.transport.bulties.pdf', compact('bulty'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download("Bulty-{$bulty->lr_no}.pdf");
    }

    public function printBill(Bulty $bulty)
    {
        $this->authorizeBultyAction($bulty, 'print bulties');

        $bulty->load([
            'branch', 'consignor', 'consignee', 'vehicle', 'driver',
            'originCity', 'destinationCity', 'bultyItems', 'company', 'bultyDetail',
            'invoice.company', 'invoice.consignor', 'invoice.gstMaster',
        ]);

        $existingInvoice = $bulty->invoice ?? null;

        // If this bulty already has an invoice that uses custom template or toll, redirect or render seamlessly
        if ($existingInvoice) {
            if ($existingInvoice->invoice_type === 'toll') {
                return redirect()->route('admin.transport.invoices.toll-print', $existingInvoice->id);
            }
            if (in_array($existingInvoice->template_type, ['nathdwara', 'gypsum'])) {
                return redirect()->route('admin.transport.invoices.show', $existingInvoice->id);
            }
        }

        $freightTotal = floatval($bulty->freight_charges) - floatval($bulty->advance_amount);
        $gstTotal = floatval($bulty->gst_amount);
        $otherTotal = floatval($bulty->other_charges);
        $grandTotal = $freightTotal + $gstTotal + $otherTotal;
        $amountInWords = \App\Http\Controllers\Admin\Transport\BillingController::convertNumberToWords($grandTotal);

        $invoiceCompany = $existingInvoice?->company ?? $bulty->company;
        $consignorModel = $existingInvoice?->consignor ?? $bulty->consignor;

        $invoiceConsignor = (object) [
            'name' => $consignorModel->name ?? '-',
            'address' => $consignorModel->address ?? '-',
            'city' => $consignorModel->city ?? '',
            'state' => $consignorModel->state ?? '',
            'pincode' => $consignorModel->pincode ?? '',
            'vendor_code' => $consignorModel->vendor_code ?? '',
            'gst_no' => $consignorModel->gst_no ?? ($consignorModel->gstin ?? '-')
        ];

        $billNumber = $existingInvoice?->bill_number ?? ($bulty->invoice_number ?? $bulty->lr_no);
        $vendorCode = $consignorModel->vendor_code ?? ($existingInvoice?->vendor_code ?? '');
        $bulties = collect([$bulty]);
        $gstPercentage = $existingInvoice?->gstMaster ? floatval($existingInvoice->gstMaster->percentage) : 0;

        $bankAccountNo = $invoiceCompany && $invoiceCompany->bank_account_no ? $invoiceCompany->bank_account_no : '';
        $bankIfsc = $invoiceCompany && $invoiceCompany->bank_ifsc ? $invoiceCompany->bank_ifsc : '';
        $bankHolder = $invoiceCompany && $invoiceCompany->bank_holder_name ? strtoupper($invoiceCompany->bank_holder_name) : '';
        $grnNewPage = $existingInvoice?->grn_new_page ?? false;

        return view('admin.transport.bulties.print_bill', compact(
            'invoiceCompany', 'existingInvoice', 'invoiceConsignor', 'billNumber', 'vendorCode',
            'bulties', 'gstPercentage', 'freightTotal', 'gstTotal', 'otherTotal', 'grandTotal',
            'amountInWords', 'bankAccountNo', 'bankIfsc', 'bankHolder', 'grnNewPage'
        ));
    }

    public function sendMail(Request $request, Bulty $bulty)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            Log::info('Attempting to send Bilty PDF email', [
                'bulty_id' => $bulty->id,
                'email' => $request->email
            ]);
            
            \App\Services\UserMailService::send($request->email, new BultyMail($bulty), auth()->user());

            Log::info('Bilty PDF emailed successfully', [
                'bulty_id' => $bulty->id,
                'lr_no' => $bulty->lr_no,
                'to' => $request->email,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bilty PDF sent successfully to ' . $request->email,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to send Bilty PDF email', [
                'bulty_id' => $bulty->id,
                'lr_no' => $bulty->lr_no,
                'to' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage(),
                'trace' => env('APP_DEBUG') ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    public function reject(Bulty $bulty)
    {
        $this->authorizeBultyAction($bulty, 'cancel bulties');

        if (!in_array($bulty->status, ['pending', 'planned'])) {
            return back()->with('error', 'Only bilties with Pending or Planned status can be rejected.');
        }

        $lrNo = $bulty->lr_no;
        DB::transaction(function () use ($bulty) {
            $bulty->update(['status' => 'rejected']);
            $bulty->delete();
        });

        ActivityLog::log('bulty_rejected', "Rejected bulty: {$lrNo}");

        return redirect()->route('admin.transport.bulties.index')->with('success', 'Bulty rejected successfully.');
    }

    public function trashed()
    {
        if (!auth()->user()->can('restore bulties') && !auth()->user()->can('force delete bulties')) {
            abort(403, 'Unauthorized action.');
        }

        $bulties = Bulty::onlyTrashed()->with(['branch', 'consignor', 'consignee', 'originCity', 'destinationCity', 'bultyItems'])
            ->orderBy('deleted_at', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();

        return view('admin.transport.bulties.trashed', compact('bulties'));
    }

    public function restore($id)
    {
        $bulty = Bulty::withTrashed()->findOrFail($id);
        $this->authorizeBultyAction($bulty, 'restore bulties');

        $bulty = Bulty::withTrashed()->findOrFail($id);
        $bulty->restore();

        ActivityLog::log('bulty_restored', "Restored bulty: {$bulty->lr_no}");

        return redirect()->route('admin.transport.bulties.trashed')->with('success', 'Bulty restored successfully.');
    }

    public function forceDelete($id)
    {
        $bulty = Bulty::withTrashed()->findOrFail($id);
        $this->authorizeBultyAction($bulty, 'force delete bulties');

        $lrNo = $bulty->lr_no;

        $fileFields = ['material_document', 'consignor_pod', 'consignee_pod', 'pod_document'];
        foreach ($fileFields as $field) {
            if ($bulty->$field) {
                Bulty::deleteStoredDocumentFiles($bulty->$field);
            }
        }

        $bulty->forceDelete();

        ActivityLog::log('bulty_force_deleted', "Permanently deleted bulty: {$lrNo}");

        return redirect()->route('admin.transport.bulties.trashed')->with('success', 'Bulty permanently deleted.');
    }

    public function destroy(Bulty $bulty)
    {
        $this->authorizeBultyAction($bulty, 'delete bulties');

        if (!in_array($bulty->status, ['pending', 'planned'])) {
            return back()->with('error', 'Only bilties with Pending or Planned status can be deleted.');
        }

        $lrNo = $bulty->lr_no;
        $bulty->delete();

        ActivityLog::log('bulty_deleted', "Deleted bulty: {$lrNo}");

        return redirect()->route('admin.transport.bulties.index')->with('success', 'Bulty deleted successfully.');
    }

    private function validatedData(Request $request, array $extraRules = []): array
    {
        $request->merge([
            'consignor_id' => $request->filled('consignor_id') ? $request->consignor_id : null,
            'consignee_id' => $request->filled('consignee_id') ? $request->consignee_id : null,
        ]);

        return $request->validate(array_merge([
            'branch_id' => 'required|exists:branches,id',
            'lr_date' => "required|date|before_or_equal:9999-12-31",
            'from_city' => 'required|exists:cities,id',
            'to_city' => 'required|exists:cities,id',
            'distance_km' => 'nullable|numeric|min:0',
            'travel_time' => 'nullable|string|max:100',
            'travel_time_minutes' => 'nullable|integer|min:0',
            'consignor_id' => 'nullable|exists:consignors,id',
            'consignee_id' => 'nullable|exists:consignees,id',
            'declared_value' => 'nullable|numeric|min:0',
            'freight_charges' => 'nullable|numeric|min:0',
            'gst_type' => 'nullable|in:cgst_sgst,igst,none',
            'gst_master_id' => 'nullable|exists:gst_masters,id',
            'gst_amount' => 'nullable|numeric|min:0',
            'other_charges' => 'nullable|numeric|min:0',
            'damage_amount' => 'nullable|numeric|min:0',
            'shortage_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'nullable|numeric|min:0',
            'payment_type' => 'required|in:paid,topay,tobill',
            'mode' => 'nullable|string|max:255',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'remark' => 'nullable|string|max:1000',
            'bilty_commission' => 'nullable|numeric|min:0',
            'order_number' => 'nullable|string|max:255',
            'delivery_number' => 'nullable|string|max:255',
            'delivered_at' => 'nullable',
            'delivery_date' => "nullable|date|before_or_equal:9999-12-31",
            'delivery_time' => 'nullable|string|max:50',
            'from_no' => 'nullable|string|max:255',
            'e_lr_no' => 'nullable|string|max:255',
            'invoice_number' => 'nullable|string|max:255',
            'invoice_date' => "nullable|date|before_or_equal:9999-12-31",
            'eway_bill_no' => 'nullable|string|max:255',
            'generation_date' => "nullable|date|before_or_equal:9999-12-31",
            'expiry_date' => "nullable|date|before_or_equal:9999-12-31",
            'advance_amount' => 'nullable|numeric|min:0',
            'remaining_amount' => 'nullable|numeric|min:0',
            'items' => 'nullable|array',
            'items.*.item_id' => 'nullable|exists:items,id',
            'items.*.item_name' => 'nullable|string|max:255',
            'items.*.packaging_type' => 'nullable|string|max:255',
            'items.*.articles' => 'nullable|integer|min:0',
            'items.*.weight' => 'nullable|numeric|min:0',
            'items.*.unit' => 'nullable|string|max:50',
            'items.*.freight_per_mt' => 'nullable|numeric|min:0',
            'items.*.amount' => 'nullable|numeric|min:0',
            // bulty_details fields
            'posting_date' => "nullable|date|before_or_equal:9999-12-31",
            'po_no' => 'nullable|string|max:255',
            'po_item' => 'nullable|string|max:255',
            'mat_doc' => 'nullable|string|max:255',
            'gate_entry_no' => 'nullable|string|max:255',
            'challan_no' => 'nullable|string|max:255',
            'challan_date' => "nullable|date|before_or_equal:9999-12-31",
            'transporter_code' => 'nullable|string|max:255',
            'transporter_name' => 'nullable|string|max:255',
            'gate_out_date' => "nullable|date|before_or_equal:9999-12-31",
            'invoice_doc' => 'nullable|string|max:255',
            'inv_date' => "nullable|date|before_or_equal:9999-12-31",
            'invoice_time' => 'nullable',
            'grn_no' => 'nullable|string|max:255',
            'grn_date' => "nullable|date|before_or_equal:9999-12-31",
            'grn_time' => 'nullable',
            'recd_qty' => 'nullable|numeric|min:0',
            'arrival_time' => 'nullable',
            'shortage_grn_no' => 'nullable|string|max:255',
            'shortage_grn_date' => "nullable|date|before_or_equal:9999-12-31",
            'short_qty' => 'nullable|numeric|min:0',
            'ul_date' => "nullable|date|before_or_equal:9999-12-31",
            'ul_rate' => 'nullable|numeric|min:0',
            'bag_ld' => 'nullable|integer|min:0',
            'bag_ul' => 'nullable|integer|min:0',
            'bag_short' => 'nullable|integer|min:0',
            'rate_mt' => 'nullable|numeric|min:0',
            'challan_qty' => 'nullable|numeric|min:0',
            'final_wgt' => 'nullable|numeric|min:0',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'description_services' => 'nullable|string|max:2000',
            'mn_no' => 'nullable|string|max:255',
            'bill_no' => 'nullable|string|max:255',
            'supplier_no' => 'nullable|string|max:255',
            'material_name' => 'nullable|string|max:255',
            'material_no' => 'nullable|string|max:255',
            'depot_name' => 'nullable|string|max:255',
            'billed_qty' => 'nullable|numeric|min:0',
        ], $extraRules));

        if (!empty($validated['lr_date'])) {
            $lrTs = strtotime($validated['lr_date']);
            if ($lrTs !== false) {
                $validated['lr_date'] = date('Y-m-d H:i:s', $lrTs);
            }
        }

        if (!empty($validated['delivered_at'])) {
            $ts = strtotime($validated['delivered_at']);
            if ($ts !== false) {
                $validated['delivered_at'] = date('Y-m-d H:i:s', $ts);
                if (empty($validated['delivery_date'])) {
                    $validated['delivery_date'] = date('Y-m-d', $ts);
                }
                if (empty($validated['delivery_time'])) {
                    $validated['delivery_time'] = date('h:i A', $ts);
                }
            }
        } elseif (!empty($validated['delivery_date'])) {
            $time = !empty($validated['delivery_time']) ? $validated['delivery_time'] : '00:00:00';
            $ts = strtotime($validated['delivery_date'] . ' ' . $time);
            if ($ts !== false) {
                $validated['delivered_at'] = date('Y-m-d H:i:s', $ts);
            }
        }

        return $validated;
    }

    private function syncItems(Bulty $bulty, array $items): void
    {
        $rows = collect($items)
            ->filter(fn ($item) => !empty($item['item_id']) || !empty($item['item_name']))
            ->map(function ($item) {
                $masterItem = null;

                if (!empty($item['item_id'])) {
                    $masterItem = Item::find($item['item_id']);
                } elseif (!empty($item['item_name'])) {
                    $masterItem = app(BultyDocumentParserService::class)->resolveOrCreateItemByName($item['item_name']);
                }

                $weight = (float) ($item['weight'] ?? 0);
                $freight = (float) ($item['freight_per_mt'] ?? 0);
                $amount = array_key_exists('amount', $item) ? (float) $item['amount'] : $weight * $freight;

                return [
                    'item_id' => $masterItem?->id,
                    'item_name' => $masterItem?->name ?? ($item['item_name'] ?? null),
                    'packaging_type' => $item['packaging_type'] ?? null,
                    'articles' => (int) ($item['articles'] ?? 0),
                    'weight' => $weight,
                    'unit' => $item['unit'] ?? null,
                    'freight_per_mt' => $freight,
                    'amount' => $amount,
                ];
            })
            ->values()
            ->all();

        $bulty->bultyItems()->delete();

        if (!empty($rows)) {
            $bulty->bultyItems()->createMany($rows);
        }
    }

    private function hasSubmittedItems(array $items): bool
    {
        return collect($items)->contains(fn ($item) => !empty($item['item_id']) || !empty($item['item_name']));
    }

    private function syncBultyDetail(Bulty $bulty, Request $request): void
    {
        $detailFields = [
            'posting_date', 'po_no', 'po_item', 'mat_doc', 'gate_entry_no', 'challan_no',
            'challan_date', 'transporter_code', 'transporter_name',
            'gate_out_date', 'invoice_doc', 'inv_date', 'invoice_time',
            'grn_no', 'grn_date', 'grn_time', 'recd_qty', 'arrival_time',
            'shortage_grn_no', 'shortage_grn_date', 'short_qty',
            'ul_date', 'ul_rate', 'bag_ld', 'bag_ul', 'bag_short', 'rate_mt', 'qty_mt',
            'challan_qty', 'final_wgt', 'supplier_id',
            'description_services',
            'mn_no', 'bill_no', 'supplier_no', 'material_name', 'material_no',
            'depot_name', 'billed_qty',
            'delivery_date', 'delivery_time', 'delivered_at',
        ];

        $data = [];
        foreach ($detailFields as $field) {
            if ($request->has($field)) {
                $data[$field] = $request->input($field);
            }
        }

        if (!empty($data)) {
            // Map form field name to database column where they differ
            if (isset($data['inv_date'])) {
                $data['invoice_date'] = $data['inv_date'];
                unset($data['inv_date']);
            }

            // Auto-set qty_mt from sum of bultyItem weights only if user didn't provide one
            if (empty($data['qty_mt']) || floatval($data['qty_mt']) <= 0) {
                $bulty->load('bultyItems');
                $itemWeight = $bulty->bultyItems->pluck('weight')->map(fn($w) => (float)$w)->sum();
                if ($itemWeight > 0) {
                    $data['qty_mt'] = $itemWeight;
                }
            }

            if (!empty($bulty->delivered_at) && empty($data['delivered_at'])) {
                $data['delivered_at'] = $bulty->delivered_at;
            }
            if (!empty($bulty->delivery_date) && empty($data['delivery_date'])) {
                $data['delivery_date'] = $bulty->delivery_date;
            }
            if (!empty($bulty->delivery_time) && empty($data['delivery_time'])) {
                $data['delivery_time'] = $bulty->delivery_time;
            }

            $bulty->bultyDetail()->updateOrCreate(['bulty_id' => $bulty->id], $data);
        }
    }
}
