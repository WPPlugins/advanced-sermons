<?php

function asp_sermon_video_template() {

      global $post;
      $sermonyoutube = get_post_meta($post->ID, 'asp_sermon_youtube', true);
      $sermonvimeo = get_post_meta($post->ID, 'asp_sermon_vimeo', true);
      $sermonfacebook = get_post_meta($post->ID, 'asp_sermon_facebook', true);
      $url = "$sermonyoutube";
      $vimeourl = "$sermonvimeo";
      $youtube_id = '';
      $vimeo_id = '';
      if (!empty($sermonyoutube)) {
          if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
              $youtube_id = $match[1];
          }
      }
      if (!empty($sermonvimeo)) {
          if (preg_match('%^https?:\/\/(?:www\.|player\.)?vimeo.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)(?:[?]?.*)$%im', $vimeourl, $vimeo_match)) {
              $vimeo_id = $vimeo_match[3];
          }
      }
      if (!empty($sermonyoutube)) {
          echo '<div class="sermon-youtube-player"><iframe src="https://www.youtube.com/embed/'.$youtube_id.'" frameborder="0" allowfullscreen></iframe></div>';
      }
      if (!empty($sermonvimeo) && empty($sermonyoutube) && empty($sermonfacebook)) {
          echo '<div class="sermon-vimeo-player"><iframe src="https://player.vimeo.com/video/'.$vimeo_id.'" frameborder="0" allowfullscreen></iframe></div>';
      }
      if (!empty($sermonfacebook) && empty($sermonyoutube) && empty($sermovimeo)) { ?>
      <div class="sermon-vimeo-player">
          <div id="fb-root"></div>
          <div class="fb-video" data-href="<?php echo $sermonfacebook ?>" data-allowfullscreen="true"></div>
      </div>
      <?php }
}
