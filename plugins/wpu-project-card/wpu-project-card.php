<?php
/**
 * Plugin Name: WPU Kartu Project
 * Description: Block kartu project dengan judul, deskripsi, badge tech stack, dan link Demo/Repo.
 * Version: 1.0.0
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: Sandhika Galih
 * Author URI: https://github.com/sandhikagalih
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wpu-project-card
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
    wp_register_script( 'wpu-project-card-editor', plugins_url( 'editor.js', __FILE__ ), array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ), filemtime( __DIR__ . '/editor.js' ), true );
    wp_register_style( 'wpu-project-card', plugins_url( 'style.css', __FILE__ ), array(), filemtime( __DIR__ . '/style.css' ) );
    register_block_type( 'wpu/project-card', array(
        'api_version' => 3,
        'title' => 'Kartu Project',
        'description' => 'Kartu project dengan badge tech stack dan tautan Demo/Repo.',
        'category' => 'widgets',
        'icon' => 'portfolio',
        'editor_script' => 'wpu-project-card-editor',
        'style' => 'wpu-project-card',
        'supports' => array( 'html' => false ),
        'attributes' => array(
            'title' => array( 'type' => 'string', 'default' => '' ),
            'description' => array( 'type' => 'string', 'default' => '' ),
            'techStack' => array( 'type' => 'array', 'default' => array(), 'items' => array( 'type' => 'string' ) ),
            'demoUrl' => array( 'type' => 'string', 'default' => '' ),
            'repoUrl' => array( 'type' => 'string', 'default' => '' ),
            'label' => array( 'type' => 'string', 'default' => 'PROJECT' ),
        ),
        'render_callback' => 'wpu_project_card_render',
    ) );
} );

function wpu_project_card_render( $attributes ) {
    $a = wp_parse_args( $attributes, array( 'title' => '', 'description' => '', 'techStack' => array(), 'demoUrl' => '', 'repoUrl' => '', 'label' => 'PROJECT' ) );
    $links = array();
    foreach ( array( 'demoUrl' => 'Demo', 'repoUrl' => 'Repo' ) as $key => $text ) {
        $url = esc_url( $a[ $key ], array( 'http', 'https' ) );
        if ( '' !== $url ) {
            $links[] = '<div class="wp-block-button is-style-outline btn-github"><a class="wp-block-button__link wp-element-button" href="' . $url . '" aria-label="' . esc_attr( $text . ': ' . $a['title'] ) . '">' . esc_html( $text ) . '</a></div>';
        }
    }
    ob_start();
    ?>
    <article <?php echo get_block_wrapper_attributes( array( 'class' => 'schematic-card hover-lift' ) ); ?>>
        <?php if ( '' !== trim( $a['label'] ) ) : ?><p class="card-index"><?php echo esc_html( $a['label'] ); ?></p><?php endif; ?>
        <?php if ( '' !== trim( $a['title'] ) ) : ?><h3 class="wp-block-heading"><?php echo esc_html( $a['title'] ); ?></h3><?php endif; ?>
        <?php if ( '' !== trim( $a['description'] ) ) : ?><p class="has-muted-text-color has-text-color"><?php echo esc_html( $a['description'] ); ?></p><?php endif; ?>
        <?php if ( ! empty( $a['techStack'] ) ) : ?>
            <p class="project-tags" aria-label="Tech stack">
                <?php foreach ( $a['techStack'] as $tech ) : if ( ! is_string( $tech ) || '' === trim( $tech ) ) { continue; } ?>
                    <span class="tag"><?php echo esc_html( trim( $tech ) ); ?></span>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>
        <?php if ( $links ) : ?><div class="wp-block-buttons project-links cta-bottom is-layout-flex"><?php echo implode( '', $links ); ?></div><?php endif; ?>
    </article>
    <?php
    return ob_get_clean();
}
