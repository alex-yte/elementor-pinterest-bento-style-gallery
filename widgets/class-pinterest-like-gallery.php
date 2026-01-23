<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) exit;

class PLG_Pinterest_Like_Gallery extends Widget_Base {

    public function get_name() {
        return 'PLG_gallery';
    }

    public function get_title() {
        return 'Pinterest Like Gallery';
    }

    public function get_icon() {
        return 'eicon-play';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    public function get_script_depends() {
        return [ 'elementor-pinterest-like-gallery' ];
    }

    public function get_style_depends() {
        return [ 'elementor-pinterest-like-gallery' ];
    }

    protected function register_controls() {

        //Content Tab
        $this->start_controls_section(
            'content',
            [
                'label' => 'Галерея',
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'section_format',
            [
                'label' => 'Формат секции',
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'pinterest' => 'Pinterest',
                    'bento' => 'Bento',
                ],
                'default' => 'pinterest',
            ]
        );
        // Repeater
        $this->add_control(
            'list',
            [
                'label' => esc_html__( 'Repeater List', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'list_image',
                        'label' => esc_html__( 'Image', 'textdomain' ),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                            'url' => \Elementor\Utils::get_placeholder_image_src(),
                        ],
                    ],
                    [
                        'name' => 'list_title',
                        'label' => esc_html__( 'Title', 'textdomain' ),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => esc_html__( 'List Title' , 'textdomain' ),
                        'show_label' => false,
                    ],
                    [
                        'name' => 'format',
                        'label' => esc_html__( 'Format', 'textdomain' ),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'options' => [
                            'pinterest' => 'Pinterest',
                            'bento' => 'Bento',
                        ],
                        'default' => 'bento',
                    ],
                    [
                        'name' => 'image_aspect_ratio',
                        'label' => 'Соотношение сторон изображения',
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'options' => [
                            '21/9' => '21:9',
                            '16/9' => '16:9',
                            '4/3'  => '4:3',
                            '1/1'  => '1:1',
                            '9/21' => '9:21',
                            '9/16' => '9:16',
                            '3/4'  => '3:4',
                            'custom' => 'Custom',
                        ],
                        'condition' => [
                            'format' => 'pinterest',
                        ],
                    ],
                    [
                        'name' => 'custom_aspect_ratio',
                        'label' => 'Кастомное соотношение сторон',
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => '1/1',
                        'description' => 'Введите соотношение сторон в формате "ширина/высота", например: "3/2", "16/9", "1/1" и т.д.',
                        'condition' => [
                            'format' => 'pinterest',
                            'image_aspect_ratio' => 'custom',
                        ],
                    ],
                    [
                        'name' => 'item_size',
                        'label' => 'Размер изображения',
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'options' => [
                            'regular' => 'Regular',
                            'tall' => 'Tall',
                            'big'  => 'Big'
                        ],
                        'condition' => [
                            'format' => 'bento',
                        ],
                    ],
                    [
                        'name' => 'image_position',
                        'label' => 'Позиция изображения',
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'center center',
                        'description' => 'Например: "top center", "center center", "bottom right", "50% 50%" и т.д.',
                    ]
                ],
                'default' => [
                    [
                        'list_title' => esc_html__( 'Item #1', 'textdomain' ),
                        'list_image' => \Elementor\Utils::get_placeholder_image_src(),
                    ]
                ],
                'title_field' => '{{{ list_title }}}',
            ]
        );

        $this->end_controls_section();

