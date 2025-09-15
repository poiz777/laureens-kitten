<?php
  /*
   * Template Name: General Template
   */
?>

<?php get_header(); ?>

  <!-- MAIN-CONTENT STARTS HERE -->
  <!-- Banner -->
  <section id="banner">
    <header>
      <h2>Laureen's Kitties: <em>Swiss number one spot for all breeds of <a href="#">Kitty Cats</a></em></h2>
      <a href="#" class="button">Learn More</a>
    </header>
  </section>

  <!-- Highlights -->
  <section class="wrapper style1">
    <div class="container">
      <div class="row gtr-200">
        <!-- MAIN CONTENT SECTION -->
        <section class="col-9 col-12-narrower">
          <?php  ?>
        </section>

        <!-- MAIN SIDEBAR SECTION -->
        <section class="col-3 col-12-narrower">
          <?php dynamic_sidebar('main-sidebar'); ?>
        </section>
      </div>


      <div class="row gtr-200">
        <!-- BLOG-POSTS RENDERING -->
        <?php
          $args = [
            'post_type' => 'cat-breed',
            'posts_per_page' => 3,
            'post_status' => 'publish',
            'orderby' => 'rand',
            'order' => 'DESC',
          ];
          $query = new WP_Query($args);
        ?>
        <?php if ($query->have_posts()) : ?>
          <!-- pagination here -->

          <!-- the loop -->
          <?php
          while ($query->have_posts()) :
            $query->the_post();
            $permalink = get_permalink();
            $thumb = get_the_post_thumbnail_url(); ?>
            <section class="col-4 col-12-narrower">
              <div class="box highlight">
                <!-- <i class="icon solid major fa-paper-plane"></i> -->
                <a class="icon-link-wrap" target="_self" style="cursor:pointer;display:inline-block" href="<?php echo $permalink; ?>">
                  <div class="pix-sim icon solid major"
                       style="background-image: url('<?php echo $thumb; ?>');
                           background-size: cover;
                           cursor: pointer;
                           background-repeat: no-repeat;
                           background-position: center center;
                           width: 120px; height: 120px;"></div>
                </a>
                <?php /*the_post_thumbnail( );*/ ?>
                <a class="icon-link-wrap" target="_self" href="<?php echo $permalink; ?>">
                  <?php the_title( '<h3>', '</h3>' ); ?>
                </a>
                <?php the_excerpt(); ?>

                <a class="button" target="_self" href="<?php echo $permalink; ?>"><?php echo __('Read More', 'csk') ?></a>
              </div>
            </section>
          <?php endwhile; ?>
          <!-- end of the loop -->

          <!-- pagination here -->

          <?php wp_reset_postdata(); ?>

        <?php else : ?>
          <p><?php esc_html_e( 'Sorry, no posts matched your criteria.' ); ?></p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Gigantic Heading -->
  <section class="wrapper style2">
    <div class="container">
      <header class="major">
        <h2>A gigantic heading you can use for whatever</h2>
        <p>With a much smaller subtitle hanging out just below it</p>
      </header>
    </div>
  </section>

  <!-- Posts -->
  <section class="wrapper style1">
    <div class="container">
      <div class="row">
        <section class="col-6 col-12-narrower">
          <div class="box post">
            <a href="#"/></a>
            <div class="inner">
              <h3>The First Thing</h3>
              <p>Duis neque nisi, dapibus sed mattis et quis, nibh. Sed et dapibus nisl amet mattis, sed a rutrum accumsan
                sed. Suspendisse eu.</p>
            </div>
          </div>
        </section>
        <section class="col-6 col-12-narrower">
          <div class="box post">
            <a href="#"/></a>
            <div class="inner">
              <h3>The Second Thing</h3>
              <p>Duis neque nisi, dapibus sed mattis et quis, nibh. Sed et dapibus nisl amet mattis, sed a rutrum accumsan
                sed. Suspendisse eu.</p>
            </div>
          </div>
        </section>
      </div>
      <div class="row">
        <section class="col-6 col-12-narrower">
          <div class="box post">
            <a href="#"/></a>
            <div class="inner">
              <h3>The Third Thing</h3>
              <p>Duis neque nisi, dapibus sed mattis et quis, nibh. Sed et dapibus nisl amet mattis, sed a rutrum accumsan
                sed. Suspendisse eu.</p>
            </div>
          </div>
        </section>
        <section class="col-6 col-12-narrower">
          <div class="box post">
            <a href="#"/></a>
            <div class="inner">
              <h3>The Fourth Thing</h3>
              <p>Duis neque nisi, dapibus sed mattis et quis, nibh. Sed et dapibus nisl amet mattis, sed a rutrum accumsan
                sed. Suspendisse eu.</p>
            </div>
          </div>
        </section>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section id="cta" class="wrapper style3">
    <div class="container">
      <header>
        <h2>Are you ready to continue your quest?</h2>
        <a href="#">Insert Coin</a>
      </header>
    </div>
  </section>
  <!-- MAIN-CONTENT ENDS HERE -->
  <!--
  https://www.facebook.com/sandrine.nicole.12   || @sandrine.nicole.12
  https://www.facebook.com/sandrone.tch

  [display-posts id="1" /]
  [recent-posts posts=”5″]
  [cloak email=”me@email.com”]
  [recent-posts posts=”5″]
  [cloak email=”me@email.com”]
  -->
<?php get_footer(); ?>