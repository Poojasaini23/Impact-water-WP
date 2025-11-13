<div class="index-section-4" style="background-image: url('<?php the_field("common_section_background_image")?>');">
    <img src="<?php the_field("common_section_background_image")?>" alt="" style="visibility: hidden; width: 100%;">
    <div class="index-section-4-description">
        <h2><?php the_field("common_section_title");?></h2>
        <?php the_field("common_section_content");?>
        <?php if (get_field('common_section_button_text')) : ?>
        <div class="button">
            <a href="<?php the_field("common_section_button_url");?>">
                <?php the_field("common_section_button_text");?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>