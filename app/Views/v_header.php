<!DOCTYPE html>
<html class="no-js" lang="en">
<head>

    <meta charset="utf-8">
    <title>CV - <?= $profil['nama_lengkap'] ?></title> 
    <meta name="description" content="">
    <meta name="author" content="">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/vendor.css') ?>">

    <script defer src="<?= base_url('js/vendor/fontawesome/all.min.js') ?>"></script>

    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('apple-touch-icon.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('favicon-16x16.png') ?>">
    <link rel="manifest" href="<?= base_url('site.webmanifest') ?>">

    
    <style>
        /* Ini adalah warna 'persentase' pada bar.
           Kita ubah menjadi PUTIH.
        */
        .skill-bars-fat li .progress::before {
            background-color: var(--color-white); 
        }

        /* Ini adalah warna 'kosong' pada bar.
           Kita ubah menjadi HITAM (abu-abu tergelap dari tema).
        */
        .skill-bars-fat li .progress {
            background-color: var(--color-gray-18); 
        }
    </style>
    </head>

<body id="top" class="ss-preload">

    <div id="preloader">
        <div id="loader"></div>
    </div>

    <header class="s-header">
        <div class="row s-header__nav-wrap">
            <nav class="s-header__nav">
                <ul>
                    <li class="<?= ($activePage == 'home') ? 'current' : '' ?>">
                        <a class="smoothscroll" href="<?= base_url('/') ?>">Home</a>
                    </li>
                    <li class="<?= ($activePage == 'about') ? 'current' : '' ?>">
                        <a class="smoothscroll" href="<?= base_url('about') ?>">About</a>
                    </li>
                    <li class="<?= ($activePage == 'resume') ? 'current' : '' ?>">
                        <a class="smoothscroll" href="<?= base_url('resume') ?>">Resume</a>
                    </li>
                    <li class="<?= ($activePage == 'contact') ? 'current' : '' ?>">
                        <a class="smoothscroll" href="<?= base_url('contact') ?>">Contact</a>
                    </li>
                </ul>
            </nav>
        </div>
        <a class="s-header__menu-toggle" href="#0" title="Menu">
            <span class="s-header__menu-icon"></span>
        </a>
    </header>