<?php
/**
 * Dat Block Template.
 *
 * @param array $block The block settings and attributes.
 * @param string $content The block inner HTML (empty).
 * @param bool $is_preview True during AJAX preview.
 * @param (int|string) $post_id The post ID this block is saved to.
 */


// Create id attribute allowing for custom "anchor" value.
$id = 'mts-' . $block['id'];
if ( ! empty( $block['anchor'] ) ) {
	$id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block-hero';

if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}

if ( ! empty( $block['align'] ) ) {
	$class_name .= ' align' . $block['align'];
}

$news_post      = get_field( 'news_post' );
$highlight_post = get_field( 'highlight_post' );
$popular_post   = get_field( 'popular_post' );
$isNewPost      = get_field( 'new_post' );
$isSingleImage  = get_field( 'only_single_image' );
$singleImage    = get_field( 'single_image_hero' );

$class_name_single_image = $isSingleImage ? 'single-image' : '';

$inner_post_news = '';
if ($isNewPost) {
    $args = [
        'post_type'      => 'post',
        'posts_per_page' => 2,
        'orderby'        => 'date',
        'order'          => 'DESC'
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        $i = 0;
        while ($query->have_posts()) {
            $query->the_post();
            $id = get_the_ID();
            $title = get_the_title();
            $image_id = get_post_thumbnail_id( $id );
            $image = wp_get_attachment_image( $image_id, 'medium', '', [ 'class' => 'big-image' ] );
            $date     = get_the_date( 'l j, F', $id );
            $url      = get_permalink( $id );
            $desc     = get_the_excerpt( $id );
            $description = strlen( $desc ) > 300 ? substr( $desc, 0, 250 ) . ' ...' : $desc;
            $classPost  = ( $i === 0 ) ? 'active' : '';

            $inner_post_news .= <<<HTML
            <div id="inner{$i}" class="inner-post {$classPost}">
                {$image}
                <div class="mts-container">
                    <div class="column">
                        <div class="date-post-hero">{$date}</div>
                        <h1><a href="{$url}">{$title}</a></h1>
                        <p>{$description}</p>
                        <a href="{$url}" class="button">Baca Selengkapnya</a>
                    </div>
                    <div class="column">
                        <div class="small-post">
                            <img src="" alt="small-hero" width="260" height="136">
                            <h3></h3>
                        </div>
                    </div>
                </div>
            </div>
HTML;

            $i++;
        }
        wp_reset_postdata();
    }
} else {
    if ( $news_post ) {
        foreach ( $news_post as $key => $n_post ) {
            $image_id = get_post_thumbnail_id( $n_post->ID );
            $image    = wp_get_attachment_image( $image_id, 'medium', '', [ 'class' => 'big-image' ] );
            $title    = get_the_title( $n_post->ID );
            $date     = get_the_date( 'l j, F', $n_post->ID );
            $url      = get_permalink( $n_post->ID );
            $desc     = get_the_excerpt( $n_post->ID );
            $description = strlen( $desc ) > 300 ? substr( $desc, 0, 250 ) . ' ...' : $desc;
            
            $classPost  = ( $key == 0 ) ? 'active' : '';
            $inner_post_news .= <<<HTML
            <div id="inner{$key}" class="inner-post {$classPost}">
                {$image}
                <div class="mts-container">
                    <div class="column">
                        <div class="date-post-hero">{$date}</div>
                        <h1><a href="{$url}">{$title}</a></h1>
                        <p>{$description}</p>
                        <a href="{$url}" class="button">Baca Selengkapnya</a>
                    </div>
                    <div class="column">
                        <div class="small-post">
                            <img src="" alt="small-hero" width="260" height="136">
                            <h3></h3>
                        </div>
                    </div>
                </div>
            </div>
HTML;
        }
    }
}

