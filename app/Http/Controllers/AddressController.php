<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('addresses.index', compact('addresses'));
    }

    public function search(Request $request, RajaOngkirService $rajaOngkir)
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:3', 'max:100'],
        ]);

        return response()->json($rajaOngkir->searchDestinations($data['q']));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'destination_id' => ['required', 'integer'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:150'],
            'postal_code' => ['required', 'string', 'max:10'],
            'address_detail' => ['required', 'string', 'max:500'],
        ]);

        $user = $request->user();
        $isFirst = ! $user->addresses()->exists();

        $user->addresses()->create($data + ['is_default' => $isFirst]);

        return redirect()->route('addresses.index')->with('status', 'Alamat disimpan.');
    }

    public function makeDefault(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($request, $address) {
            $request->user()->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('status', 'Alamat utama diperbarui.');
    }

    public function destroy(Request $request, Address $address)
    {
        abort_unless($address->user_id === $request->user()->id, 403);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $request->user()->addresses()->latest()->first()?->update(['is_default' => true]);
        }

        return back()->with('status', 'Alamat dihapus.');
    }
}