<?php
   // var_dump($post);
  // var_dump(get_defined_vars());
  // echo $content['content'];
  // echo $post->post_content;
  // $thumbnail = get_post_meta($post->ID, 'thumbnail', true);
  $thumbnail = get_the_post_thumbnail_url( $post, 'post-thumbnail' );
  // var_dump($thumbnail);
?>
<div>
  <h1 class="breed-heading"><?php echo $post->post_title; ?></h1>
  <aside class="post-content-main">
    <div class="thumbnail-bg-box" style="background-image: url('<?php echo $thumbnail; ?>')"></div>
    <!-- <img class="thumbnail post-thumbnail" src="< ?php echo $thumbnail; ?>" alt="< ?php echo $post->post_title; ?>"/> -->
    <?php echo $post->post_content?>
  </aside>
</div>
