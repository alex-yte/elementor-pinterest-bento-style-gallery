<?php

/**
 * Шаблон: Pinterest без пагинации
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// if ( is_array( $args ) ) {
//     extract( $args );
// }
?>

<div class="masonry-container"
     id="<?php echo esc_attr( $widget_id ); ?>"
     data-columns="<?php echo esc_attr( $columns ); ?>"
     data-layout="pinterest">

    <?php foreach ( $all_items as $item ) :
        $aspect_ratio = isset( $item['image_aspect_ratio'] ) ? $item['image_aspect_ratio'] : '16/9';
    ?>
        <div class="masonry-item">
            <img
                src="<?php echo esc_url( $item['list_image']['url'] ); ?>"
                alt="<?php echo esc_attr( $item['list_title'] ); ?>"
                style="aspect-ratio: <?php echo esc_attr( $aspect_ratio ); ?>;object-fit: cover;"
            />
            <span><?php echo esc_html( $item['list_title'] ); ?></span>
        </div>
    <?php endforeach; ?>
</div>
