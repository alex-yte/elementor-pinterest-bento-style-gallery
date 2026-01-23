<?php
/**
 * Шаблон: Pinterest с пагинацией
 */

if ( ! defined( 'ABSPATH' ) ) exit;

?>

<div class="<?php echo esc_attr( $widget_id ); ?>-wrapper">
    <div class="masonry-container"
         id="<?php echo esc_attr( $widget_id ); ?>"
         data-columns="<?php echo esc_attr( $columns ); ?>"
         data-widget-id="<?php echo esc_attr( $widget_id ); ?>"
         data-layout="pinterest">

        <?php foreach ( $all_items as $index => $item ) :
            $display = ( $index < $per_page ) ? 'inline-block' : 'none';
            $aspect_ratio = isset( $item['image_aspect_ratio'] ) && $item['image_aspect_ratio'] !== 'custom' ? $item['image_aspect_ratio'] : $item['custom_aspect_ratio'];
        ?>
            <div class="masonry-item" data-item-index="<?php echo esc_attr( $index ); ?>" style="display: <?php echo esc_attr( $display ); ?>;">
                <img
                    src="<?php echo esc_url( $item['list_image']['url'] ); ?>"
                    alt="<?php echo esc_attr( $item['list_title'] ); ?>"
                    style="aspect-ratio: <?php echo esc_attr( $aspect_ratio ); ?>;object-fit: cover; object-position: <?php echo esc_attr( $item['image_position'] ); ?>;"
                />
                <span><?php echo esc_html( $item['list_title'] ); ?></span>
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
