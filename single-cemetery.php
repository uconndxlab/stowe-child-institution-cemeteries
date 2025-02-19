<?php

/**
 * The template for displaying single oral history.
 */

get_header(); ?>

<?php
        while (have_posts()) : the_post();
        $cemetery_categories = array();
        // the tags are custom taxonomy institution_type
        $terms = get_the_terms($post->ID, 'institution_type');
        foreach ($terms as $term) {
            $institution_types[$term->slug] = array(
                'name' => $term->name,
                'slug' => $term->slug
        );
        }

        $cemetery_title = get_the_title();
        $cemetery_link = get_the_permalink();
        // custom fields
        $city = get_field('city');
        $state = get_field('state');
        $years_of_operation = get_field('years_of_operation');
        $number_of_graves = get_field('number_of_graves');
        $affiliated_institutions = get_field('affiliated_institutions');
?>

<!-- start custom stuff -->

  <section id="prebuilt-area">
    <div class="row" style="margin: auto;padding:30px 0px;background:var(--background-color);">
      <div class="container white">
        <h1 style="margin-bottom:0px"><?php echo $cemetery_title; ?></h1>
        <div class="cemetery-numbers">
          <?php if($city && $state){?>
          <p><strong>Location </strong><?php echo $city; ?>, <?php echo $state; ?></p>
          <?php
          }?>
          <small style="padding:0px 10px">•</small>
          <?php if($years_of_operation){?>
          <p><strong>Years of Operation </strong><?php echo $years_of_operation; ?></p>
          <?php
          }?>
          <small style="padding:0px 10px">•</small>
          <?php if($number_of_graves){?>
          <p><strong>Number of Graves </strong><?php echo $number_of_graves ?></p>
          <?php
          }?>

        </div>
        <div style="display:flex;">
          <?php
          $count = 1;
          foreach ($institution_types as $category) :
          ?>
            <div class="story-category-wrap">
            <small class="
            <?php echo "story-tag-" . $count++; ?>
            " style="margin-bottom:0px">
            <?php echo $category['name']; ?>
            </small>
            </div>
          <?php endforeach;?>
        </div>
                                    
      </div>
    </div>

    <?php endwhile; ?>
    
    </div>
  </div>

  </section>
  <?php while (have_posts()) : the_post(); ?>
  <div id="primary" class="content-area" style="margin: auto;background:var(--background-color);">
    <div class="container">
      <?php
      // get page content if any
      the_content();
      ?>
    </div>
  </div>
  <?php endwhile; ?>
  <?php if($affiliated_institutions){?>
  <div class="row" style="margin: auto;padding:30px 0px;background:var(--background-color);">
    <div class="container white">
    <h2>Affiliated Institutions</h2>
        <div class="related">
          <?php foreach( $affiliated_institutions as $affiliated_institution): 
                              // get the featured image and caption
                              $cemetery_photo = get_the_post_thumbnail_url($affiliated_institution->ID, 'full');
                              $thumbnail_id = get_post_thumbnail_id( $affiliated_institution->ID );
                              $cemetery_photo_alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
          
                              $cemetery_title = get_the_title($affiliated_institution->ID);
                              $cemetery_link = get_the_permalink($affiliated_institution->ID);
                              $city = get_field('city',$affiliated_institution->ID);
                              $state = get_field('state',$affiliated_institution->ID);
                              $years_of_operation = get_field('years_of_operation',$affiliated_institution->ID);
          ?>
                          <div class="affiliated-cemetery">
                          <?php if($cemetery_photo){?>
                          <div class="story-photo-wrap">
                              <img class="story-photo" src="<?php echo $cemetery_photo; ?>" width="100%" height="200px" 
                              alt="<?php echo $cemetery_photo_alt; ?>">
                          </div>
                          <?php } ?>
                          <div class="cemetery-details">
                              <h3 style="font-size:20px;line-height:24px;margin-top:10px"><?php echo $cemetery_title; ?></h3>
                              <p><strong><?php echo $city; ?>, <?php echo $state ?></strong></p>
                              <p>Operational Dates: <?php echo $years_of_operation; ?></p>
                          </div>
                          <a class="cemetery-link" href="<?php echo $cemetery_link; ?>">LEARN MORE</a>
                          </div>
            <?php endforeach; ?>
        </div>
    </div>
  </div>
  <?php } ?>

  <?php get_footer(); ?>

  <script>
    document.getElementById('content').firstElementChild.classList.remove('container');
    document.getElementById('content').firstElementChild.classList.remove('container');
  </script>