<?php

namespace App\Http\Controllers\Mikrotik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Models\Mikrotik\Voucher;
use App\Models\Mikrotik\VoucherProfile;
use App\Services\MikrotikService;

use Throwable;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $vouchers = Voucher::with('profile:id,name')
            ->when($request->search, fn($q, $s) => $q->where('username', 'like', "%{$s}%"))
            ->when($request->type, fn($q, $t) => $q->where('type', $t))
            ->latest()->paginate(15)->withQueryString();
        $profiles = VoucherProfile::where('is_active', true)->orderBy('name')->get();
        return view('mikrotik.admin.vouchers.index', compact('vouchers', 'profiles'));
    }

    public function store(Request $request, MikrotikService $mikrotik)
    {
        $data = $request->validate([
            'voucher_profile_id' => ['required', 'exists:mikrotik_voucher_profiles,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'prefix' => ['required', 'alpha_num', 'min:2', 'max:12'],
            'password_length' => ['required', 'integer', 'min:4', 'max:16'],
            'sync_now' => ['nullable', 'boolean'],
        ]);
        $profile = VoucherProfile::where('is_active', true)->findOrFail($data['voucher_profile_id']);
        $batch = 'B' . now()->format('YmdHis') . Str::upper(Str::random(3));
        $created = DB::transaction(function () use ($data, $profile, $batch) {
            $rows = [];
            for ($i = 0; $i < $data['quantity']; $i++) {
                $userPass = strtoupper($data['prefix']) . strtoupper(Str::random(5)) . str_pad((string)($i + 1), 3, '0', STR_PAD_LEFT);
                $rows[] = [
                    'mikrotik_voucher_profile_id' => $profile->id, 
                    'batch_code' => $batch,
                    'type' => $profile->type,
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
        if ($request->boolean('sync_now')) {
            foreach ($created as $voucher) {
                try {
                    $mikrotik->createVoucher($voucher, $profile);
                    $voucher->update(['status' => 'synced', 'synced_at' => now()]);
                } catch (Throwable $e) {
                    report($e);
                    $voucher->update(['status' => 'failed']);
                }
            }
        }
        return redirect()->route('mikrotik.vouchers.index')->with('success', count($created) . ' voucher berhasil dibuat.');
    }

    public function sync(Voucher $voucher, MikrotikService $mikrotik)
    {
        try {
            $mikrotik->createVoucher($voucher, $voucher->profile);
            $voucher->update(['status' => 'synced', 'synced_at' => now()]);
            return back()->with('success', 'Voucher berhasil disinkronkan ke MikroTik.');
        } catch (Throwable $e) {
            report($e);
            $voucher->update(['status' => 'failed']);
            return back()->withErrors(['mikrotik' => 'Sinkronisasi gagal. Periksa koneksi dan log aplikasi.']);
        }
    }

    public function destroy(Voucher $voucher, MikrotikService $mikrotik)
    {
        if (in_array($voucher->status, ['synced', 'sold', 'used'], true)) {
            try { 
                $mikrotik->removeVoucher($voucher); 
            }
            catch (Throwable $e) {
                report($e);
                return back()->withErrors(['mikrotik' => 'Voucher tidak dapat dihapus dari router.']);
            }
        }
        $voucher->delete();
        return back()->with('success', 'Voucher dihapus.');
    }
}
