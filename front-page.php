<?php get_header(); ?>
<!-- This empty div acts as the observer trigger -->

<div class="cover">
    <?php
        // 1) Star post
        $star_q = new WP_Query([
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
        'meta_key'       => '_is_featured_star',
        'meta_value'     => '1',
        ]);

        $star_id = $star_q->have_posts() ? $star_q->posts[0]->ID : 0;

        // Fallback: if no star is set, use newest Featured
        if (!$star_id) {
        $fallback_star = new WP_Query([
            'post_type'      => 'post',
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'meta_key'       => '_is_featured',
            'meta_value'     => '1',
        ]);
        $star_id = $fallback_star->have_posts() ? $fallback_star->posts[0]->ID : 0;
        }

        // 2) Other featured posts (3)
        $featured_q = new WP_Query([
        'post_type'      => 'post',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
        'meta_key'       => '_is_featured',
        'meta_value'     => '1',
        'post__not_in'   => $star_id ? [$star_id] : [],
        ]);

        // Helper: featured image fallback
        function fs_img($size = 'large', $fallback = 'https://placehold.co/700x350') {
        if (has_post_thumbnail()) {
            return get_the_post_thumbnail_url(get_the_ID(), $size);
        }
        return $fallback;
        }
    ?>

    <div class="post-wraper-grid">

        <?php if ($star_id): ?>
            <?php
            $post = get_post($star_id);
            setup_postdata($post);
            $img = fs_img('large', 'https://placehold.co/700x350');
            $excerpt = get_the_excerpt();
            if (!$excerpt) $excerpt = wp_trim_words(strip_shortcodes(get_the_content()), 22);
            ?>
            <div class="post post-1">
                <!-- <p class="author">Γράφτηκε από <?php //echo get_the_author(); ?></p> -->
                

                
                <!-- <img src="" alt="<?php echo esc_attr(get_the_title()); ?>"> -->
                <div class="post-img" style="background-image:url(<?php echo esc_url($img); ?>);">
                    <p class="posted"><?php echo get_the_date(); ?></p>
                </div>
                <h3><?php the_title(); ?></h3>
                <p><?php echo esc_html($excerpt); ?></p>
                <a href="<?php the_permalink(); ?>" class="post-read-more">Περισσότερα</a>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php endif; ?>

        <?php
            // Render posts 2,3,4
            $i = 2;
            if ($featured_q->have_posts()):
            while ($featured_q->have_posts()): $featured_q->the_post();
            $img = fs_img('thumbnail', 'https://placehold.co/180x180');
            $excerpt = get_the_excerpt();
            if (!$excerpt) $excerpt = wp_trim_words(strip_shortcodes(get_the_content()), 16);
        ?>
        <div class="post post-side post-<?php echo (int)$i; ?>">
         
            <div class="post-img" style="background-image:url(<?php echo esc_url($img); ?>);">
                 <p class="posted"><?php echo get_the_date(); ?></p>
            </div>

            <div class="post-content">
                <h3><?php the_title(); ?></h3>
                <p><?php echo esc_html($excerpt); ?></p>
                <a href="<?php the_permalink(); ?>" class="post-read-more">Περισσότερα</a>
            </div>
        </div>
        <?php
            $i++;
            endwhile;
            wp_reset_postdata();
             endif;
        ?>

    </div>

</div>
<div class="nav-trigger"></div>
<section class="featured-categories">
    <h2>Κατηγορίες</h2>
    <?php
    // Get up to 5 categories that have an image set (term meta key from earlier code)
        $cats = get_terms([
        'taxonomy'   => 'category',
        'hide_empty' => false,
        'number'     => 5,
        ]);

        // Keep only categories that have an image meta
        $featured_cats = get_terms([
            'taxonomy'   => 'category',
            'hide_empty' => false,
            'number'     => 5,
            'meta_query' => [
                [
                'key'     => MY_CAT_IMG_META_KEY, // e.g. 'category_image_id'
                'compare' => 'EXISTS',
                ],
            ],
        ]);
    ?>

    <div class="featured-categories__wraper">

        <?php for ($i = 0; $i < 5; $i++): ?>

        <?php
            $term   = $featured_cats[$i] ?? null;
            $img    = '';
            $link   = '#';
            $title  = 'Coming soon';

            if ($term) {
            $img_id = (int) get_term_meta($term->term_id, MY_CAT_IMG_META_KEY, true);
            $img    = $img_id ? wp_get_attachment_image_url($img_id, 'large') : '';
            $link   = get_term_link($term);
            $title  = $term->name;
            }

            // Build inline background style (with overlay gradient)
            $style = $img
            ? "background-image: url('" . esc_url($img) . "'); background-size: cover; background-position: center;"
            : "background: #222;"; // fallback when no image
        ?>

        <div class="category category-<?php echo (int)($i + 1); ?>" style="<?php echo esc_attr($style); ?>">

            <?php if ($term): ?>
            <a class="category__link" href="<?php echo esc_url($link); ?>">
                <span class="category__title"><?php echo esc_html($title); ?></span>
            </a>
            <?php else: ?>
            <span class="category__title"><?php echo esc_html($title); ?></span>
            <?php endif; ?>

        </div>

        <?php endfor; ?>

    </div>

</section>

