<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

use App\Models\Payments;
use App\Models\Orders;

use \Carbon\Carbon;

use DataTables;
use Validator;

class TransactionsController extends Controller
{
    function __construct(
        Payments $payment,
        Orders $order
    ){
        $this->payment = $payment;
        $this->order = $order;
    }

    public function payment_index(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            $payments = Cache::remember('payments_index', 60, function () {
                return $this->payment->get();
            });

            $search = mb_strtolower(trim((string) data_get($request->all(), 'search.value', $request->input('search', ''))));
            $start = max(0, (int) $request->input('start', 0));
            $length = max(1, min(100, (int) $request->input('length', 10)));

            $mapped = collect($payments)->map(function ($row) {
                $billing = is_array($row->payment_billing)
                    ? $row->payment_billing
                    : (json_decode((string) $row->payment_billing, true) ?? []);

                $firstName = trim((string) data_get($billing, 'first_name', ''));
                $lastName = trim((string) data_get($billing, 'last_name', ''));
                $fullName = trim($firstName . ' ' . $lastName) ?: '-';

                $tanggalPembayaran = empty($row->payment_date)
                    ? '-'
                    : Carbon::parse($row->payment_date)->format('d-m-Y H:i:s');

                $status = (string) ($row->payment_status ?? 'Unknown');

                return [
                    'id' => $row->id,
                    'tanggal_pembayaran' => $tanggalPembayaran,
                    'references' => (string) ($row->payment_references ?? '-'),
                    'billings' => $fullName,
                    'fee_admin' => 'Rp. ' . number_format((float) ($row->fee_admin ?? 0), 0, ',', '.'),
                    'total' => 'Rp. ' . number_format((float) ($row->amount ?? 0), 0, ',', '.'),
                    'status' => $status,
                ];
            });

            $recordsTotal = $mapped->count();

            if ($search !== '') {
                $mapped = $mapped->filter(function ($item) use ($search) {
                    return str_contains(mb_strtolower($item['references']), $search)
                        || str_contains(mb_strtolower($item['billings']), $search)
                        || str_contains(mb_strtolower($item['status']), $search)
                        || str_contains(mb_strtolower($item['tanggal_pembayaran']), $search);
                })->values();
            }

            $recordsFiltered = $mapped->count();
            $data = $mapped->slice($start, $length)->values();

            return response()->json([
                'data' => $data,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
            ]);
        }

        return view('admin.payments.index');
    }

    public function payment_detail($id)
    {
        $data = $this->payment->find($id);

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message_title' => 'Gagal',
                'message_content' => 'Transaksi Tidak Ditemukan'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $data->id,
                'fee_admin' => 'Rp. '.number_format($data->fee_admin,0,',','.'),
                'payment_method' => $data->payment_method,
                'payment_references' => $data->payment_references,
                'payment_billing' => [
                    'name' => json_decode($data->payment_billing)->first_name.' '.json_decode($data->payment_billing)->last_name
                ],
                'payment_order' => $data->payment_order,
                'payment_status' => $data->payment_status,
                'payment_date' => $data->payment_date,
                'total' => 'Rp. '.number_format($data->amount+$data->fee_admin,0,',','.'),
            ]
        ]);
    }
}
