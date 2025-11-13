<?php
  $title = $row_data['title_group'] ?? '';
  $cta_title = $row_data['cta_title_group'] ?? '';
  $cards = $row_data['cards'] ?? [];
  $card_count = count($cards);
  $wysiwyg = $row_data['content_group']['content'] ?? '';
  $cta_wysiwyg = $row_data['cta_content_group']['content'] ?? '';
  $ctas = $row_data['links_group'] ?? [];
  $animation_class = bb_get_animation_class($layout_index);
?>

<section class="page-layout large-cta-with-cards" style="--card-count: <?= $card_count ?>">
    <div class="container">
      <div class="title-wrapper <?=$animation_class ?>">
        <?php
          if (!empty($title)) {
              buildingBlocks_include_block('title', ['data' => ['title' => $title]]);;
          }
          if (!empty($wysiwyg)) {
              buildingBlocks_include_block('content', ['data' => ['wysiwyg' => $wysiwyg]]);
          }
        ?>
      </div>
      <?php if ($card_count > 0) { ?>
        <div class="cards-wrapper <?=$animation_class ?>">
          <?php foreach($cards as $key => $card) {
              $card_title = $card['title_group'] ?? '';
              $card_wysiwyg = $card['content_group']['content'] ?? '';
              $icon = $card['card_icon'] ?? '';
            ?>
            <div class="card">
              <div class="card-inner <?= $icon ?> <?= $icon ?>-<?= $key + 1?>">
                <?php 
                  if (!empty($card_title)) {
                      buildingBlocks_include_block('title', ['data' => ['title' => $card_title]]);;
                  }

                  if (!empty($card_wysiwyg)) {
                    buildingBlocks_include_block('content', ['data' => ['wysiwyg' => $card_wysiwyg]]);
                  }
                ?>
              </div>
            </div>
          <?php } ?>
        </div>
      <?php } ?>
      <div class="cta-wrapper">
        <?php 
          if (!empty($cta_title)) {
              buildingBlocks_include_block('title', ['data' => ['title' => $cta_title]]);
          }

          if (!empty($cta_wysiwyg)) {
              buildingBlocks_include_block('content', ['data' => ['wysiwyg' => $cta_wysiwyg]]);
          }

          if (!empty($ctas)) {
              buildingBlocks_include_block('cta_buttons_page_block', ['ctas' => $ctas]);
          } 
        ?>
      </div>
    </div>
</section>