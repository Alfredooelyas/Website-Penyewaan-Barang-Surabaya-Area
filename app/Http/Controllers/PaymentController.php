<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Upload bukti pembayaran
    public function store(Request $request, Rental $rental)
    {
        abort_unless(
            $rental->renter_id === $request->user()->id,
            403
        );

        abort_unless($rental->status === 'approved', 409);

        $request->validate([
            'proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        // Hapus bukti lama jika penyewa mengunggah ulang
        if ($rental->payment) {
            Storage::disk('local')->delete(
                $rental->payment->proof_file
            );
        }

        // Simpan bukti pembayaran
        $rental->payment()->updateOrCreate([], [
            'amount' => $rental->total_price,
            'proof_file' => $request->file('proof')
                ->store('proofs', 'local'),
            'status' => 'pending',
            'verified_at' => null,
        ]);

        return back()->with(
            'success',
            'Bukti bayar terkirim'
        );
    }

    // Download bukti pembayaran
    public function download(Request $request, Rental $rental)
    {
        $user = $request->user();

        abort_unless(
            $user->isAdmin()
            || $rental->renter_id === $user->id
            || $rental->item->user_id === $user->id,
            403
        );

        abort_unless($rental->payment, 404);

        return Storage::disk('local')->download(
            $rental->payment->proof_file
        );
    }

    // Verifikasi pembayaran
    public function verify(
        Request $request,
        Rental $rental,
        string $decision
    ) {
        abort_unless(
            $rental->item->user_id === $request->user()->id,
            403
        );

        abort_unless(
            in_array($decision, ['verified', 'rejected']),
            422
        );

        abort_unless(
            $rental->status === 'approved'
            && $rental->payment?->status === 'pending',
            409
        );

        $rental->payment->update([
            'status' => $decision,
            'verified_at' => $decision === 'verified'
                ? now()
                : null,
        ]);

        if ($decision === 'verified') {
            $rental->update([
                'status' => 'paid'
            ]);
        }

        return back()->with(
            'success',
            'Pembayaran diperiksa'
        );
    }
}