$inner_post_highlight = '';
if ( $highlight_post ) {
    foreach ( $highlight_post as $key => $h_post ) {
        $image_id = get_post_thumbnail_id( $h_post->ID );
        $image    = wp_get_attachment_image( $image_id, 'medium', '', [ 'class' => 'big-image' ] );
        $title    = get_the_title( $h_post->ID );
        $date     = get_the_date( 'l j, F', $h_post->ID );
        $url      = get_permalink( $h_post->ID );
        $desc     = get_the_excerpt( $h_post->ID );
        $description = strlen( $desc ) > 300 ? substr( $desc, 0, 250 ) . ' ...' : $desc;
        
        $classPost  = ( $key == 0 ) ? 'active' : '';
        $inner_post_highlight .= <<<HTML
        <div id="inner{$key}" class="inner-post {$classPost}">
            {$image}
            <div class="mts-container">
                <div class="column">
                    <div class="date-post-hero">{$date}</div>
                    <h1><a href="{$url}">{$title}</a></h1>
                    <p>{$description}</p>
                    <a href="{$url}" class="button">Baca Selengkapnya</a>
                </div>
                <div class="column">
                    <div class="small-post">
                        <img src="" alt="small-hero" width="260" height="136">
                        <h3></h3>
                    </div>
                </div>
            </div>
        </div>
HTML;
    }
}

$inner_post_popular = '';
if ( $popular_post ) {
    foreach ( $popular_post as $key => $p_post ) {
        $image_id = get_post_thumbnail_id( $p_post->ID );
        $image    = wp_get_attachment_image( $image_id, 'medium', '', [ 'class' => 'big-image' ] );
        $title    = get_the_title( $p_post->ID );
        $date     = get_the_date( 'l j, F', $p_post->ID );
        $url      = get_permalink( $p_post->ID );
        $desc     = get_the_excerpt( $p_post->ID );
        $description = strlen( $desc ) > 300 ? substr( $desc, 0, 250 ) . ' ...' : $desc;
        
        $classPost  = ( $key == 0 ) ? 'active' : '';
        $inner_post_popular .= <<<HTML
        <div id="inner{$key}" class="inner-post {$classPost}">
            {$image}
            <div class="mts-container">
                <div class="column">
                    <div class="date-post-hero">{$date}</div>
                    <h1><a href="{$url}">{$title}</a></h1>
                    <p>{$description}</p>
                    <a href="{$url}" class="button">Baca Selengkapnya</a>
                </div>
                <div class="column">
                    <div class="small-post">
                        <img src="" alt="small-hero" width="260" height="136">
                        <h3></h3>
                    </div>
                </div>
            </div>
        </div>
HTML;
    }
}

$content_post = '';
if ( $inner_post_news && $inner_post_highlight && $inner_post_popular ) {
    $content_post .= <<<HTML
    <div id="news" class="item-hero-post active_post">{$inner_post_news}</div>
    <div id="highlight" class="item-hero-post">{$inner_post_highlight}</div>
    <div id="popular" class="item-hero-post">{$inner_post_popular}</div>

    <div class="plagination-hero">
        <div class="mts-container">
            <div class="row-plagination">
                <div class="column">
                    <div data-post="news" class="item-plagination active">01. News Artikel</div>
                    <div data-post="highlight" class="item-plagination">02. Highlight Artikel</div>
                    <div data-post="popular" class="item-plagination">03. Popular Artikel</div>
                </div>
                <div class="plagination-line"><span></span></div>
            </div>
        </div>
    </div>
HTML;
}

$content_single_image = '';
if ($isSingleImage) {
    $urlSingleImage = $singleImage['url'];
    $content_single_image .= <<<HTML
    <img src="{$urlSingleImage}" alt="hero-image" class="single-image-hero" />
HTML;
}

$content_hero = '';
if ($isSingleImage) {
    $content_hero .= $content_single_image;
} else {
    $content_hero .= $content_post;
}


/**
 * This variable as the HTML structure for the block hero view.
 * Section 'block-hero'.
 */
$view = <<<HTML
	<section id="section-{$id}" class="{$class_name} ${class_name_single_image}">
		<div class="hero-post">{$content_hero}</div>
	</section>
HTML;

// HTML structure printing.
echo $view;
