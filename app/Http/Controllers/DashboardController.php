<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Facility;
use App\Models\MaintenancePayment;
use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return match ($user->role) {
            'admin' => $this->adminDashboard(),
            'maintenance' => $this->maintenanceDashboard(),
            default => $this->userDashboard(),
        };
    }

    public function userDashboard()
    {
        $reports = Auth::user()->reports()->with(['category', 'facility'])->latest()->get();

        return view('dashboard', [
            'reports' => $reports,
            'roleContext' => 'user',
        ]);
    }

    public function adminDashboard()
    {
        $reports = Report::with(['user', 'category', 'facility'])->latest()->get();
        $users = User::latest()->get();

        return view('admin.dashboard', compact('reports', 'users'));
    }

    public function maintenanceDashboard()
    {
        $categories = Auth::user()->maintenanceCategories()->orderBy('name')->get();
        $reports = Report::with(['user', 'category', 'facility'])
            ->whereIn('status', ['verified', 'on_progress', 'completed'])
            ->whereIn('category_id', $this->maintenanceCategoryIds())
            ->latest()
            ->get();

        return view('maintenance.dashboard', compact('reports', 'categories'));
    }

    public function createReport()
    {
        return view('report.create', [
            'categories' => Category::orderBy('name')->get(),
            'facilities' => Facility::orderBy('name')->get(),
        ]);
    }

    public function storeReport(Request $request)
    {
        $reportData = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $reportData['image'] = $request->file('image')->store('reports', 'public');
        }

        $report = Auth::user()->reports()->create($reportData + ['status' => 'pending']);
        $this->recordHistory($report, 'pending', 'Laporan dibuat oleh pelapor.');

        return redirect()->route('user.reports.index')->with('success', 'Laporan berhasil dikirim.');
    }

    public function historyReport()
    {
        $reports = Auth::user()->reports()->with(['category', 'facility'])->latest()->get();

        return view('report.history', compact('reports'));
    }

    public function profile()
    {
        return view('profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $profileData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['nullable', 'string', Rule::unique('users', 'nim')->ignore($user->id)],
            'email' => ['required', 'string', 'email', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($profileData);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function adminReports()
    {
        $reports = Report::with(['user', 'category.maintenanceUser', 'facility'])->latest()->get();

        return view('admin.reports', compact('reports'));
    }

    public function adminHistory()
    {
        $histories = ReportHistory::with(['report.user', 'report.category.maintenanceUser', 'report.facility', 'creator'])
            ->latest('created_at')
            ->get();

        return view('admin.history', compact('histories'));
    }

    public function adminCategories()
    {
        $categories = Category::with(['maintenanceUser', 'reports'])->orderBy('name')->get();

        return view('admin.categories', compact('categories'));
    }

    public function storeAdminCategory(Request $request)
    {
        $categoryData = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')],
            'description' => ['nullable', 'string'],
            'maintenance_email' => ['required', 'email', 'max:255'],
        ]);

        $maintenanceUser = User::firstOrCreate(
            ['email' => $categoryData['maintenance_email']],
            [
                'name' => 'Maintenance '.$categoryData['name'],
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'role' => 'maintenance',
            ]
        );

        if ($maintenanceUser->role !== 'maintenance') {
            return back()
                ->withInput()
                ->withErrors(['maintenance_email' => 'Email ini sudah digunakan oleh user non-maintenance.']);
        }

        Category::create([
            'name' => $categoryData['name'],
            'description' => $categoryData['description'] ?? null,
            'maintenance_user_id' => $maintenanceUser->id,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroyAdminCategory(Category $category)
    {
        if ($category->reports()->exists()) {
            return back()->withErrors([
                'category_delete' => 'Kategori tidak bisa dihapus karena masih digunakan oleh laporan.',
            ]);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    public function adminFacilities()
    {
        $facilities = Facility::with(['reports.category', 'reports.user'])
            ->orderBy('location')
            ->orderBy('name')
            ->get();

        return view('admin.facilities', compact('facilities'));
    }

    public function adminUsers()
    {
        $users = User::with(['reports', 'maintenanceCategories'])
            ->orderByRaw("FIELD(role, 'admin', 'maintenance', 'user')")
            ->orderBy('name')
            ->get();

        return view('admin.users', compact('users'));
    }

    public function adminPayments()
    {
        $payments = MaintenancePayment::with(['report.category', 'report.facility', 'maintenanceUser', 'payer'])
            ->latest()
            ->get();

        $completedReportsWithoutPayment = Report::with(['category.maintenanceUser', 'facility', 'user', 'payment'])
            ->where('status', 'completed')
            ->where(function ($query) {
                $query->whereDoesntHave('payment')
                    ->orWhereHas('payment', function ($paymentQuery) {
                        $paymentQuery
                            ->where('status', 'pending')
                            ->whereNull('snap_token');
                    });
            })
            ->latest('updated_at')
            ->get();

        return view('admin.payments', compact('payments', 'completedReportsWithoutPayment'));
    }

    public function storeAdminPayment(Request $request, Report $report)
    {
        abort_unless($report->status === 'completed', 403);

        $paymentData = $request->validate([
            'material_cost' => ['required', 'integer', 'min:0'],
            'service_fee' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string'],
        ]);

        $maintenanceUserId = $report->category?->maintenance_user_id;
        abort_unless($maintenanceUserId, 422);

        $totalAmount = $paymentData['material_cost'] + $paymentData['service_fee'];
        abort_unless($totalAmount > 0, 422);

        $payment = MaintenancePayment::updateOrCreate([
            'report_id' => $report->id,
        ], [
            'maintenance_user_id' => $maintenanceUserId,
            'paid_by' => Auth::id(),
            'material_cost' => $paymentData['material_cost'],
            'service_fee' => $paymentData['service_fee'],
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'midtrans_order_id' => 'LKP-PAY-'.now()->format('YmdHis').'-'.$report->id,
            'snap_token' => null,
            'snap_redirect_url' => null,
            'note' => $paymentData['note'] ?? null,
        ]);

        $this->createMidtransSnapTransaction($payment);

        return redirect()->route('admin.payments.index')->with('success', 'Transaksi Snap berhasil dibuat. Lanjutkan pembayaran melalui tombol Bayar via Midtrans.');
    }

    public function syncAdminPayment(MaintenancePayment $payment)
    {
        abort_unless($payment->midtrans_order_id, 422);

        $this->syncPaymentStatusFromMidtrans($payment);

        return response()->json([
            'message' => 'Status pembayaran berhasil disinkronkan.',
            'status' => $payment->fresh()->status,
        ]);
    }

    public function updateReportStatus(Request $request, Report $report)
    {
        $statusData = $request->validate([
            'status' => ['required', Rule::in(['verified', 'rejected'])],
            'admin_note' => ['nullable', 'string'],
        ]);

        $report->update($statusData);
        $this->recordHistory($report, $statusData['status'], $statusData['admin_note'] ?? null);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function maintenanceTasks()
    {
        $reports = Report::with(['user', 'category', 'facility'])
            ->whereIn('status', ['verified', 'on_progress'])
            ->whereIn('category_id', $this->maintenanceCategoryIds())
            ->latest()
            ->get();

        return view('maintenance.tasks', compact('reports'));
    }

    public function maintenanceHistory()
    {
        $reports = Report::with(['user', 'category', 'facility', 'histories.creator'])
            ->where('status', 'completed')
            ->whereIn('category_id', $this->maintenanceCategoryIds())
            ->latest('updated_at')
            ->get();

        return view('maintenance.history', compact('reports'));
    }

    public function maintenanceProfile()
    {
        $categories = Auth::user()->maintenanceCategories()->orderBy('name')->get();

        return view('maintenance.profile', compact('categories'));
    }

    public function updateMaintenancePassword(Request $request)
    {
        $passwordData = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($passwordData['password']),
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function updateMaintenanceStatus(Request $request, Report $report)
    {
        abort_unless(in_array($report->category_id, $this->maintenanceCategoryIds(), true), 403);

        $maintenanceData = $request->validate([
            'status' => ['required', Rule::in(['on_progress', 'completed'])],
            'maintenance_note' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($report->image) {
                Storage::disk('public')->delete($report->image);
            }

            $maintenanceData['image'] = $request->file('image')->store('reports', 'public');
        }

        $report->update($maintenanceData);
        $this->recordHistory($report, $maintenanceData['status'], $maintenanceData['maintenance_note'] ?? null);

        if ($maintenanceData['status'] === 'completed' && ! $report->payment()->exists()) {
            MaintenancePayment::create([
                'report_id' => $report->id,
                'maintenance_user_id' => Auth::id(),
                'total_amount' => 0,
                'status' => 'pending',
            ]);
        }

        return back()->with('success', 'Progress perbaikan berhasil diperbarui.');
    }

    public function maintenanceWallet()
    {
        $payments = Auth::user()
            ->maintenancePayments()
            ->with(['report.category', 'report.facility'])
            ->latest()
            ->get();

        return view('maintenance.wallet', [
            'payments' => $payments,
            'paidTotal' => $payments->where('status', 'paid')->sum('total_amount'),
            'pendingTotal' => $payments->where('status', 'pending')->sum('total_amount'),
        ]);
    }

    public function updateMaintenancePayout(Request $request)
    {
        $payoutData = $request->validate([
            'payout_method' => ['required', 'string', 'max:50'],
            'payout_account_name' => ['required', 'string', 'max:255'],
            'payout_account_number' => ['required', 'string', 'max:100'],
        ]);

        Auth::user()->update($payoutData);

        return back()->with('success', 'Data pencairan berhasil diperbarui.');
    }

    public function midtransNotification(Request $request)
    {
        $payload = $request->all();
        $serverKey = config('services.midtrans.server_key');
        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (! $serverKey || ! $orderId || ! $statusCode || ! $grossAmount || ! $signatureKey) {
            return response()->json(['message' => 'Invalid notification payload.'], 400);
        }

        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        if (! hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid Midtrans signature.'], 403);
        }

        $payment = MaintenancePayment::where('midtrans_order_id', $orderId)->firstOrFail();
        $this->updatePaymentFromMidtransPayload($payment, $payload);

        return response()->json(['message' => 'Notification processed.']);
    }

    private function recordHistory(Report $report, string $status, ?string $note = null): void
    {
        ReportHistory::create([
            'report_id' => $report->id,
            'status' => $status,
            'note' => $note,
            'created_by' => Auth::id(),
        ]);
    }

    private function maintenanceCategoryIds(): array
    {
        return Auth::user()
            ->maintenanceCategories()
            ->pluck('id')
            ->all();
    }

    private function createMidtransSnapTransaction(MaintenancePayment $payment): void
    {
        $serverKey = config('services.midtrans.server_key');

        abort_unless($serverKey, 500, 'MIDTRANS_SERVER_KEY belum dikonfigurasi.');

        $isProduction = (bool) config('services.midtrans.is_production');
        $endpoint = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payment->load(['report.user', 'report.category', 'maintenanceUser']);

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($endpoint, [
                'transaction_details' => [
                    'order_id' => $payment->midtrans_order_id,
                    'gross_amount' => $payment->total_amount,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
                'item_details' => [
                    [
                        'id' => 'material-'.$payment->report_id,
                        'price' => $payment->material_cost,
                        'quantity' => 1,
                        'name' => 'Biaya Material - '.$payment->report?->title,
                    ],
                    [
                        'id' => 'service-'.$payment->report_id,
                        'price' => $payment->service_fee,
                        'quantity' => 1,
                        'name' => 'Jasa Teknisi - '.$payment->maintenanceUser?->name,
                    ],
                ],
                'custom_field1' => 'LaporKampus PNC',
                'custom_field2' => $payment->report?->category?->name,
                'custom_field3' => $payment->maintenanceUser?->email,
            ]);

        if ($response->failed()) {
            $payment->delete();
            abort(502, 'Gagal membuat transaksi Snap Midtrans: '.$response->body());
        }

        $snapData = $response->json();

        $payment->update([
            'snap_token' => $snapData['token'] ?? null,
            'snap_redirect_url' => $snapData['redirect_url'] ?? null,
        ]);
    }

    private function syncPaymentStatusFromMidtrans(MaintenancePayment $payment): void
    {
        $serverKey = config('services.midtrans.server_key');
        abort_unless($serverKey, 500, 'MIDTRANS_SERVER_KEY belum dikonfigurasi.');

        $isProduction = (bool) config('services.midtrans.is_production');
        $endpoint = $isProduction
            ? 'https://api.midtrans.com/v2/'.$payment->midtrans_order_id.'/status'
            : 'https://api.sandbox.midtrans.com/v2/'.$payment->midtrans_order_id.'/status';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->get($endpoint);

        if ($response->failed()) {
            abort(502, 'Gagal sinkron status pembayaran Midtrans: '.$response->body());
        }

        $this->updatePaymentFromMidtransPayload($payment, $response->json());
    }

    private function updatePaymentFromMidtransPayload(MaintenancePayment $payment, array $payload): void
    {
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        $status = match ($transactionStatus) {
            'capture' => $fraudStatus === 'challenge' ? 'challenge' : 'paid',
            'settlement' => 'paid',
            'pending' => 'pending',
            'deny', 'cancel', 'expire', 'failure' => 'failed',
            default => $payment->status,
        };

        $payment->update([
            'status' => $status,
            'paid_at' => $status === 'paid' ? ($payment->paid_at ?? now()) : $payment->paid_at,
            'payment_type' => $payload['payment_type'] ?? $payment->payment_type,
            'transaction_status' => $transactionStatus,
            'fraud_status' => $fraudStatus,
            'midtrans_payload' => $payload,
            'disbursement_reference' => $payload['transaction_id'] ?? $payment->disbursement_reference,
        ]);
    }
}
