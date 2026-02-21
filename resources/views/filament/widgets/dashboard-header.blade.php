<x-filament-widgets::widget>
    @php
        $data = $this->getData();
    @endphp

    <div style="
        background: linear-gradient(135deg, #1a1a1a 0%, #2d1200 60%, #1a0a00 100%);
        border: 1px solid rgba(249,115,22,0.2);
        border-radius: 16px;
        padding: 2rem 2.5rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 0.5rem;
    ">
        {{-- Decorative glow --}}
        <div style="
            position: absolute; top: -60px; right: -60px;
            width: 250px; height: 250px;
            background: radial-gradient(circle, rgba(249,115,22,0.18) 0%, transparent 70%);
            border-radius: 50%; pointer-events: none;
        "></div>
        <div style="
            position: absolute; bottom: -40px; left: 20%;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(249,115,22,0.08) 0%, transparent 70%);
            border-radius: 50%; pointer-events: none;
        "></div>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.5rem; position:relative; z-index:2;">
            {{-- Left: Greeting --}}
            <div>
                <div style="font-size:0.78rem; font-weight:700; color:rgb(249,115,22); text-transform:uppercase; letter-spacing:2px; margin-bottom:6px;">
                    ⬡ Panel Admin
                </div>
                <h1 style="font-size:1.75rem; font-weight:800; color:white; margin:0 0 6px; line-height:1.2;">
                    Halo, {{ $data['userName'] }} 👋
                </h1>
                <p style="color:rgba(255,255,255,0.5); margin:0; font-size:0.9rem;">
                    Selamat datang di dashboard MotoParts. Pantau toko sparepart motor Anda.
                </p>
            </div>

            {{-- Right: Quick stats --}}
            <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                <div style="
                    background: rgba(255,255,255,0.05);
                    border: 1px solid rgba(255,255,255,0.08);
                    border-radius: 12px;
                    padding: 1rem 1.5rem;
                    text-align: center; min-width: 110px;
                ">
                    <div style="font-size:1.8rem; font-weight:900; color:rgb(249,115,22); line-height:1;">
                        {{ $data['totalProduk'] }}
                    </div>
                    <div style="font-size:0.75rem; color:rgba(255,255,255,0.45); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">
                        Produk
                    </div>
                </div>

                <div style="
                    background: rgba(255,255,255,0.05);
                    border: 1px solid rgba(255,255,255,0.08);
                    border-radius: 12px;
                    padding: 1rem 1.5rem;
                    text-align: center; min-width: 110px;
                ">
                    <div style="font-size:1.8rem; font-weight:900; color:rgb(34,197,94); line-height:1;">
                        {{ $data['pendingOrders'] }}
                    </div>
                    <div style="font-size:0.75rem; color:rgba(255,255,255,0.45); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">
                        Transaksi
                    </div>
                </div>

                @if($data['lowStock'] > 0)
                <div style="
                    background: rgba(239,68,68,0.1);
                    border: 1px solid rgba(239,68,68,0.3);
                    border-radius: 12px;
                    padding: 1rem 1.5rem;
                    text-align: center; min-width: 110px;
                ">
                    <div style="font-size:1.8rem; font-weight:900; color:rgb(239,68,68); line-height:1;">
                        {{ $data['lowStock'] }}
                    </div>
                    <div style="font-size:0.75rem; color:rgba(239,68,68,0.7); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">
                        Stok Kritis
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Decorative stripe --}}
        <div style="
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, rgb(249,115,22) 0%, #ff3d00 50%, rgb(249,115,22) 100%);
        "></div>
    </div>
</x-filament-widgets::widget>
