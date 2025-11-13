<?php /* Template Name: staff */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <div class="container staff-section">
            <?php if (have_rows('staff_section_1_repeater')) : ?>
                <?php while (have_rows('staff_section_1_repeater')) : the_row(); ?>
                    <div class="row staff-section-1">
                        <div class="col-xl-4 col-md-5 staff-section-1-left">
                            <img src="<?php the_sub_field("image"); ?>" alt="">
                        </div>
                        <div class="col-xl-8 col-md-7 staff-section-1-right about-section-content">
                            <h2><?php the_sub_field("heading"); ?></h2>
                            <div class="staff-section-1-title">
                                <?php the_sub_field("title"); ?>
                            </div>
                            <?php the_sub_field("content"); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <div class="staff-section-2">
            <div class="container">
                <div class="row staff-section-2-description">
                    <div class="col-md-12 staff-section-2-content">
                        <h2><?php the_field("section_2_title"); ?></h2>
                        <div class="staff-section-2-title">
                            <?php the_field("section_2_heading"); ?>
                        </div>
                        <?php the_field("section_2_content"); ?>
                    </div>
                </div>
            </div>
        </div>

        <?php get_template_part("footer-bottom"); ?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>