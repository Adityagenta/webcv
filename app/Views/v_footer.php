<footer class="s-footer">
        <div class="row">
            <div class="column large-4 medium-6 w-1000-stack s-footer__social-block">
                <ul class="s-footer__social">
                    <?php if (!empty($profil['link_github'])) : ?>
                        <li><a href="<?= $profil['link_github'] ?>" target="_blank"><i class="fab fa-github" aria-hidden="true"></i></a></li>
                    <?php endif; ?>
                    <?php if (!empty($profil['link_linkedin'])) : ?>
                        <li><a href="<?= $profil['link_linkedin'] ?>" target="_blank"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="column large-7 medium-6 w-1000-stack ss-copyright">
                <span>© Copyright <?= isset($profil['nama_lengkap']) ? $profil['nama_lengkap'] : 'Saya' ?> <?= date('Y') ?></span>
                <span>Design by <a href="https://www.styleshout.com/">StyleShout</a></span>
            </div>
        </div>

        <div class="ss-go-top">
            <a class="smoothscroll" title="Back to Top" href="#top">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M6 4h12v2H6zm5 10v6h2v-6h5l-6-6-6 6z" />
                </svg>
            </a>
        </div>
    </footer>


    <script src="<?= base_url('js/plugins.js') ?>"></script>
    <script src="<?= base_url('js/main.js') ?>"></script>

</body>

</html>