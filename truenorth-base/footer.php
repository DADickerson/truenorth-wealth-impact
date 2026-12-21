<!-- Footer
==================================================-->
<div class="footer uk-section uk-section-xsmall uk-section-primary uk-text-left@m uk-text-center">
    <div class="uk-container-alt">
        <div class="uk-flex-top" uk-grid>
            <!-- Logo -->
            <div class="uk-width-auto@m">
                <img src="<?php echo get_field('logo_alt', 'options')['url']; ?>" width="90" alt="<?php echo get_field('logo_alt', 'options')['alt']; ?>" />
            </div>
            
            <!-- Navigation & Disclosures -->
            <div class="uk-width-auto@m">
                <nav class="uk-navbar-container uk-navbar-transparent" uk-navbar>
                    <div class="uk-navbar-center">
                        <ul class="uk-navbar-nav">
                            <li><a href="<?php echo home_url(); ?>/about-us/">About Us</a></li>
                            <li><a href="<?php echo home_url(); ?>/services/">Services</a></li>
                            <li><a href="<?php echo home_url(); ?>/news/">News</a></li>
                            <li><a href="<?php echo home_url(); ?>/contact/">Contact</a></li>
                            <li><a href="https://tradepmr.fccaccessonline.com/" target="outside">Client Portal</a></li>
                        </ul>
                    </div>
                </nav>
                
                <?php if(have_rows('disclosures', 'options')): ?>
                <p class="uk-margin-remove"><strong>Disclosures</strong></p>
                <ul class="uk-list uk-column-1-2@m uk-margin-remove">
                    <?php while(have_rows('disclosures', 'options')): the_row(); ?>
                    <li><a href="<?php echo get_sub_field('file')['url']; ?>" target="outside"><?php echo get_sub_field('label'); ?></a></li><li>
                    <?php endwhile; ?>
                </ul>
                <?php endif; ?>
                
                <div class="uk-text-small uk-margin"><?php echo get_field('footer', 'options'); ?></div>
            </div>

            <!-- Address, Phone, and Social Icons -->
            <div class="uk-width-expand@m uk-text-right@m">
                <p class="uk-margin-remove"><strong>Office Address:</strong></p>
                <p class="uk-margin-remove">4037 Gateway Drive</p>
                <p class="uk-margin-remove">Joplin, MO 64804</p>
                <p class="uk-margin-remove"><strong>Phone:</strong> <a href="tel:4174349400">417-434-9400</a></p>

                <!-- LinkedIn -->
                <p class="uk-margin-top">
                    <a href="https://www.linkedin.com/company/truenorth-wealth-and-impact" target="_blank" uk-icon="icon: linkedin; ratio: 1.5"></a>
                </p>

                <a href="#top" class="uk-link-reset" uk-scroll>
                    <strong>BACK TO TOP &nbsp; &nbsp;
                        <img src="<?php echo get_template_directory_uri(); ?>/images/top-arrow.png" width="30" alt="" >
                    </strong>
                </a>
            </div>
        </div>
    </div>
</div>



<!-- Mobile Nav
================================================== -->
<div id="offcanvas-nav" uk-offcanvas="overlay: true">
    <div class="uk-offcanvas-bar">

        <ul class="uk-nav uk-nav-default">
            <?php mobile_nav(); ?>
        </ul>

    </div>
</div>

<?php wp_footer(); ?>


<script type="text/javascript" src="<?php echo get_template_directory_uri(); ?>/js/scripts.js"></script>


</body>
</html>