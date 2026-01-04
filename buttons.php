<?php
/**
 * Plugin Name: Custom Share Buttons for Elementor
 * Description: Elementor Share Buttons widget clone with support for TikTok, WhatsApp, Threads, X (Twitter), Pinterest, Telegram, Email, Print and more.
 * Version:     1.0.2
 * Author:      Salman Rahman
 * Author URI:  https://github.com/salman-rahman-01
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Ensure Font Awesome is loaded for everyone (Logged in or Out)
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'custom-share-fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );
}, 99 );

add_action( 'elementor/widgets/register', function( $widgets_manager ) {

    class Custom_Share_Buttons extends \Elementor\Widget_Base {

        public function get_name() {
            return 'custom_share_buttons';
        }

        public function get_title() {
            return 'Share Buttons (Custom)';
        }

        public function get_icon() {
            return 'eicon-share';
        }

        public function get_categories() {
            return [ 'general' ];
        }

        protected function register_controls() {

            $this->start_controls_section(
                'content_section',
                [
                    'label' => 'Share Buttons',
                ]
            );

            $repeater = new \Elementor\Repeater();

            $repeater->add_control(
                'network',
                [
                    'label' => 'Network',
                    'type' => \Elementor\Controls_Manager::SELECT,
                    'default' => 'facebook',
                    'options' => [
                        'facebook'  => 'Facebook',
                        'instagram' => 'Instagram',
                        'linkedin'  => 'LinkedIn',
                        'tiktok'    => 'TikTok',
                        'whatsapp'  => 'WhatsApp',
                        'twitter'   => 'X (Twitter)',
                    ],
                ]
            );

            $this->add_control(
                'buttons',
                [
                    'type'        => \Elementor\Controls_Manager::REPEATER,
                    'fields'      => $repeater->get_controls(),
                    'default'     => [
                        [ 'network' => 'linkedin' ],
                        [ 'network' => 'instagram' ],
                        [ 'network' => 'facebook' ],
                        [ 'network' => 'tiktok' ],
                        [ 'network' => 'whatsapp' ],
                        [ 'network' => 'twitter' ],
                    ],
                    'title_field' => '{{{ network }}}',
                ]
            );

            $this->end_controls_section();
        }

        protected function render() {
            $settings = $this->get_settings_for_display();

            $share_url   = rawurlencode( get_permalink() ?: home_url() );
            $share_title = rawurlencode( get_the_title() ?: get_bloginfo( 'name' ) );

            $networks = [
                'linkedin' => [
                    'url'   => "https://www.linkedin.com/sharing/share-offsite/?url={$share_url}",
                    'icon'  => 'fab fa-linkedin-in',
                    'label' => 'LinkedIn',
                    'bg'    => '#C09172',
                ],
                'instagram' => [
                    'url'   => "https://www.instagram.com/",
                    'icon'  => 'fab fa-instagram',
                    'label' => 'Instagram',
                    'bg'    => '#C09172',
                ],
                'facebook' => [
                    'url'   => "https://www.facebook.com/sharer/sharer.php?u={$share_url}",
                    'icon'  => 'fab fa-facebook-f',
                    'label' => 'Facebook',
                    'bg'    => '#C09172',
                ],
                'tiktok' => [
                    'url'   => "https://www.tiktok.com/share?url={$share_url}",
                    'icon'  => 'fab fa-tiktok',
                    'label' => 'TikTok',
                    'bg'    => '#C09172',
                ],
                'whatsapp' => [
                    'url'   => "https://api.whatsapp.com/send?text={$share_title}%20{$share_url}",
                    'icon'  => 'fab fa-whatsapp',
                    'label' => 'WhatsApp',
                    'bg'    => '#C09172',
                ],
                'twitter' => [
                    'url'   => "https://x.com/intent/tweet?url={$share_url}&text={$share_title}",
                    'icon'  => 'fab fa-x-twitter',
                    'label' => 'X (Twitter)',
                    'bg'    => '#C09172',
                ],
            ];
            ?>

            <div class="custom-share-buttons" style="display:flex;gap:10px;flex-wrap:wrap;">
                <?php foreach ( $settings['buttons'] as $item ) :
                    if ( ! isset( $networks[ $item['network'] ] ) ) {
                        continue;
                    }
                    $net = $networks[ $item['network'] ];
                ?>
                    <a href="<?php echo esc_url( $net['url'] ); ?>"
                       target="_blank"
                       rel="nofollow noopener"
                       aria-label="Share on <?php echo esc_attr( $net['label'] ); ?>"
                       style="display:flex;align-items:center;justify-content:center;
                              width:40px;height:40px;
                              background:<?php echo esc_attr( $net['bg'] ); ?>;
                              color:#fff;border-radius:50%;text-decoration:none;">
                        <i class="<?php echo esc_attr( $net['icon'] ); ?>" style="font-size:18px;"></i>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php
        }
    }

    $widgets_manager->register( new Custom_Share_Buttons() );

} );