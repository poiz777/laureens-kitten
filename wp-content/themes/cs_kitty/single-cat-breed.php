<?php
  /**
   * The template for displaying all single posts and attachments
   *
   * @package cs_kitty
   * @subpackage cs_kitty
   * @since CS Kitty 1.0.0
   */

  get_header(); ?>

  <!-- Highlights -->
  <section class="wrapper style1">
    <div class="container">
      <div class="row gtr-200">
        <!-- MAIN CONTENT SECTION -->
        <section class="col-9 col-12-narrower site-main" role="main">
          <?php
            // Start the loop.
            // while ( have_posts() ) : the_post();
            while ( have_posts() ) {
              the_post();
              $post = get_post();
              $content = get_the_content();
          ?>
            <?php
              /*
               * Include the post format-specific template for the content. If you want to
               * use this in a child theme, then include a file called content-___.php
               * (where ___ is the post format) and that will be used instead.
               */
              get_template_part( 'templates/cat-breed', get_post_format(), ['content' => $content] );
            ?>
              <!-- PREVIOUS & NEXT NAV -->
              <div class="pagination-nav" style="margin-bottom: 6rem;">
                <?php
                  // Previous/next post navigation.
                  the_post_navigation( array(
                    'next_text' => '<span class="meta-nav" aria-hidden="true" title="%title">' . __( 'Next', 'csk' ) . '</span> ' .
                                   '<span class="screen-reader-text">' . __( 'Next post:', 'csk' ) . '</span> ' .
                                   '<span class="post-title no-display">%title</span>&nbsp;&nbsp;<i class="fa fa-chevron-right"></i>',
                    'prev_text' => '<span class="meta-nav" aria-hidden="true" title="%title"><i class="fa fa-chevron-left"></i>&nbsp;&nbsp;' . __( 'Previous', 'csk' ) . '</span> ' .
                                   '<span class="screen-reader-text">' . __( 'Previous post:', 'csk' ) . '</span> ' .
                                   '<span class="post-title no-display">%title</span>',
                  ) );
                ?>
              </div>

              <div class="comments-block" style="margin-bottom: 6rem;">
                <?php
                // If comments are open or we have at least one comment, load up the comment template.
                if ( comments_open() || get_comments_number() ) :
                  comments_template();
                endif;
              ?>
              </div>
            <?php /*End the while(...) Loop  endwhile;*/ } ?>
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
            $thumb = get_the_post_thumbnail_url(); ?>
            <section class="col-4 col-12-narrower">
              <div class="box highlight">
                <!-- <i class="icon solid major fa-paper-plane"></i> -->
                <div class="pix-sim icon solid major"
                     style="background-image: url('<?php echo $thumb; ?>');
                         background-size: cover;
                         background-repeat: no-repeat;
                         background-position: center center;
                         width: 120px; height: 120px;"></div>
                <?php /*the_post_thumbnail( );*/ ?>
                <?php the_title( '<h3>', '</h3>' ); ?>
                <?php the_excerpt(); ?>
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


<?php get_footer(); ?>