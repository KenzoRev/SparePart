<?php

namespace App\Filament\Widgets;

use App\Models\Pembelian;
use App\Models\Produk;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class DashboardHeaderWidget extends Widget
{
    protected string $view = 'filament.widgets.dashboard-header';
    protected static ?int $sort = 0;
    protected int | string | array $columnSpan = 'full';

    public function getData(): array
    {
        return [
            'totalProduk'    => Produk::count(),
            'lowStock'       => Produk::where('stok', '<', 5)->count(),
            'pendingOrders'  => Pembelian::count(),
            'userName'       => Auth::user()?->name ?? Auth::user()?->email ?? 'Admin',
        ];
    }
}
