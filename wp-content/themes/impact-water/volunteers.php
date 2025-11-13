<?php /* Template Name: volunteers */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="container-fluid">
    <div class="row index-section-1 volunteers-section-1">
        <div class="col-md-6 index-section-1-left volunteers-section-1-left about-section-content">
            <?php the_field("section_1_content");?>
        </div>
        <div class="col-md-6 index-section-1-right">
            <img src="<?php the_field("section_1_image");?>" alt="">
        </div>
    </div>
</div>

<?php get_template_part("footer-bottom");?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>