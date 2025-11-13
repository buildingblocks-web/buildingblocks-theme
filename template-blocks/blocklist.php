<?php if(is_array($blockList)) {?>
    <div class="bb-block-list">
        <?php foreach($blockList as $block) { ?>
            <div class="block-list-item">
                <?php echo wp_kses_post( $block['block_list_item'] ); ?>
            </div>
        <?php } ?>
    </div> 
<?php } ?>