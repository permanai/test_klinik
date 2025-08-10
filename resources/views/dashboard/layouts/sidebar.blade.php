<div class="sidebar">
    <!-- Sidebar Menu -->
    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
            data-accordion="false">

            <li class="nav-item">
                <a href="{{ route('dashboard') }}" 
                   class="nav-link">
                    <i class="nav-icon fas fa-th"></i>
                    <p>Dashboard</p>
                </a>
            </li>

            @if(Auth::user()->hasRole('petugas'))
            <li class="nav-item">
                <a class="nav-link" 
                   href="{{ route('kunjungan.index') }}">
                    <i class="nav-icon fas fa-calendar icon"></i>
                    Pendaftaran Pasien
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" 
                   href="{{ route('kunjungan.riwayat') }}"
                    <i class="nav-icon fas fa-calendar icon"></i>
                    Riwayat Kunjungan
                </a>
            </li>
            @endif

            @if(Auth::user()->hasRole('dokter'))
            <li class="nav-item">
                <a class="nav-link" 
                   href="{{ route('antrian.index') }}">
                    <i class="nav-icon fas fa-stethoscope icon"></i>
                    Pemeriksaan
                </a>
            </li>
            @endif

            @if(Auth::user()->hasRole('kasir'))
            <li class="nav-item">
                <a class="nav-link" 
                   href="{{ route('dashboard.kasir.index') }}">
                    <i class="nav-icon fas fa-clipboard icon"></i>
                    Tagihan
                </a>
            </li>
            @endif

            @if(Auth::user()->hasRole('admin'))
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard.admin.data_user.index') }}">
                    <i class="nav-icon fas fa-clipboard icon"></i>
                    Kelola Data Pengguna
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard.admin.data_layanan.index') }}">
                    <i class="nav-icon fas fa-clipboard icon"></i>
                    Kelola Data Poli
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard.admin.data_obat.index') }}">
                    <i class="nav-icon fas fa-clipboard icon"></i>
                    Kelola Data Obat
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard.admin.data_tindakan.index') }}">
                    <i class="nav-icon fas fa-clipboard icon"></i>
                    Kelola Data Tindakan
                </a>
            </li>
            @endif

        </ul>
    </nav>
    <!-- /.sidebar-menu -->
</div>
