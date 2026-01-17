<?php

/**
 * Шаблон: Bento с пагинацией
 */

if (! defined('ABSPATH')) exit;

// if (is_array($args)) {
//         extract($args);
// }
?>

<div class="<?php echo esc_attr( $widget_id ); ?>-wrapper">
        <div id="<?php echo esc_attr($widget_id); ?>" class="projects__content-wrapper bento-wrapper" data-widget-id="<?php echo esc_attr( $widget_id ); ?>" data-layout="bento">

                <?php foreach ( $all_items as $index => $item ) :
                    $display = ( $index < $per_page ) ? 'block' : 'none';
                    $size_class = isset( $item['item_size'] ) ? $item['item_size'] : 'regular';
                ?>
                    <div class="bento-item <?php echo esc_attr( $size_class ); ?>" data-item-index="<?php echo esc_attr( $index ); ?>" style="display: <?php echo esc_attr( $display ); ?>;">
                            <span><?php echo esc_html( $item['list_title'] ); ?></span>
                            <picture>
                                    <source media="(max-width:500px)" srcset="<?php echo esc_url( $item['list_image']['url'] ); ?>">
                                    <img src="<?php echo esc_url( $item['list_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['list_title'] ); ?>">
                            </picture>
                    </div>
                <?php endforeach; ?>

        </div>

        <?php if ( $total_pages > 1 ) : ?>
            <div class="plg-load-more-wrapper">
                <button class="plg-load-more-btn"
                        data-widget-id="<?php echo esc_attr( $widget_id ); ?>"
                        data-current-page="1"
                        data-total-pages="<?php echo esc_attr( $total_pages ); ?>"
                        data-per-page="<?php echo esc_attr( $per_page ); ?>"
                        data-total-items="<?php echo esc_attr( $total_items ); ?>"
                        type="button">
                    <?php echo esc_html( $button_text ); ?>
                </button>
            </div>
        <?php endif; ?>
</div>
