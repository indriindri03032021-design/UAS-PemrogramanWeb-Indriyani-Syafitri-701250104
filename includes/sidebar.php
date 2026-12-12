<?php $currentPage = $_GET['page'] ?? 'dashboard'; ?>
<aside class="sidebar">
    <div class="brand"><span class="brand-icon">G</span><span>Grade<span class="brand-light">Sys</span></span></div>
    <div class="nav-caption">MENU UTAMA</div>
    <a class="side-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">▦ <span>Dashboard</span></a>
    <a class="side-link <?= $currentPage === 'mahasiswa' ? 'active' : '' ?>" href="index.php?page=mahasiswa">♙ <span>Data Mahasiswa</span></a>
    <a class="side-link <?= $currentPage === 'matakuliah' ? 'active' : '' ?>" href="index.php?page=matakuliah">▤ <span>Mata Kuliah</span></a>
    <a class="side-link <?= $currentPage === 'nilai' ? 'active' : '' ?>" href="index.php?page=nilai">▣ <span>Data Nilai</span></a>
    <div class="sidebar-note">
        <div class="small text-white-50">SISTEM AKADEMIK</div>
        <strong>UAS Pemrograman Web 2</strong>
        <div class="small text-white-50 mt-1">NIM: 701250104</div>
    </div>
</aside>
