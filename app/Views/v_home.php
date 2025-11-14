<?php echo view('v_header'); ?>

<section id="hero" class="s-hero target-section">

    <div class="s-hero__bg rellax" data-rellax-speed="-7"></div>

    <div class="row s-hero__content">

        <div class="column large-7 tab-12 s-hero__content-about" style="text-align: left;">

            <h1><?= $profil['nama_lengkap'] ?></h1>

            <h3>
                Saya seorang <span><?= $profil['judul_profesi'] ?></span> dengan fokus pada
                <span>Full-Stack Development</span> dan <span>React Native</span>.
            </h3>

            <div class="s-hero__content-cta" style="margin-top: 3.2rem;">
                <a href="<?= base_url('resume') ?>" class="btn btn--primary btn--large">
                    Lihat Resume
                </a>
                <a href="<?= base_url('about') ?>" class="btn btn--large" style="background-color: transparent; border: 2px solid var(--color-gray-5); color: var(--color-white);">
                    Tentang Saya
                </a>
            </div>

            <div class="s-hero__content-social" style="margin-top: 4rem;">
                <?php if (!empty($profil['link_github'])) : ?>
                    <a href="<?= $profil['link_github'] ?>" target="_blank"><i class="fab fa-github" aria-hidden="true"></i></a>
                <?php endif; ?>
                <?php if (!empty($profil['link_linkedin'])) : ?>
                    <a href="<?= $profil['link_linkedin'] ?>" target="_blank"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
                <?php endif; ?>
            </div>

        </div> <div class="column large-5 tab-12 s-hero__pic-wrap" style="display: flex; align-items: center; justify-content: center;">
            <img class="s-hero__pic" 
                 src="<?= base_url('images/' . $profil['foto_profil']) ?>" 
                 alt="Foto Profil" 
                 style="
                    width: 300px; 
                    height: 300px; 
                    border-radius: 50%; 
                    object-fit: cover; 
                    border: 5px solid rgba(255,255,255,0.1);
                    margin-top: 2rem; 
                    transform: translateY(-80px);
                 ">
        </div>

    </div> 
</section>

<section id="home-services" class="s-services" style="background-color: var(--color-gray-17); color: rgba(255, 255, 255, 0.4); padding-top: var(--vspace-4); padding-bottom: var(--vspace-4);">

    <div class="row">
        <div class="column large-12">
            <h3 class="section-header-allcaps" style="color: white; text-align: center; margin-bottom: var(--vspace-3);">Keahlian Utama</h3>
        </div>
    </div>

    <div class="row" style="max-width: 1200px;">
        
        <?php foreach ($keahlian_utama as $kea) : ?>
        <div class="column large-4 tab-12" style="text-align: center; padding: 0 2rem; margin-bottom: 2rem;">
            
            <i class="<?= $kea['ikon'] ?>" style="font-size: 4.5rem; color: var(--color-1); margin-bottom: 2rem;"></i>
            
            <h4 style="color: white; margin-bottom: 1rem;"><?= $kea['nama_keahlian'] ?></h4>
            
            <p>
                <?= $kea['deskripsi'] ?>
            </p>
        </div>
        <?php endforeach; ?>
    </div>
        
</section>

<?php echo view('v_footer'); ?>