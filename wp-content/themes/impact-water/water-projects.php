<?php /* Template Name: water-projects */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="wp-section-1">
    <div class="water-projects-section-1-bg"></div>
    <div class="container-fluid">
        <div class="row index-section-1 water-projects-section-1">
            <div class="col-md-6 index-section-1-left">
                <div class="water-projects-section-1-left about-section-content">
                    <h2><?php the_field("section_1_title");?></h2>
                    <?php the_field("section_1_content");?>
                </div>
            </div>
            <div class="col-md-6 water-projects-section-1-right">
                <img src="<?php the_field("section_1_image");?>" alt="">
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-8"></div>
    </div>
</div>

<div class="container-fluid">
    <div class="row index-section-1 water-projects-section-2">
        <div class="col-md-8 water-projects-section-2-left">
            <div class="water-projects-section-2-left about-section-content">
                <?php the_field("section_2_content");?>
            </div>
        </div>
        <div class="col-md-4 water-projects-section-1-right">
            <img src="<?php the_field("section_2_image");?>" alt="">
        </div>
    </div>

</div>


<div class="container gospel-section-2-popup">
    <div class="row popup-section gospel-section-2-popup2">
        <div class="col-md-12">
            <div class="email-cards section-3-image">
                <img src="<?php the_field("section_2_popup_image");?>" alt="">
                <div class="email-card-paly">
                    <a data-fancybox="" href="<?php the_field("section_2_popup_url");?>"
                        class="glightbox play-btn"></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_template_part("footer-bottom");?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>