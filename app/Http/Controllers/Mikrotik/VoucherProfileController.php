<?php

namespace App\Http\Controllers\Mikrotik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use App\Models\Mikrotik\VoucherProfile;

class VoucherProfileController extends Controller
{
    public function index()
    {
        $profiles = VoucherProfile::withCount('vouchers')->latest()->get();
        return view('mikrotik.admin.profiles.index', compact('profiles'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'type' => ['required', Rule::in(['hotspot','pppoe'])],
            'router_profile' => ['required','string','max:100'],
            'price' => ['required','integer','min:0'],
            'duration_minutes' => ['nullable','integer','min:1'],
            'speed_label' => ['nullable','string','max:50'],
        ]);
        VoucherProfile::create($data);
        return back()->with('success','Profil berhasil ditambahkan.');
    }
    public function destroy(VoucherProfile $profile)
    {
        if ($profile->vouchers()->exists()) return back()->withErrors(['profile'=>'Profil masih digunakan voucher.']);
        $profile->delete();
        return back()->with('success','Profil dihapus.');
    }
}
