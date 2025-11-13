<?php
    $form_title = $row_data['form_title'];
    $form_description = $row_data['form_description'];
    $form_post = $row_data['select_form'];
    $form_fields = get_field('form_fields', $form_post->ID);
    $form_post_name = $form_post->post_name;
    $heading_tag = bb_get_heading_tag();
?>

<section class="form-layout">
    <div class="container">
        <div class="title-wrapper">
            <?php if($form_title || $form_description){ ?>
                <?php if($form_title){ ?>
                    <<?= esc_html($heading_tag) ?> class="title-text title">
                        <?= $form_title ?>
                    </<?= esc_html($heading_tag) ?>>
                <?php } ?>
                <?php if($form_description){ ?>
                    <div class="form-description"> <?= wp_kses_post($form_description); ?></div>
                <?php } ?>
            <?php } ?>
        </div>
        <form class="simple-form <?= $form_post_name?>" action="" method="post">
            <div class="form-row">
                <?php foreach($form_fields as $index => $field){ ?>
                    <?php
                        $label       = $field['field_label'] ?? '';
                        $type        = strtolower(trim($field['field_type'] ?? 'text'));
                        $placeholder = $field['placeholder'] ?? '';
                        $required    = !empty($field['required']) ? 'required' : '';
                        $options     = $field['options'] ?? [];
                        $width       = $field['column_width'] ?? 'full';
                        $name        = esc_attr($field['name'] ?? 'field_' . $index); // ← use ACF field name
                        $id          = 'field_' . $name . '_' . $index; // unique id, still safe
                    ?>

                    <div class="form-field col-<?= esc_attr($width); ?>">
                        <?php if($type === 'text' || $type === 'email'){ ?>
                            <?php if($label){ ?><label for="<?= $id; ?>"><?= esc_html($label); ?></label><?php } ?>
                            <input id="<?= $id; ?>" name="<?= $name; ?>" type="<?= esc_attr($type); ?>" placeholder="<?= esc_attr($placeholder); ?>" <?= $required; ?> />
                        <?php } ?>

                        <?php if($type === 'textarea'){ ?>
                            <?php if($label){ ?><label for="<?= $id; ?>"><?= esc_html($label); ?></label><?php } ?>
                            <textarea id="<?= $id; ?>" name="<?= $name; ?>" placeholder="<?= esc_attr($placeholder); ?>" <?= $required; ?>></textarea>
                        <?php } ?>

                        <?php if($type === 'select'){ ?>
                            <?php if($label){ ?><label for="<?= $id; ?>"><?= esc_html($label); ?></label><?php } ?>
                            <select id="<?= $id; ?>" name="<?= $name; ?>" <?= $required; ?>>
                                <?php foreach($options as $option_index => $option){ 
                                    $option_value = esc_attr($option['value'] ?? $option['option'] ?? $option);
                                    $option_label = esc_html($option['option'] ?? $option);
                                ?>
                                    <option value="<?= $option_value; ?>"><?= $option_label; ?></option>
                                <?php } ?>
                            </select>
                        <?php } ?>

                        <?php if($type === 'checkbox' || $type === 'radio'){ ?>
                            <fieldset class="option-group">
                                <?php if($label){ ?><legend><?= esc_html($label); ?></legend><?php } ?>
                                <div class="checkbox-items">
                                    <?php foreach($options as $option_index => $option){
                                        $option_value = esc_attr($option['value'] ?? $option['option'] ?? $option);
                                        $option_label = esc_html($option['option'] ?? $option);
                                        $option_id    = $id . '_' . $option_index;
                                    ?>
                                        <label for="<?= $option_id; ?>">
                                            <input id="<?= $option_id; ?>" name="<?= $name; ?><?= ($type === 'checkbox') ? '[]' : ''; ?>" type="<?= esc_attr($type); ?>" value="<?= $option_value; ?>"> <?= $option_label; ?>
                                        </label>
                                    <?php } ?>
                                </div>
                            </fieldset>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <div class="form-actions">
                <input type="submit" value="Submit" />
            </div>
        </form>
    </div>
</section>
