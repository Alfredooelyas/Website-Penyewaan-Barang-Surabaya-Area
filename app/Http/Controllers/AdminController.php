<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Item;
use App\Models\User;
use App\Exports\RentalsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalRentals = Rental::count();
        $totalItems = Item::count();
        $totalUsers = User::count();

        $pendingRentals = Rental::where('status', 'pending')->count();

        $rentals = Rental::with(['item', 'renter'])
            ->latest()
            ->take(10)
            ->get();

        $monthlyRentals = Rental::selectRaw(
            'MONTH(created_at) as month, COUNT(*) as total'
        )
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('total', 'month');

        $chart = [
            'labels' => [
                'Jan', 'Feb', 'Mar', 'Apr',
                'Mei', 'Jun', 'Jul', 'Agu',
                'Sep', 'Okt', 'Nov', 'Des'
            ],
            'data' => []
        ];

        for ($i = 1; $i <= 12; $i++) {
            $chart['data'][] = $monthlyRentals[$i] ?? 0;
        }

        return view('admin.dashboard', compact(
            'totalRentals',
            'totalItems',
            'totalUsers',
            'pendingRentals',
            'rentals',
            'chart'
        ));
    }
    public function users()
{
    $users = User::latest()->paginate(10);

    return view('admin.users', compact('users'));
}
public function items()
{
    $items = Item::with(['owner', 'category'])
        ->latest()
        ->paginate(10);

    return view('admin.items', compact('items'));
}
// Melihat detail barang
public function showItem(Item $item)
{
    $item->load(['owner', 'category']);

    return view('admin.item-detail', compact('item'));
}

// Menghapus barang
public function destroyItem(Item $item)
{
    $item->delete();

    return redirect()
        ->route('admin.items')
        ->with('success', 'Barang berhasil dihapus.');
}

    public function export()
    {
        return Excel::download(
            new RentalsExport,
            'data-penyewaan.xlsx'
        );
    }
// Mengubah status barang
public function updateItemStatus(Request $request, Item $item)
{
    $request->validate([
        'status' => 'required|in:available,inactive',
    ]);

    $item->update([
        'status' => $request->status,
    ]);

    return redirect()
        ->route('admin.items')
        ->with('success', 'Status barang berhasil diperbarui.');
}
}
