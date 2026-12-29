<?php

namespace App\Http\Controllers\Mikrotik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use App\Services\MikrotikService;

use App\Models\Mikrotik\Voucher;
use App\Models\Mikrotik\VoucherProfile;
use App\Models\Mikrotik\PaymentMikrotik;

use App\Http\Controllers\Payment\TripayController;

use Throwable;

class PaymentController extends Controller
{
    function __construct(
        TripayController $tripayPayment
    ){
        $this->tripay_payment = $tripayPayment;
    }

    private function tripayUrl(): string
    {
        // return env('TRIPAY_IS_PRODUCTION') == false
        //     ? 'https://tripay.co.id/api-sandbox'
        //     : 'https://tripay.co.id/api';
        if (env('TRIPAY_IS_PRODUCTION') == false) {
            return env('TRIPAY_SANDBOX');
        }else{
            return env('TRIPAY_PRODUCTION');
        }
    }

    private function tripayHeaders(): array
    {
        // dd(env('TRIPAY_API_KEY_SANDBOX'));
        // return [
        //     'Authorization' => 'Bearer '.env('TRIPAY_IS_PRODUCTION') == false ? env('TRIPAY_API_KEY_PRODUCTION') : env('TRIPAY_API_KEY_SANDBOX'),
        //     'Accept' => 'application/json',
        // ];
        if (env('TRIPAY_IS_PRODUCTION') == false) {
            return [
                'Authorization' => 'Bearer '.env('TRIPAY_API_KEY_SANDBOX'),
                'Accept' => 'application/json',
            ];
        }else{
            return [
                'Authorization' => 'Bearer '.env('TRIPAY_API_KEY_PRODUCTION'),
                'Accept' => 'application/json',
            ];
        }
    }

