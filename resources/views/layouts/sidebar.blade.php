<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- BRAND LOGO --}}
    <a href="{{ route('home') }}" class="brand-link">
        <img src="{{ asset('images/logo.png') }}"
             alt="Logo Madu Jaya"
             class="brand-image img-circle elevation-3"
             style="opacity: .8">

        <span class="brand-text font-weight-light">
            Madu Jaya
        </span>
    </a>

    {{-- SIDEBAR --}}
    <div class="sidebar">

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                {{-- 1. HOME --}}
                <x-nav-item
                    title="Home"
                    icon="fas fa-home"
                    :routes="['home']" />

                {{-- 2. TRANSAKSI --}}
                <x-nav-item
                    title="Transaksi"
                    icon="fas fa-cash-register"
                    :routes="['transaksi.index', 'transaksi.create', 'transaksi.show']" />

                {{-- 3. LAPORAN (TAMBAHAN DARI MODUL 11.6) --}}
                @can('admin')
                <x-nav-item
                    title="Laporan"
                    icon="fas fa-print"
                    :routes="['laporan.index']" />
                @endcan

                {{-- 4. PRODUK --}}
                <x-nav-item
                    title="Produk"
                    icon="fas fa-box-open"
                    :routes="['produk.index', 'produk.create', 'produk.edit']" />

                {{-- 5. STOK --}}
                <x-nav-item
                    title="Stok"
                    icon="fas fa-pallet"
                    :routes="['stok.index', 'stok.create']" />

                {{-- 6. KATEGORI --}}
                @can('admin')
                    <x-nav-item
                        title="Kategori"
                        icon="fas fa-list"
                        :routes="['kategori.index', 'kategori.create', 'kategori.edit']" />
                @endcan

                {{-- 7. PELANGGAN --}}
                <x-nav-item
                    title="Pelanggan"
                    icon="fas fa-users"
                    :routes="['pelanggan.index', 'pelanggan.create', 'pelanggan.edit']" />

                {{-- 8. USER (KHUSUS ADMIN) --}}
                @can('admin')
                    <x-nav-item
                        title="User"
                        icon="fas fa-user-tie"
                        :routes="['user.index','user.create','user.edit']" />
                @endcan

            </ul>
        </nav>

    </div>
</aside>
