<?php
  $title = $row_data['title_group'] ?? '';
  $subtitle = $row_data['subtitle_group'] ?? '';
  $wysiwyg = $row_data['content_group']['content'] ?? '';
  $image = isset($row_data['image_group']['image']) ? $row_data['image_group']['image'] : '';
  $ctas = isset($row_data['cta_button']) ? $row_data['cta_button'] : [];
  $image_class = ($image) ? 'image-hero' : '';
?>

<section class="page-layout hero-layout <?= $image_class ?>">
  <div class="container">
    <div class="title-wrapper">
      <?php 
        if (!empty($title)) { 
          buildingBlocks_include_block('title', ['data' => ['title' => $title]]);
        }  
        if (!empty($subtitle['content'])) {
          buildingBlocks_include_block('subtitle', ['subtitle' => $subtitle]);
        } 
        if (!empty($wysiwyg)) {
          buildingBlocks_include_block('content', ['data' => ['wysiwyg' => $wysiwyg]]);
        } 
        if (!empty($ctas)) {
          buildingBlocks_include_block('cta_buttons_page_block', ['ctas' => $ctas]);
        } 
      ?>
    </div>
    <?php 
      if (!empty($image['url'])) { 
        buildingBlocks_include_block('image', ['image' => $image]);
      }
    ?>
  </div>
</section>
