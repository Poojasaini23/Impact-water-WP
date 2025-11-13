<?php /* Template Name: support */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="container">
    <div class="row">
        <div class="col-md-12 support-section-1">
            <?php if (have_rows('section_1_repeater')): ?>
            <?php while (have_rows('section_1_repeater')): the_row();?>
            <div class="row support-section-1-description">
                <div class="col-md-2 support-section-1-left">
                    <img src="<?php the_sub_field("section_1_repeater_image");?>" alt="">
                </div>
                <div class="col-md-10 support-section-1-right">
                    <div class="about-section-content">
                        <h2><?php the_sub_field("section_1_repeater_title");?></h2>
                        <?php the_sub_field("section_1_repeater_content");?>
                        <?php if (get_sub_field('section_1_button_text_1')) : ?>
                        <div class="button">
                            <a href="<?php the_sub_field("section_1_button_url_1");?>">
                                <?php the_sub_field("section_1_button_text_1");?>
                            </a>
                        </div>
                        <?php endif; ?>
                        <?php if (get_sub_field('section_1_button_text_2')) : ?>
                        <div class="button">
                            <a href="<?php the_sub_field("section_1_button_url_2");?>">
                                <?php the_sub_field("section_1_button_text_2");?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile;?>
            <?php endif;?>
        </div>
    </div>
</div>

<?php get_template_part("footer-bottom");?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>