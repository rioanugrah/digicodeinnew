<?php

namespace App\Http\Controllers\Mikrotik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Controllers\Payment\TripayController;

use App\Models\Mikrotik\Voucher;
use App\Models\Mikrotik\VoucherProfile;
use App\Models\Mikrotik\PaymentMikrotik;

class DashboardController extends Controller
{
    function __construct(
        TripayController $tripayPayment,
    ){
        $this->tripay_payment = $tripayPayment;
    }

    public function userIndex()
    {
        $stats = [
            'listVouchers' => VoucherProfile::select(
                                                'id','name','type','router_profile',
                                                'price','duration_minutes','speed_label','is_active'
                                            )
                                            ->where('is_active', true)
                                            ->get(),
            'listPayments' => json_decode($this->tripay_payment->getPayment())->data,
        ];

        // dd($stats);

        $recentVouchers = Voucher::with('profile:id,name')->latest()->take(8)->get();

        return view('mikrotik.users.dashboard',compact('stats', 'recentVouchers'));
    }

    public function userPaymentStatus()
    {
        $payment = PaymentMikrotik::query()
                                    ->with(['voucher' => function($query){
                                        $query->select([
                                            'id',
                                            'mikrotik_voucher_profile_id'
                                        ]);
                                    }])
                                    ->select([
                                        'mikrotik_voucher_id',
                                        'invoice_number as voucher_invoice_number',
                                        'payment_method as voucher_payment_method',
                                        'total_amount as voucher_total_amount',
                                        'created_at as voucher_created_at',
                                        'notes as voucher_code',
                                    ])
                                    ->where('payment_reference',request()->get('tripay_reference'))
                                    ->first();
        // dd($payment);
        return view('mikrotik.users.statusPayment',compact('payment'));
    }
    
}
