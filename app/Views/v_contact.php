<?php echo view('v_header'); ?>

<section id="contact" class="s-contact target-section" style="padding-top: 19.2rem; position: relative; overflow: hidden; color: rgba(255, 255, 255, 0.75);">

    <div class="s-hero__bg rellax" data-rellax-speed="-7" style="opacity: 0.1;"></div>

    <div style="position: relative; z-index: 2;">

        <div class="row s-contact__header">
            <div class="column large-12">
                <h3 class="section-header-allcaps">Say Hello</h3>
            </div>
        </div>

        <div class="row s-contact__content">

            <div class="column large-7 medium-12">
                <h4 class="huge-text">
                    Punya proyek baru? Mari berkolaborasi dan ciptakan sesuatu yang luar biasa.
                </h4>
            </div>

            <div class="column large-4 medium-12">
                <div class="row contact-infos">
                    <div class="column large-12 medium-6 tab-12">
                        <div class="contact-block">
                            <h5 class="contact-block__header">
                                Email
                            </h5>
                            <p class="contact-block__content">
                                <a class="mailtoui" href="mailto:<?= $profil['email'] ?>" style="white-space: nowrap;"><?= $profil['email'] ?></a>
                            </p>
                        </div>
                    </div>
                    <div class="column large-12 medium-6 tab-12">
                        <div class="contact-block">
                            <h5 class="contact-block__header">
                                Phone
                            </h5>
                            <p class="contact-block__content">
                                <a href="tel:<?= $profil['telepon'] ?>"><?= $profil['telepon'] ?></a>
                            </p>
                        </div>
                    </div>

                    <div class="column large-12">
                        <a href="mailto:<?= $profil['email'] ?>" class="mailtoui btn btn--primary h-full-width">Let's Talk</a>
                    </div>
                </div>
            </div>
        </div>

    </div> 

</section>
<?php echo view('v_footer'); ?>