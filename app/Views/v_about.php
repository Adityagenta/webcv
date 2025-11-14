<?php echo view('v_header'); ?>

<section id="about" class="s-about target-section" style="padding-top: 19.2rem; position: relative; overflow: hidden; color: rgba(255, 255, 255, 0.75);">

    <div class="s-hero__bg rellax" data-rellax-speed="-7" style="opacity: 0.1;"></div>

    <div style="position: relative; z-index: 2;">

        <div class="row">
            <div class="column large-3 tab-12">
                <img class="s-about__pic" src="<?= base_url('images/' . $profil['foto_profil']) ?>" alt="Foto Profil">
            </div>
            <div class="column large-9 tab-12 s-about__content">
                <h3 style="color: white;">About Me</h3>
                
                <p>
                    <?= nl2br($profil['tentang_saya']) ?>
                </p>

                <h4 style="margin-top: 4rem; margin-bottom: 1rem; color: white;">Area Fokus Saya</h4>
                
                <ul style="list-style-type: none; margin-left: 0; font-family: var(--font-2); font-size: 1.8rem; line-height: 2;">
                    <li><i class="fas fa-check-circle" style="color: var(--color-1); margin-right: 12px; font-size: 1.6rem;"></i>Full-Stack Development</li>
                    <li><i class="fas fa-check-circle" style="color: var(--color-1); margin-right: 12px; font-size: 1.6rem;"></i>PHP (CodeIgniter 4)</li>
                    <li><i class="fas fa-check-circle" style="color: var(--color-1); margin-right: 12px; font-size: 1.6rem;"></i>JavaScript (React & React Native)</li>
                    <li><i class="fas fa-check-circle" style="color: var(--color-1); margin-right: 12px; font-size: 1.6rem;"></i>UI/UX Design Principles</li>
                </ul>


                <hr style="margin-top: 3.2rem;">

                <div class="row s-about__content-bottom">
                    
                    <div class="column w-1000-stack">
                        <h3 style="color: white;">Contact Details</h3>
                        <p>
                            <?= $profil['nama_lengkap'] ?> <br>
                            <?= $profil['alamat'] ?> <br>
                            <a href="tel:<?= $profil['telepon'] ?>"><?= $profil['telepon'] ?></a> <br>
                            <a href="mailto:<?= $profil['email'] ?>" style="white-space: nowrap;"><?= $profil['email'] ?></a>
                        </p>

                        </div>
                    
                    <div class="column w-1000-stack">
                        <a href="<?= base_url('files/cv_adit.pdf') ?>" class="btn btn--download" download="cv_adit.pdf">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" style="fill:rgba(0, 0, 0, 1);transform:;-ms-filter:">
                                <path d="M12 16L16 11 13 11 13 4 11 4 11 11 8 11z"></path>
                                <path d="M20,18H4v-7H2v7c0,1.103,0.897,2,2,2h16c1.103,0,2-0.897,2-2v-7h-2V18z"></path>
                            </svg>
                            Download CV
                        </a>
                    </div>
                </div> <?php if (!empty($profil['minat_pribadi'])): ?>
                    <hr style="margin-top: 3.2rem;"> <h3 style="margin-top: 3.2rem; color: white;">Minat Pribadi</h3>
                    <p>
                        <?= nl2br($profil['minat_pribadi']) ?>
                    </p>
                <?php endif; ?>
                </div>
        </div>

    </div> 

</section>
<?php echo view('v_footer'); ?>