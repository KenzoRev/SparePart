<?php

namespace App\Filament\Widgets;

use App\Models\Pembelian;
use App\Models\Produk;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalProduk    = Produk::count();
        $totalTransaksi = Pembelian::count();
        $totalRevenue   = Pembelian::sum('bayar');
        $totalPelanggan = User::where('role', 'Guest')->count();

        return [
            Stat::make('Total Produk', $totalProduk)
                ->description('Jenis sparepart tersedia')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning')
                ->icon('heroicon-o-rectangle-stack')
                ->chart([5, 8, 12, 10, $totalProduk]),

            Stat::make('Total Transaksi', $totalTransaksi)
                ->description('Pesanan masuk')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('success')
                ->icon('heroicon-o-shopping-cart')
                ->chart([2, 5, 7, 9, $totalTransaksi]),

            Stat::make('Total Revenue', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Total pendapatan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary')
                ->icon('heroicon-o-banknotes')
                ->chart([10, 20, 15, 30, $totalRevenue / 10000]),

            Stat::make('Total Pelanggan', $totalPelanggan)
                ->description('Pengguna terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info')
                ->icon('heroicon-o-users')
                ->chart([1, 3, 5, 4, $totalPelanggan]),
        ];
    }
}
