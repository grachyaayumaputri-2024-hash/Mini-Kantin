<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\{Menu, MenuCategory, Order};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    // ─── Dashboard ─────────────────────────────────────────────────────────────

    public function index()
    {
        $vendor       = Auth::guard('vendor')->user();
        $paidOrders   = Order::with(['customer', 'items'])
            ->where('vendor_id', $vendor->id)
            ->where('payment_status', 'lunas')
            ->latest('paid_at')
            ->paginate(20);

        $totalRevenue = Order::where('vendor_id', $vendor->id)
            ->where('payment_status', 'lunas')
            ->sum('total_amount');

        $totalOrders  = Order::where('vendor_id', $vendor->id)
            ->where('payment_status', 'lunas')
            ->count();

        return view('vendor.dashboard', compact('vendor', 'paidOrders', 'totalRevenue', 'totalOrders'));
    }

    // ─── Menu Management ──────────────────────────────────────────────────────

    public function menus()
    {
        $vendor     = Auth::guard('vendor')->user();
        $categories = MenuCategory::with('menus')
            ->where('vendor_id', $vendor->id)
            ->get();
        $menus      = Menu::where('vendor_id', $vendor->id)->with('category')->get();

        return view('vendor.menus', compact('vendor', 'categories', 'menus'));
    }

    public function storeMenu(Request $request)
    {
        $vendor = Auth::guard('vendor')->user();

        $data = $request->validate([
            'name'             => 'required|string|max:100',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'menu_category_id' => 'nullable|exists:menu_categories,id',
            'image'            => 'nullable|image|max:2048',
            'is_available'     => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $data['vendor_id']    = $vendor->id;
        $data['is_available'] = $request->boolean('is_available', true);

        Menu::create($data);

        return back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $vendor = Auth::guard('vendor')->user();
        abort_unless($menu->vendor_id === $vendor->id, 403);

        $data = $request->validate([
            'name'             => 'required|string|max:100',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'menu_category_id' => 'nullable|exists:menu_categories,id',
            'image'            => 'nullable|image|max:2048',
            'is_available'     => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($menu->image) Storage::disk('public')->delete($menu->image);
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $data['is_available'] = $request->boolean('is_available');
        $menu->update($data);

        return back()->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroyMenu(Menu $menu)
    {
        $vendor = Auth::guard('vendor')->user();
        abort_unless($menu->vendor_id === $vendor->id, 403);

        if ($menu->image) Storage::disk('public')->delete($menu->image);
        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus!');
    }

    // ─── Category Management ──────────────────────────────────────────────────

    public function storeCategory(Request $request)
    {
        $vendor = Auth::guard('vendor')->user();
        $request->validate(['name' => 'required|string|max:100']);

        MenuCategory::create([
            'vendor_id' => $vendor->id,
            'name'      => $request->name,
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // ─── Orders ────────────────────────────────────────────────────────────────

    public function orders()
    {
        $vendor     = Auth::guard('vendor')->user();
        $orders     = Order::with(['customer', 'items'])
            ->where('vendor_id', $vendor->id)
            ->where('payment_status', 'lunas')
            ->latest('paid_at')
            ->paginate(20);

        return view('vendor.orders', compact('vendor', 'orders'));
    }
}