<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Item;
use App\Models\User;
use App\Exports\RentalsExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Menghitung jumlah data
        $totalRentals = Rental::count();    
        $totalItems = Item::count();
        $totalUsers = User::count();

        // Mengambil 10 transaksi terbaru
        $rentals = Rental::with(['item', 'renter'])
            ->latest()
            ->take(10)
            ->get();

        // Mengambil data jumlah penyewaan per bulan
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
            'rentals',
            'chart'
        ));
    }
        public function export()
    {
        return Excel::download(
            new RentalsExport,
        '   data-penyewaan.xlsx'
        );
    }
}
