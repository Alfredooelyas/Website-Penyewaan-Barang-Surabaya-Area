<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Item;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalController extends Controller
{
    // 1. Menampilkan daftar sewa milik penyewa
    public function index(Request $request)
    {
        $rentals = $request->user()
            ->rentals()
            ->with('item', 'renter')
            ->latest()
            ->get();

        return view('rentals.index', [
            'rentals' => $rentals,
            'title' => 'Sewa Saya'
        ]);
    }

    // 2. Menampilkan permintaan sewa yang masuk ke pemilik
    public function incoming(Request $request)
    {
        $rentals = Rental::with('item', 'renter')
            ->whereHas('item', function ($query) use ($request) {
                $query->withTrashed()
                    ->where('user_id', $request->user()->id);
            })
            ->latest()
            ->get();

        return view('rentals.index', [
            'rentals' => $rentals,
            'title' => 'Permintaan Masuk'
        ]);
    }

    // 3. Pengajuan penyewaan barang
    public function store(Request $request, Item $item)
    {
        // Pemilik tidak boleh menyewa barang sendiri
        abort_if(
            $item->user_id === $request->user()->id,
            403
        );

        // Barang harus tersedia
        abort_if($item->status !== 'available', 404);

        // Validasi tanggal
        $data = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        // Cek bentrok jadwal
        if (Rental::isBooked(
            $item->id,
            $data['start_date'],
            $data['end_date']
        )) {
            throw ValidationException::withMessages([
                'start_date' => 'Tanggal tersebut sudah terisi.'
            ]);
        }

        // Hitung jumlah hari
        // Tanggal mulai dan selesai sama-sama dihitung
        $days = (int) Carbon::parse($data['start_date'])
            ->diffInDays(Carbon::parse($data['end_date'])) + 1;

        // Hitung harga otomatis
        $totalPrice = $days * $item->price_per_day;

        // Simpan pengajuan
        $rental = Rental::create([
            'item_id' => $item->id,
            'renter_id' => $request->user()->id,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]);

        return redirect()
            ->route('rentals.show', $rental)
            ->with('success', 'Pengajuan sewa berhasil dikirim.');
    }

    // 4. Melihat detail penyewaan
    public function show(Rental $rental)
    {
        $this->participantOnly($rental);

        return view('rentals.show', compact('rental'));
    }

    // 5. Mengubah status penyewaan
    public function transition(
        Request $request,
        Rental $rental,
        string $action
    ) {
        $userId = $request->user()->id;

        $isOwner = $rental->item->user_id === $userId;
        $isRenter = $rental->renter_id === $userId;

        // Aturan perubahan status
        $transitions = [
            'approve' => [$isOwner, ['pending'], 'approved'],
            'reject' => [$isOwner, ['pending'], 'rejected'],
            'cancel' => [$isRenter, ['pending', 'approved'], 'cancelled'],
            'handover' => [$isOwner, ['paid'], 'ongoing'],
            'return' => [$isOwner, ['ongoing'], 'returned'],
        ];

        abort_unless(
            isset($transitions[$action]),
            404
        );

        [$allowed, $from, $to] = $transitions[$action];

        abort_unless($allowed, 403);

        // Transaksi database agar perubahan status aman
        DB::transaction(function () use (
            $rental,
            $action,
            $from,
            $to
        ) {
            Item::withTrashed()
                ->lockForUpdate()
                ->findOrFail($rental->item_id);

            $rental->refresh();

            abort_unless(
                in_array($rental->status, $from),
                409,
                'Status penyewaan sudah berubah.'
            );

            // Cek ulang jadwal saat pemilik menyetujui
            if ($action === 'approve' &&
                Rental::isBooked(
                    $rental->item_id,
                    $rental->start_date,
                    $rental->end_date
                )
            ) {
                abort(
                    409,
                    'Tanggal sudah terisi penyewaan lain.'
                );
            }

            $rental->update([
                'status' => $to
            ]);
        });

        return back()->with(
            'success',
            'Status penyewaan berhasil diperbarui.'
        );
    }

    // 6. Memeriksa hak akses pengguna
    private function participantOnly(Rental $rental): void
    {
        $user = auth()->user();

        abort_unless(
            $user->isAdmin() ||
            $rental->renter_id === $user->id ||
            $rental->item->user_id === $user->id,
            403
        );
    }

public function invoice(Rental $rental)
{
    $this->participantOnly($rental);

    abort_unless(
        in_array($rental->status, [
            'paid',
            'ongoing',
            'returned'
        ]),
        403
    );

    return Pdf::loadView(
        'pdf.invoice',
        compact('rental')
    )->download("invoice-{$rental->id}.pdf");
}

}

