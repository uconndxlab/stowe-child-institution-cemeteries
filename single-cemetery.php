<?php
/**
 * The template for displaying cemetery.
 */
get_header();

if (have_posts()) :
    the_post();

    $cemetery_title = get_the_title();
    $cemetery_link = get_the_permalink();

    // Custom fields
    $city = get_field('city');
    $state = get_field('state');
    $years_of_operation = get_field('years_of_operation');
    $number_of_graves = get_field('number_of_graves');

    // Custom taxonomy
    $institution_types = [];
    $terms = get_the_terms(get_the_ID(), 'institution_type');
    if ($terms && !is_wp_error($terms)) {
        foreach ($terms as $term) {
            $institution_types[$term->slug] = [
                'name' => $term->name,
                'slug' => $term->slug
            ];
        }
    }
?>
<?php echo do_shortcode('[fl_builder_insert_layout id=38]'); ?>

<section id="prebuilt-area">
  <div class="" style="margin: auto;padding:30px 0px;background:var(--background-color);">
    <div class="container white">
      <h1 style="margin-bottom:0px" style="color:#fff"><?php echo $cemetery_title; ?></h1>
      <div class="cemetery-numbers">
        <?php if($city && $state): ?>
          <p><strong>Location </strong><?php echo "$city, $state"; ?></p><p style="padding:0px 10px">•</p>
        <?php endif; ?>
        <?php if($years_of_operation): ?>
          <p><strong>Years of Operation </strong><?php echo $years_of_operation; ?></p><p style="padding:0px 10px">•</p>
        <?php endif; ?>
        <?php if($number_of_graves): ?>
          <p><strong>Number of Graves </strong><?php echo $number_of_graves ?></p>
        <?php endif; ?>
      </div>

      <div style="display:flex;">
        <?php
        $count = 1;
        foreach ($institution_types as $category) : ?>
          <div class="story-category-wrap">
            <small class="story-tag-<?php echo $count++; ?>" style="margin-bottom:0px">
              <?php echo $category['name']; ?>
            </small>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Let Beaver Builder own this part -->
<div id="primary" class="content-area" style="margin: auto;background:var(--background-color);padding-bottom:30px;">
  <div class="container">
    <?php the_content(); ?>
  </div>
</div>

<?php endif; // end have_posts ?>
<?php get_footer(); ?>
