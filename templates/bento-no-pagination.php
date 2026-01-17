<?php

/**
 * Шаблон: Bento без пагинации
 */

if (! defined('ABSPATH')) exit;

// if (is_array($args)) {
//         extract($args);
// }
?>

<div id="<?php echo esc_attr($widget_id); ?>" class="projects__content-wrapper bento-wrapper" data-layout="bento">

        <?php foreach ( $all_items as $item ) :
            $size_class = isset( $item['item_size'] ) ? $item['item_size'] : 'regular';
        ?>
                <div class="bento-item <?php echo esc_attr( $size_class ); ?>">

                        <span><?php echo esc_html( $item['list_title'] ); ?></span>

                        <picture>
                                <source media="(max-width:500px)" srcset="<?php echo esc_url( $item['list_image']['url'] ); ?>">
                                <img src="<?php echo esc_url( $item['list_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['list_title'] ); ?>">
                        </picture>
                </div>
        <?php endforeach; ?>

</div>
