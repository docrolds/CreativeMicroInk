<?php
/**
 * The main template file
 *
 * @package CreativeMicroInk
 */

get_header(); ?>

    <main id="primary" class="site-main">
        <?php
        // Fallback for classic theme compatibility
        if (have_posts()) : ?>
                <div class="container">
                    <?php while (have_posts()) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <header class="entry-header">
                                <?php
                                if (is_singular()) :
                                    the_title('<h1 class="entry-title">', '</h1>');
                                else :
                                    the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>');
                                endif;
                                ?>
                            </header>

                            <div class="entry-content">
                                <?php
                                if (is_singular()) {
                                    the_content();
                                } else {
                                    the_excerpt();
                                }
                                
                                wp_link_pages(array(
                                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'creativemicroink'),
                                    'after'  => '</div>',
                                ));
                                ?>
                            </div>

                            <?php if (!is_singular()) : ?>
                                <footer class="entry-footer">
                                    <a href="<?php the_permalink(); ?>" class="btn btn-secondary">
                                        <?php esc_html_e('Read More', 'creativemicroink'); ?>
                                    </a>
                                </footer>
                            <?php endif; ?>
                        </article>
                    <?php endwhile; ?>

                    <?php
                    // Pagination
                    the_posts_pagination(array(
                        'prev_text' => esc_html__('Previous', 'creativemicroink'),
                        'next_text' => esc_html__('Next', 'creativemicroink'),
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                <div class="container">
                    <section class="no-results not-found">
                        <header class="page-header">
                            <h1 class="page-title"><?php esc_html_e('Nothing here', 'creativemicroink'); ?></h1>
                        </header>

                        <div class="page-content">
                            <?php if (is_home() && current_user_can('publish_posts')) : ?>
                                <p><?php
                                    printf(
                                        wp_kses(
                                            __('Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'creativemicroink'),
                                            array('a' => array('href' => array()))
                                        ),
                                        esc_url(admin_url('post-new.php'))
                                    );
                                ?></p>
                            <?php elseif (is_search()) : ?>
                                <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'creativemicroink'); ?></p>
                                <?php get_search_form(); ?>
                            <?php else : ?>
                                <p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'creativemicroink'); ?></p>
                                <?php get_search_form(); ?>
                            <?php endif; ?>
                        </div>
                    </section>
                </div>
            <?php endif; ?>
    </main>

<?php get_footer(); ?>