        //Settings Tab
        $this->start_controls_section(
            'settings',
            [
                'label' => 'Настройки' ,
                'tab' => Controls_Manager::TAB_SETTINGS,
            ]
        );
        $this->add_control(
            'paginagion',
            [
                'label' => 'Включить пагинацию',
                'type' => Controls_Manager::SWITCHER,
                'label_on' => 'Да',
                'label_off' => 'Нет',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
        $this->add_control(
            'per_page',
            [
                'label' => 'Количество элементов на странице',
                'type' => Controls_Manager::NUMBER,
                'default' => 5,
                'min' => 1,
                'step' => 1,
                'condition' => [
                    'paginagion' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'columns',
            [
                'label' => 'Количество колонок',
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                ],
                'default' => '3',
            ]
        );


        $this->end_controls_section();

        //Style Tab
        $this->start_controls_section(
            'Text_style',
            [
                'label' => 'Text style' ,
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
			'text_color',
			[
				'label' => esc_html__( 'Text Color', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .masonry-item > span' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .bento-item > span' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
				// 'selector' => '{{WRAPPER}} .masonry-item > span',
                'selectors' => [
                    '{{WRAPPER}} .masonry-item > span',
                    '{{WRAPPER}} .bento-item > span',
                ],
			]
		);

        $this->add_group_control(
            \Elementor\Group_Control_Flex_Container::get_type(),
            [
                'name' => 'text_flexbox',
                'label' => 'Flex Settings',
                'fields_options' => [
                    'direction' => [
                        'default' => 'row',
                        'selectors' => [
                            '{{WRAPPER}} .masonry-item > span' => 'flex-direction: {{VALUE}};',
                            '{{WRAPPER}} .bento-item > span' => 'flex-direction: {{VALUE}};',
                        ],
                    ],
                    'justify_content' => [
                        'default' => 'center',
                        'selectors' => [
                            '{{WRAPPER}} .masonry-item > span' => 'justify-content: {{VALUE}};',
                            '{{WRAPPER}} .bento-item > span' => 'justify-content: {{VALUE}};',
                        ]
                    ],
                    'align_items' => [
                        'default' => 'center',
                        'selectors' => [
                            '{{WRAPPER}} .masonry-item > span' => 'align-items: {{VALUE}};',
                            '{{WRAPPER}} .bento-item > span' => 'align-items: {{VALUE}};',
                        ]
                    ],
                ],
            ]
        );

        $this->add_control(
            'text_padding',
            [
                'label' => 'Padding',
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .bento-item > span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .masonry-item > span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        //Style Tab - Background
        $this->start_controls_section(
            'Background_style',
            [
                'label' => 'Background style' ,
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
			[
				'name' => 'background',
				'types' => [ 'classic', 'gradient'],
				'selector' => '{{WRAPPER}} .masonry-item > span, {{WRAPPER}} .bento-item > span',
                // 'selectors' => [
                //     '{{WRAPPER}} .masonry-item > span' => ' background-color: {{VALUE}};',
                //     '{{WRAPPER}} .bento-item > span' => ' background-color: {{VALUE}};',
                // ],
			]
        );
        $this->end_controls_section();
        //Style Tab - Border
        $this->start_controls_section(
            'Border_style',
            [
                'label' => 'Border' ,
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'border',
                'label' => 'Рамка карточки',
				'selector' => '{{WRAPPER}} .masonry-item',
                'separator' => 'before',
                'fields_options' => [
                    'border' => [
                        'default' => 'solid',
                    ],
                    'width' => [
                        'default' => [
                            'top' => '0',
                            'right' => '0',
                            'bottom' => '0',
                            'left' => '0',
                        ],
                    ],
                    'color' => [
                        'default' => '#dddddd',
                    ]
                ]
			]
		);
        //border radius
        $this->add_control(
            'border_radius',
            [
                'label' => 'Радиус границ карточки',
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .masonry-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
                    '{{WRAPPER}} .bento-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}; overflow: hidden;',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'Show-more-button_style',
            [
                'label' => 'Кнопка "Показать еще"' ,
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'button_text',
            [
                'label' => 'Текст кнопки',
                'type' => Controls_Manager::TEXT,
                'default' => 'Показать еще',
            ]
        );
        $this->add_control(
            'button_text_color',
            [
                'label' => 'Цвет текста кнопки',
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .plg-load-more-btn' => 'color: {{VALUE}};',
                ],
            ]
        );
        //Рамка кнопки
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'selector' => '{{WRAPPER}} .plg-load-more-btn',
            ]
        );
        $this->add_control(
            'button_border_radius',
            [
                'label' => 'Радиус границ кнопки',
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .plg-load-more-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'button_background',
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .plg-load-more-btn',
            ]
        );


        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['list'] ) ) {
            return;
        }

        $all_items = $settings['list'];
        $columns = $settings['columns'] ?? '3';
        $enable_pagination = $settings['paginagion'] === 'yes';
        $per_page = $enable_pagination ? (int) $settings['per_page'] : count( $all_items );
        $section_format = $settings['section_format'] ?? 'pinterest';
        $button_text = $settings['button_text'] ?? 'Показать еще';
        $size_class = $settings['item_size'] ?? 'regular';
        $aspect_ratio = $settings['aspect_ratio'] ?? '1:1';

        $widget_id = 'plg-' . $this->get_id();

        echo '<style>
            #' . esc_html( $widget_id ) . ' {
                --plg-columns: ' . esc_html( $columns ) . ';
            }
        </style>';

        // Готовим переменные для передачи в шаблон
        $total_items = count( $all_items );
        $total_pages = ceil( $total_items / $per_page );

        // $template_args = array(
        //     'widget_id'      => $widget_id,
        //     'all_items'      => $all_items,
        //     'columns'        => $columns,
        //     'per_page'       => $per_page,
        //     'total_items'    => $total_items,
        //     'total_pages'    => $total_pages,
        //     'button_text'    => $button_text,
        //     'size_class'     => $size_class,
        //     'aspect_ratio'   => $aspect_ratio,
        // );

        // Определяем какой шаблон использовать
        $template_name = $this->get_template_name( $section_format, $enable_pagination );
        $template_path = plugin_dir_path( __DIR__ ) . 'templates/' . $template_name . '.php';

        if ( file_exists( $template_path ) ) {
            // extract( $template_args );
            include $template_path;
        }
    }

    /**
     * Определяет имя шаблона на основе формата и пагинации
     */
    private function get_template_name( $format, $pagination ) {
        if ( 'bento' === $format ) {
            return $pagination ? 'bento-pagination' : 'bento-no-pagination';
        }
        // По умолчанию Pinterest
        return $pagination ? 'pinterest-pagination' : 'pinterest-no-pagination';
    }
}
