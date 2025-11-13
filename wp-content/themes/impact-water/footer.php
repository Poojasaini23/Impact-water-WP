<!-- footer -->
<?php wp_footer();?>
<footer style="background-image: url('<?php the_field("footer_background_image", "option")?>');">

    <div class="container">
        <div class="row footer-section-top">
            <div class="col-md-3 footer-menu-1">
                <h2><?php the_field("footer_title_1","option");?></h2>
                <?php the_field("footer_content_1", "option");?>
            </div>
            <div class="col-md-3 footer-menu-2">
                <h2><?php the_field("footer_title_2","option");?></h2>
                <?php the_field("footer_content_2", "option");?>
                <?php if (get_field("footer_button_text", "option")) : ?>
                <div class="button">
                    <a href="<?php the_field("footer_button_url", "option");?>">
                        <?php the_field("footer_button_text", "option");?>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="col-md-2 footer-menu-3">
                <h2><?php the_field("footer_title_3","option");?></h2>
                <?php
                    $defaults = array(
                        'menu' => 'footer menu',
                        'menu_class' => 'nav navbar-nav',
                    );
                    wp_nav_menu($defaults);
                ?>
            </div>
            <div class="col-md-4 footer-menu-4">
                <div class="row footer-section-4">
                    <div class="col-md-6 footer-menu-5">
                        <h2><?php the_field("footer_title_4","option");?></h2>
                        <?php
                            $defaults = array(
                                'menu' => 'footer menu 1',
                                'menu_class' => 'nav navbar-nav',
                            );
                            wp_nav_menu($defaults);
                        ?>
                    </div>
                    <div class="col-md-6 footer-menu-6">
                        <h2><?php the_field("footer_title_5","option");?></h2>
                        <?php the_field("footer_content_5", "option");?>
                    </div>
                </div>
                <div class="social-site-icons row">
                    <?php $Case = get_field('social_icon_repeater', "options");
                        if (is_array($Case)) {
                            foreach ($Case as $Case_list) {
                    ?>
                    <div class="social-icon-app">
                        <a target="_blank" href="<?php echo $Case_list['social_icon_repeater_url']; ?>">
                            <?php echo $Case_list['social_icon_repeater_icon']; ?>
                        </a>
                    </div>
                    <?php
                        }
                        }
                    ?>
                </div>
            </div>
        </div>
        <div class="row footer-section-bottom">
            <div class="col-md-6 footer-bottom-left footer-bottom-section">
                <?php the_field("footer_left_content", "option");?>
            </div>
            <div class="col-md-6 footer-bottom-right footer-bottom-section">
                <?php the_field("footer_right_content", "option");?>
            </div>
        </div>
    </div>
</footer>

</body>

</html>