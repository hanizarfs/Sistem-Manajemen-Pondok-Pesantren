<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="#" target="_blank">SAMI TIRAKAT</a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Data Master</li>
            <li class="{{ (request()->routeIs('home*')) ? 'active' : '' }}">
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="fas fa-home"></i><span>Home</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('profil*')) ? 'active' : '' }}">
                <a href="{{ route('profil.index') }}" class="nav-link">
                    <i class="fas fa-user"></i><span>Profil</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('pengasuh*')) ? 'active' : '' }}">
                <a href="{{ route('pengasuh.index') }}" class="nav-link">
                     <i class="fas fa-user-tie"></i><span>Data Pengasuh</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('pengajar*')) ? 'active' : '' }}">
                <a href="{{ route('pengajar.index') }}" class="nav-link">
                     <i class="fas fa-chalkboard-teacher"></i><span>Data Pengajar</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('santri*')) ? 'active' : '' }}">
                <a href="{{ route('santri.index') }}" class="nav-link">
                    <i class="fas fa-users"></i><span>Data Santri</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('alumni*')) ? 'active' : '' }}">
                <a href="{{ route('alumni.index') }}" class="nav-link">
                      <i class="fas fa-user-graduate"></i><span>Data Alumni</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('kamar*')) ? 'active' : '' }}">
                <a href="{{ route('kamar.index') }}" class="nav-link">
                    <i class="fas fa-bed"></i><span>Master Kamar</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('program*')) ? 'active' : '' }}">
                <a href="{{ route('program.index') }}" class="nav-link">
                     <i class="fas fa-book"></i><span>Program</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('mastercapaian*')) ? 'active' : '' }}">
                <a href="{{ route('mastercapaian.index') }}" class="nav-link">
                      <i class="fas fa-chart-bar"></i><span>Master Capaian</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('tahun_pelajarans*')) ? 'active' : '' }}">
                <a href="{{ route('tahun_pelajarans.index') }}" class="nav-link">
                     <i class="fas fa-calendar-alt"></i><span>Tahun Pelajaran</span>
                </a>
            </li>
            <li class="menu-header">User</li>
            <li class="{{ (request()->routeIs('pengguna*')) ? 'active' : '' }}">
                <a href="{{ route('pengguna.index') }}" class="nav-link">
                     <i class="fas fa-user-cog"></i><span>Data Pengguna</span>
                </a>
            </li>
            <li class="menu-header">Pengasuhan</li>

            <li class="{{ (request()->routeIs('rooms*')) ? 'active' : '' }}">
                <a href="{{ route('rooms.index') }}" class="nav-link">
                     <i class="fas fa-door-open"></i><span>Kamar Santri</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('perizinansantri*')) ? 'active' : '' }}">
                <a href="{{ route('perizinansantri.index') }}" class="nav-link">
                     <i class="fas fa-id-card-alt"></i><span>Data Perizinan Santri</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('pelanggaransantri*')) ? 'active' : '' }}">
                <a href="{{ route('pelanggaransantri.index') }}" class="nav-link">
                    <i class="fas fa-exclamation-triangle"></i><span>Data Pelanggaran Santri</span>
                </a>
            </li>
            <li class="menu-header">Pengajaran</li>
            <li class="{{ (request()->routeIs('matapelajaran*')) ? 'active' : '' }}">
                <a href="{{ route('matapelajaran.index') }}" class="nav-link">
                      <i class="fas fa-book-reader"></i><span>Mata Pelajaran</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('kelas*')) ? 'active' : '' }}">
                <a href="{{ route('kelas.index') }}" class="nav-link">
                      <i class="fas fa-chalkboard"></i><span>Data Kelas</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('jadwal_pelajarans*')) ? 'active' : '' }}">
                <a href="{{ route('jadwal_pelajarans.index') }}" class="nav-link">
                     <i class="fas fa-calendar"></i><span>Jadwal Pelajaran</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('kehadirans*')) ? 'active' : '' }}">
                <a href="{{ route('kehadirans.index') }}" class="nav-link">
                      <i class="fas fa-user-check"></i><span>Data Kehadiran</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('capaian_santris*')) ? 'active' : '' }}">
                <a href="{{ route('capaian_santris.index') }}" class="nav-link">
                      <i class="fas fa-chart-line"></i><span>Capaian Santri</span>
                </a>
            </li>
            <li class="menu-header">Laporan Penilaian</li>
            <li class="{{ (request()->routeIs('nilai_mata_pelajarans.index')) ? 'active' : '' }}">
                <a href="{{ route('nilai_mata_pelajarans.index') }}" class="nav-link">
                      <i class="fas fa-star"></i><span>Nilai Mata Pelajaran</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('nilai_tahsin.index')) ? 'active' : '' }}">
                <a href="{{ route('nilai_tahsin.index') }}" class="nav-link">
                       <i class="fas fa-award"></i><span>Nilai Tahfidz / Tahsin</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('suratmasuk.index')) ? 'active' : '' }}">
                <a href="{{ route('suratmasuk.index') }}" class="nav-link">
                   <i class="fas fa-smile"></i><span>Nilai Sikap</span>
                </a>
            </li>
            <li class="menu-header">Surat Menyurat</li>
            <li class="{{ (request()->routeIs('suratmasuk.index')) ? 'active' : '' }}">
                <a href="{{ route('suratmasuk.index') }}" class="nav-link">
                  <i class="fas fa-envelope"></i><span>Surat Masuk</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('suratkeluar.index')) ? 'active' : '' }}">
                <a href="{{ route('suratkeluar.index') }}" class="nav-link">
                      <i class="fas fa-paper-plane"></i><span>Surat Keluar</span>
                </a>
            </li>
            <li class="{{ (request()->routeIs('rapot.index')) ? 'active' : '' }}">
                <a href="{{ route('rapot.index') }}" class="nav-link">
                   <i class="fas fa-file-alt"></i><span>Rapot Santri</span>

                </a>
            </li>
        </ul>
    </aside>
</div>
