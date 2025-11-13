<?php /* Template Name: gospel */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="gospel-section-1-bg"></div>
<div class="container">
    <div class="row gospel-section-1">
        <div class="col-md-12 gospel-section-1-description">
            <div class="gospel-section-1-content about-section-content">
                <?php the_field("section_1_content");?>
            </div>
            <div class="email-cards gospel-section-1-image">
                <img src="<?php the_field("section_1_image");?>" alt="">
                <div class="email-card-paly">
                    <a data-fancybox="" href="<?php the_field("section_1_image_url");?>" class="glightbox play-btn"></a>
                </div>
            </div>
        </div>
    </div>
    <div class="row gospel-section-desc">
        <div class="col-md-6 gospel-section-1-left about-section-content">
            <?php the_field("section_1_content_left");?>
        </div>
        <div class="col-md-6 gospel-section-1-right about-section-content">
            <?php the_field("section_1_content_right");?>
        </div>
    </div>
</div>


<div class="gospel-section-2">
    <img src="<?php the_field("section_2_background_image");?>" alt="">
</div>

<div class="container gospel-section-2-popup">
    <div class="row gospel-section-2-popup1">
        <div class="col-md-12 about-section-content">
            <?php the_field("section_2_title");?>
        </div>
    </div>
    <div class="row popup-section gospel-section-2-popup2">
        <div class="col-md-12">
            <div class="email-cards section-3-image">
                <img src="<?php the_field("section_2_image");?>" alt="">
                <div class="email-card-paly">
                    <a data-fancybox="" href="<?php the_field("section_2_image_url");?>" class="glightbox play-btn"></a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="gospel-section-bottom">
    <?php get_template_part("footer-bottom");?>
</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>