<section class="latest-posts">
    <h2>Τελευταία Άρθρα</h2>
    <?php
        $latest_q = new WP_Query([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 4,
        'ignore_sticky_posts' => true,

        'meta_query' => [
            'relation' => 'AND',

            // Exclude featured
            [
            'relation' => 'OR',
            [
                'key'     => '_is_featured',
                'compare' => 'NOT EXISTS',
            ],
            [
                'key'     => '_is_featured',
                'value'   => '1',
                'compare' => '!=',
            ],
            ],

            // Exclude featured star
            [
            'relation' => 'OR',
            [
                'key'     => '_is_featured_star',
                'compare' => 'NOT EXISTS',
            ],
            [
                'key'     => '_is_featured_star',
                'value'   => '1',
                'compare' => '!=',
            ],
            ],
        ],
        ]);
    

        // Collect posts into an array so we can map them to slots 1..5
        $latest_posts = $latest_q->have_posts() ? $latest_q->posts : [];
    ?>

    <div class="latest-posts-wraper">

        <?php for ($i = 0; $i < 4; $i++): ?>
            <?php
            $p = $latest_posts[$i] ?? null;

            $title   = $p ? get_the_title($p) : 'Coming soon';
            $link    = $p ? get_permalink($p) : '#';

            if ($p) {
                $excerpt = get_the_excerpt($p);
                if (!$excerpt) {
                $excerpt = wp_trim_words(strip_shortcodes($p->post_content), 18);
                }

                $img_url = get_the_post_thumbnail_url($p, $i === 0 ? 'large' : 'medium');
                if (!$img_url) {
                $img_url = $i === 0 ? 'https://placehold.co/700x650' : 'https://placehold.co/300x200';
                }
            } else {
                $excerpt = '—';
                $img_url = $i === 0 ? 'https://placehold.co/700x650' : 'https://placehold.co/300x200';
            }
            ?>

            <div class="latest-post latest-post-<?php echo (int)($i + 1); ?>">
                <!-- <p class="author">Γράφτηκε από <?php //echo get_the_author(); ?></p> -->
                
                
                <div class="post-img" style="background-image:url(<?php echo esc_url($img_url); ?>);">
                    <p class="posted"><?php echo get_the_date(); ?></p>
                     <a href="<?php //echo esc_url($link); ?>">
                   
                    </a>
                </div>
               

                <div class="latest-post-content">
                
                        
                    <h3 class="latest-post-title">
                        <?php echo esc_html($title); ?>
                    </h3>

                    <p><?php echo esc_html($excerpt); ?></p>

                    <?php if ($p): ?>
                        <a href="<?php echo esc_url($link); ?>" class="post-read-more">Περισσότερα</a>
                    <?php endif; ?>
                </div>

                
            </div>

        <?php endfor; ?>

    </div>
    <a href="" class="view-all">Όλα τα Άρθρα</a>

    <?php wp_reset_postdata(); ?>
</section>

<section class="most-popular">
    <h2>Πιο δημοφιλή</h2>
    <?php
        $exclude_meta_query = [
        'relation' => 'AND',
        [
            'relation' => 'OR',
            ['key' => '_is_featured', 'compare' => 'NOT EXISTS'],
            ['key' => '_is_featured', 'value' => '1', 'compare' => '!='],
        ],
        [
            'relation' => 'OR',
            ['key' => '_is_featured_star', 'compare' => 'NOT EXISTS'],
            ['key' => '_is_featured_star', 'value' => '1', 'compare' => '!='],
        ],
        ];

        // 1) Popular by views (only posts that have _post_views meta)
        $popular_q = new WP_Query([
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 6,
        'ignore_sticky_posts' => true,
        'meta_key' => '_post_views',
        'orderby'  => 'meta_value_num',
        'order'    => 'DESC',
        'meta_query' => $exclude_meta_query,
        ]);

        $popular_posts = $popular_q->have_posts() ? $popular_q->posts : [];
        $selected_ids  = array_map(fn($p) => $p->ID, $popular_posts);

        // 2) Fallback: fill remaining slots with latest posts
        $remaining = 6 - count($popular_posts);

        if ($remaining > 0) {
        $latest_q = new WP_Query([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => $remaining,
            'ignore_sticky_posts' => true,
            'post__not_in'   => $selected_ids,
            'meta_query'     => $exclude_meta_query,
        ]);

        if ($latest_q->have_posts()) {
            $popular_posts = array_merge($popular_posts, $latest_q->posts);
        }
        }
    ?>

    <div class="most-popular-wraper">

    <?php for ($i = 0; $i < 6; $i++): ?>
        <?php
        $p = $popular_posts[$i] ?? null;

        if ($p) {
            $title   = get_the_title($p);
            $link    = get_permalink($p);
            $author  = get_the_author_meta('display_name', $p->post_author);
            $date    = get_the_date('M Y', $p);

            $excerpt = get_the_excerpt($p);
            if (!$excerpt) $excerpt = wp_trim_words(strip_shortcodes($p->post_content), 18);

            $img_url = get_the_post_thumbnail_url($p, 'thumbnail') ?: 'https://placehold.co/200x200';
        } else {
            $title = 'Coming soon';
            $link = '#';
            $author = '—';
            $date = '—';
            $excerpt = '';
            $img_url = 'https://placehold.co/200x200';
        }
        ?>

        <div class="most-popular-post">
            <!-- <p class="author">Γράφτηκε από <?php // echo esc_html($author); ?></p> -->
          
            <div class="post-img" style="background-image:url(<?php echo esc_url($img_url); ?>);">
                <p class="posted"><?php echo get_the_date(); ?></p>
            </div>
                

            <div class="most-popular-post-content">
                <h3><?php echo esc_html($title); ?></h3>
                <p><?php echo esc_html($excerpt); ?></p>
                <?php if ($p): ?>
                <a href="<?php echo esc_url($link); ?>" class="post-read-more">Περισσότερα</a>
                <?php endif; ?>
            </div>
        </div>

    <?php endfor; ?>
        
    </div>

    <?php wp_reset_postdata(); ?>
    <a href="" class="view-all">Όλα τα Άρθρα</a>

</section>
<?php get_footer(); ?>