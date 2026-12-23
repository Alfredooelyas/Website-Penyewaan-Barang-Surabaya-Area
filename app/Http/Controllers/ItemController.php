<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    // Menampilkan semua barang dan fitur pencarian
    public function index(Request $request)
    {
        $items = Item::with(['category', 'owner'])
            ->where('status', 'available')
            ->when($request->q, function ($query, $q) {
                $query->where('name', 'like', "%{$q}%");
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'categories'));
    }

    // Menampilkan detail barang
    public function show(Item $item)
    {
        abort_if(
            $item->status !== 'available' &&
            $item->user_id !== auth()->id(),
            404
        );

        $booked = $item->rentals()
            ->whereIn('status', ['pending', 'approved', 'paid', 'ongoing'])
            ->whereDate('end_date', '>=', today())
            ->orderBy('start_date')
            ->get();

        return view('items.show', compact('item', 'booked'));
    }

    // Menampilkan barang milik pengguna
    public function mine()
    {
        $items = auth()->user()
            ->items()
            ->with('category')
            ->latest()
            ->get();

        return view('items.mine', compact('items'));
    }

    // Form tambah barang
    public function create()
    {
        $item = new Item();

        $categories = Category::orderBy('name')->get();

        return view('items.form', compact('item', 'categories'));
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $data = $this->validateItem($request);

        $data['user_id'] = auth()->id();

        auth()->user()->items()->create($data);

        return redirect()
            ->route('items.mine')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // Form edit barang
    public function edit(Item $item)
    {
        $this->ownerOnly($item);

        $categories = Category::orderBy('name')->get();

        return view('items.form', compact('item', 'categories'));
    }

    // Memperbarui barang
    public function update(Request $request, Item $item)
    {
        $this->ownerOnly($item);

        $data = $this->validateItem($request);

        if (isset($data['photo']) && $item->photo) {
            Storage::disk('public')->delete($item->photo);
        }

        $item->update($data);

        return redirect()
            ->route('items.mine')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    // Menghapus barang
    public function destroy(Item $item)
    {
        $this->ownerOnly($item);

        $active = $item->rentals()
            ->whereIn('status', ['pending', 'approved', 'paid', 'ongoing'])
            ->exists();

        if ($active) {
            return back()->with(
                'error',
                'Barang masih memiliki penyewaan aktif.'
            );
        }

        $item->delete();

        return back()->with('success', 'Barang berhasil dihapus.');
    }

    // Memastikan barang milik pengguna yang sedang login
    private function ownerOnly(Item $item): void
    {
        abort_unless($item->user_id === auth()->id(), 403);
    }

    // Validasi data barang
    private function validateItem(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price_per_day' => 'required|integer|min:1000|max:10000000',
            'status' => 'required|in:available,inactive',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('items', 'public');
        }

        return $data;
    }
}