    public function channels()
    {
        try {
            $response = Http::withHeaders($this->tripayHeaders())
                ->get($this->tripayUrl() . '/merchant/payment-channel');

            if (!$response->successful() || !$response->json('success')) {
                return response()->json([
                    'success' => false,
                    'message' => $response->json('message', 'Gagal mengambil channel pembayaran.'),
                ], 422);
            }

            $channels = collect($response->json('data', []))
                ->filter(fn ($channel) => $channel['active'] ?? false)
                ->values();

            return response()->json([
                'success' => true,
                'data' => $channels,
            ]);

        } catch (\Throwable $e) {
            Log::error('Tripay Channels Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghubungi payment gateway.',
            ], 500);
        }
    }

    public function store(Request $request, MikrotikService $mikrotik)
    {
        // dd($request->all());
        $validated = $request->validate([
            'package_id' => ['required', 'integer'],
            'payment_method' => ['required', 'string', 'max:30'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:150'],
        ]);

        try {
            $package = VoucherProfile::where('id', $validated['package_id'])
                                        ->where('is_active', true)
                                        ->first();

                                        // dd($package);

            if (!$package) {
                return response()->json([
                    'success' => false,
                    'message' => 'Paket tidak ditemukan atau sudah tidak aktif.',
                ], 404);
            }

            $amount = (int) $package->price;

            // dd($amount);

            if ($amount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Harga paket tidak valid.',
                ], 422);
            }

            // Ambil channel pembayaran langsung dari Tripay.
            $channelResponse = Http::withHeaders($this->tripayHeaders())
                ->get($this->tripayUrl() . '/merchant/payment-channel');

            if (!$channelResponse->successful() || !$channelResponse->json('success')) {
                throw new \RuntimeException('Gagal mengambil channel pembayaran Tripay.');
            }

            $channel = collect($channelResponse->json('data', []))
                ->first(fn ($item) =>
                    ($item['code'] ?? null) === $validated['payment_method']
                    && ($item['active'] ?? false) === true
                );

            if (!$channel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Metode pembayaran tidak tersedia.',
                ], 422);
            }

            // Validasi nominal transaksi.
            if (
                $amount < (int) ($channel['minimum_amount'] ?? 0) ||
                $amount > (int) ($channel['maximum_amount'] ?? PHP_INT_MAX)
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nominal transaksi tidak memenuhi batas channel pembayaran.',
                ], 422);
            }

            // Hitung estimasi biaya pelanggan.
            $feeCustomer = $channel['fee_customer'] ?? [];

            $flatFee = (int) ($feeCustomer['flat'] ?? 0);
            $percentFee = (float) ($feeCustomer['percent'] ?? 0);

            $estimatedFee = $flatFee + (int) ceil(
                $amount * $percentFee / 100
            );

            $totalFee = (int) ($channel['total_fee']['flat'] ?? 0);

            $merchantRef = 'INV-' . now()->format('YmdHis')
                . '-' . strtoupper(Str::random(6));

            $customerEmail = $validated['customer_email']
                ?? auth()->user()?->email
                ?? $request->customer_email;

            if (!$customerEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email pelanggan wajib diisi untuk transaksi Tripay.',
                ], 422);
            }

            // dd($request->all());
            $batch = 'B' . now()->format('YmdHis') . Str::upper(Str::random(3));
            $userPass = strtoupper('WIFI') . strtoupper(Str::random(5)) . str_pad((string)(0 + 1), 3, '0', STR_PAD_LEFT);

            $created = DB::transaction(function () use ($package, $batch, $userPass) {
                $rows = [];
                for ($i = 0; $i < 1; $i++) {
                    $rows[] = [
                        'mikrotik_voucher_profile_id' => $package->id, 
                        'batch_code' => $batch,
                        'type' => $package->type,
                        'username' => $userPass,
                        // 'password' => Str::upper(Str::random($data['password_length'])),
                        'password' => $userPass,
                        'status' => 'pending', 'created_at' => now(), 'updated_at' => now(),
                    ];
                }
                Voucher::insert($rows);
                return Voucher::where('batch_code', $batch)->get();
            });

            // dd($created);

            foreach ($created as $voucher) {
                try {
                    $mikrotik->createVoucher($voucher, $package);
                    $voucher->update(['status' => 'synced', 'synced_at' => now()]);
                } catch (Throwable $e) {
                    report($e);
                    $voucher->update(['status' => 'failed']);
                }
            }

            // Simpan invoice terlebih dahulu.
            $payment = DB::transaction(function () use (
                $validated,
                $package,
                $amount,
                $estimatedFee,
                $merchantRef,
                $flatFee,
                $totalFee,
                $batch,
                $userPass
            ) {
                $payment = PaymentMikrotik::create([
                    'mikrotik_voucher_id' => Voucher::where('mikrotik_voucher_profile_id',$package->id)->max('id'),
                    'payment_reference' => $merchantRef,
                    // 'customer_name' => $validated['customer_name'],
                    // 'customer_phone' => $validated['customer_phone'],
                    'payment_method' => $validated['payment_method'],
                    'invoice_number' => $merchantRef,
                    'amount' => $amount,
                    'admin_fee' => $flatFee,
                    'total_amount' => $amount + $totalFee,
                    'status' => 'Pending',
                    'notes' => $userPass
                    // 'discount' => 0,
                    // 'paid_amount' => 0,
                    // 'change_amount' => 0,
                    // 'payment_reference' => null,
                    // 'created_by' => auth()->id(),
                ]);

                return $payment;
            });

            // Signature Tripay.
            if (env('TRIPAY_IS_PRODUCTION') == false) {
                $signature = hash_hmac(
                    'sha256',
                    env('TRIPAY_MERCHANT_SANDBOX')
                        . $merchantRef
                        . $amount,
                    env('TRIPAY_PRIVATE_KEY_SANDBOX')
                );
            }else{
                $signature = hash_hmac(
                    'sha256',
                    env('TRIPAY_MERCHANT_PRODUCTION')
                        . $merchantRef
                        . $amount,
                    env('TRIPAY_PRIVATE_KEY_PRODUCTION')
                );
            }

            // Request create transaction.
            $tripayResponse = Http::asForm()
                ->withHeaders($this->tripayHeaders())
                ->post($this->tripayUrl() . '/transaction/create', [
                    'method' => $validated['payment_method'],
                    'merchant_ref' => $merchantRef,
                    'amount' => $amount,
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $customerEmail,
                    'customer_phone' => $validated['customer_phone'],
                    'order_items' => [
                        [
                            'sku' => (string) $package->id,
                            'name' => $package->name,
                            'price' => $amount,
                            'quantity' => 1,
                        ],
                    ],
                    'callback_url' => env('APP_URL').'/api/callback',
                    'return_url' => route('mikrotik.frontend.paymentStatus'),
                    'expired_time' => now()->addDay()->timestamp,
                    'signature' => $signature,
                ]);

            $result = $tripayResponse->json();

            if (!$tripayResponse->successful() || !($result['success'] ?? false)) {
                $payment->update([
                    'status' => 'Failed',
                ]);

                Log::error('Tripay Create Transaction Failed', [
                    'merchant_ref' => $merchantRef,
                    'response' => $result,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal membuat transaksi pembayaran.',
                ], 422);
            }

            $data = $result['data'];

            // dd($data);

            // Simpan informasi transaksi Tripay.
            $payment->update([
                'payment_reference' => $data['reference'],
                'total_amount' => (int) (
                    $data['amount']
                ),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat.',
                'data' => [
                    'payment_id' => $payment->id,
                    'merchant_ref' => $merchantRef,
                    'reference' => $data['reference'],
                    'package_name' => $package->name,
                    'payment_method' => $data['payment_method'],
                    'payment_name' => $data['payment_name'],
                    'amount' => $data['amount'],
                    'fee_customer' => $data['fee_customer'],
                    'total_amount' => $data['amount'] + $data['fee_customer'],
                    'pay_code' => $data['pay_code'] ?? null,
                    'pay_url' => $data['pay_url'] ?? null,
                    'checkout_url' => $data['checkout_url'] ?? null,
                    'expired_time' => $data['expired_time'],
                    'status' => $data['status'],
                ],
            ]);
        } catch (\Throwable $e) {
            Log::error('Payment Store Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan ketika memproses pembayaran.',
            ], 500);
        }
    }
}
