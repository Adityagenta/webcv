<?php echo view('v_header'); ?>

<section id="resume" class="s-resume target-section" style="padding-top: 19.2rem; background-color: var(--color-gray-17); color: rgba(255, 255, 255, 0.75); position: relative; overflow: hidden;">

    <div class="s-hero__bg rellax" data-rellax-speed="-7" style="opacity: 0.1;"></div>

    <div style="position: relative; z-index: 2;">

        <div class="row s-resume__section">
            <div class="column large-3 tab-12">
                <h3 class="section-header-allcaps" style="color: white;">Pengalaman</h3>
            </div>
            <div class="column large-9 tab-12">

                <?php foreach ($pengalaman as $peng) : ?>
                    <div class="resume-block">
                        <div class="resume-block__header">
                            <h4 class="h3" style="color: white;"><?= $peng['nama_perusahaan_organisasi'] ?></h4>
                            <p class="resume-block__header-meta">
                                <span><?= $peng['posisi'] ?></span>
                                <span class="resume-block__header-date">
                                    <?= date('F Y', strtotime($peng['tanggal_mulai'])) ?> -
                                    <?php if ($peng['tanggal_selesai'] == 'Sekarang') : ?>
                                        Sekarang
                                    <?php else : ?>
                                        <?= date('F Y', strtotime($peng['tanggal_selesai'])) ?>
                                    <?php endif; ?>
                                </span>
                            </p>
                        </div>
                        <p>
                            <?= nl2br($peng['deskripsi_tugas']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row s-resume__section">
            <div class="column large-3 tab-12">
                <h3 class="section-header-allcaps" style="color: white;">Pendidikan</h3>
            </div>
            <div class="column large-9 tab-12">

                <?php foreach ($pendidikan as $pen) : ?>
                    <div class="resume-block">
                        <div class="resume-block__header">
                            <h4 class="h3" style="color: white;"><?= $pen['nama_institusi'] ?></h4>
                            <p class="resume-block__header-meta">
                                <span><?= $pen['jenjang'] ?> <?= $pen['jurusan'] ? ' - ' . $pen['jurusan'] : '' ?></span>
                                <span class="resume-block__header-date">
                                    <?= $pen['tahun_mulai'] ?> - <?= $pen['tahun_selesai'] ?>
                                </span>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row s-resume__section">
            <div class="column large-3 tab-12">
                <h3 class="section-header-allcaps" style="color: white;">Prestasi</h3>
            </div>
            <div class="column large-9 tab-12">
                <?php foreach ($prestasi as $pres) : ?>
                    <div class="resume-block">
                        <div class="resume-block__header">
                            <h4 class="h3" style="color: white;"><?= $pres['nama_prestasi'] ?></h4>
                            <p class="resume-block__header-meta">
                                <span><?= $pres['penyelenggara'] ?> <?= $pres['tingkat'] ? ' - ' . $pres['tingkat'] : '' ?></span>
                                <span class="resume-block__header-date">
                                    <?= $pres['tahun'] ?>
                                </span>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row s-resume__section">
            <div class="column large-3 tab-12">
                <h3 class="section-header-allcaps" style="color: white;">Skills</h3>
            </div>
            <div class="column large-9 tab-12">
                <div class="resume-block">

                    <ul class="skill-bars-fat">
                        <?php foreach ($keahlian as $kea) : ?>
                            <li>
                                <div class="progress percent<?= $kea['level_kemahiran'] ?>"></div>
                                <strong style="color: white;"><?= $kea['nama_keahlian'] ?></strong>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    
    </div> </section>
<?php echo view('v_footer'); ?>