<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>




<div class="container-fluid px-0">
    <div class="row carousel-inner mx-0">
        <?php  $fea=get_field("option_button"); 
        if( $fea=="Image") { ?>
        <div class="col-md-12 px-0">
            <div class="index-header-banner-section"
                style="background-image: url('<?php the_field("header_banner")?>');">
                <img src="<?php the_field("header_banner")?>" alt="" style="width: 100%; visibility: hidden;">
                <div class="index-header-description">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <h1><?php the_field("header_banner_title");?></h1>
                                <div class="index-header-title">
                                    <?php the_field("header_banner_heading");?>
                                </div>
                                <?php if (get_field('header_banner_button_text')) : ?>
                                <div class="button">
                                    <a href="<?php the_field("header_banner_button_url");?>">
                                        <?php the_field("header_banner_button_text");?>
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php }                                                                                                                             
        if( $fea=="Video") {?>
        <div class="col-md-12 px-0 header-banner-video"
            style="background-image: url(<?php the_Field("header_video"); ?>)">
            <video autoplay muted loop playsinline preload="auto" id="myVideo"
                poster="<?php the_field('header_video'); ?>">
                <source src="<?php  the_field('header_video'); ?>" type="video/mp4">
            </video>
            <div class="index-header-description">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1><?php the_field("header_banner_title");?></h1>
                            <div class="index-header-title">
                                <?php the_field("header_banner_heading");?>
                            </div>
                            <?php if (get_field('header_banner_button_text')) : ?>
                            <div class="button">
                                <a href="<?php the_field("header_banner_button_url");?>">
                                    <?php the_field("header_banner_button_text");?>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>













<div class="container-fluid">
    <div class="row index-section-1">
        <div class="col-md-6 index-section-1-left">
            <div class="index-section-1-left-description">
                <h2><?php the_field("section_1_title");?></h2>
                <?php the_field("section_1_content");?>
            </div>
        </div>
        <div class="col-md-6 index-section-1-right">
            <img src="<?php the_field("section_1_image");?>" alt="">
        </div>
    </div>
</div>

<div class="container index-section-2">
    <div class="row">
        <div class="col-xl-10 index-section-2-right ml-auto"
            style="background-image: url('<?php the_field("section_2_image");?>');">
            <img src="<?php the_field("section_2_image");?>" alt="" style="visibility:hidden;">
            <div class="index-section-2-description">
                <div class="index-section-2-heading">
                    <?php the_field("section_2_heading");?>
                </div>
                <h2><?php the_field("section_2_title");?></h2>
                <?php the_field("section_2_content");?>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <div class="row index-section-3">
        <?php if (have_rows('section_3_repeater')): ?>
        <?php while (have_rows('section_3_repeater')): the_row();?>
        <div class="col-md-4 index-section-3-description">
            <img src="<?php the_sub_field("section_3_repeater_image");?>" alt="">
            <div class="index-section-3-content">
                <h2><?php the_sub_field("section_3_repeater_title");?></h2>
                <?php the_sub_field("section_3_repeater_content");?>
                <div class="index-section-3-button">
                    <a href="<?php the_sub_field("section_3_repeater_url");?>">
                        <?php the_sub_field("section_3_repeater_text");?>
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile;?>
        <?php endif;?>
    </div>
</div>

<?php get_template_part("footer-bottom");?>


<?php endwhile;
endif; ?>
<?php get_footer() ?>