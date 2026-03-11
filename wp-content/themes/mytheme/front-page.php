<?php
//  Home page template
?>

<?php get_header(); ?>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center flex-column-reverse flex-md-row">
            <div class="col-md-6">
               
                <h1><?php echo esc_html(get_field('hero_title')); ?></h1>
                
                <?php the_field('hero_description'); ?>
                <a href="<?php echo esc_url(get_field('hero_button_url')); ?>" class="btn btn-primary"><?php echo esc_html(get_field('hero_button_text')); ?></a>
            </div>
            <div class="col-md-6 text-end">
                
                <?php 
$image = get_field('hero_image');
if( !empty( $image ) ): ?>
    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>"  class="img-fluid" />
<?php endif; ?>
            </div>

        </div>
    </div>
</section>

<!-- Logos -->
<section class="client-logos">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <div class="client-logo-list">
                    <ul>
                        <li><img src="./assets/img/Company logo.png" alt=""></li>
                        <li><img src="./assets/img/Company logo (1).png" alt=""></li>
                        <li><img src="./assets/img/Company logo (2).png" alt=""></li>
                        <li><img src="./assets/img/Company logo (3).png" alt=""></li>
                        <li><img src="./assets/img/Company logo (4).png" alt=""></li>
                        <li><img src="./assets/img/Company logo (5).png" alt=""></li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>