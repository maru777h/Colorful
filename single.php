<?php get_header(); ?>

<main>
  <div class="p-single c-background--page-top">
    <article class="p-entry">

      <?php if (have_posts()) : ?>
        <?php while (have_posts()) : ?>
          <?php the_post(); ?>
          <div class="p-entry__header l-container">
            <?php if (function_exists('bcn_display')) : ?>
              <!-- breadcrumb -->
              <div class="c-breadcrumb">
                <?php bcn_display(); ?>
              </div><!-- /breadcrumb -->
            <?php endif; ?>
            <div class="p-entry__header-content">
              <div class="p-entry__header-body">
                <h1 class="p-entry__title"><?php the_title(); ?></h1>
                <div class="p-entry__meta">
                  <time datetime="<?php the_time('c') ?>" class="p-entry__published"><?php the_time('Y.m.d'); ?></time>

                  <!-- もし、通常投稿ならカテゴリーの配列を取得 -->
                  <?php if (get_post_type() === 'post') : ?>
                    <?php $terms = get_the_category(); ?>
                    <!-- もし、カスタム投稿タイプ「news」ならカスタムタクソノミー「news_category」のターム配列を取得 -->
                  <?php elseif (get_post_type() === 'news') : ?>
                    <?php $terms = get_the_terms(get_the_ID(), 'news_category'); ?>
                  <?php endif; ?>

                  <!-- カテゴリー/タームが空またはエラーのときは、何も出力しない -->
                  <?php if (!empty($terms) && !is_wp_error($terms)) : ?>
                    <div class="p-entry__category">
                      <a href="<?php echo esc_url(get_term_link($terms[0])); ?>"><?php echo esc_html($terms[0]->name); ?></a>
                    </div>
                    <!-- p-entry__category -->
                  <?php endif; ?>
                </div>
              </div>
              <div class="p-entry__thumbnail">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail(); ?>
                <?php else : ?>
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_noimg.png" alt="">
                <?php endif; ?>
              </div>
              <!-- p-entry__thumbnail -->
            </div>
          </div>
          <!-- p-entry__header -->
          <div class="p-entry__body">
            <div class="p-entry__main">
              <div class="p-entry-content">
                <div class="l-container l-container--single">
                  <div class="p-entry-content__inner">
                    <?php the_content(); ?>
                    <?php
                    // 改ページを有効にする
                    wp_link_pages(
                      array(
                        'before' => '<nav class="entry-links">',
                        'after' => '</nav>',
                        'link_before' => '',
                        'link_after' => '',
                        'next_or_number' => 'number',
                        'separator' => '',
                      )
                    );
                    ?>
                  <?php endwhile; ?>
                <?php else : ?>
                  <p>記事がありません。</p>
                <?php endif; ?>
                  </div>
                </div>
              </div>
              <!-- p-entry-content -->
              <div class="p-entry-pager l-container l-container--single">
                <?php
                $prev_post = get_previous_post();
                $next_post = get_next_post();
                ?>
                <div class="p-entry-pager__links">
                  <?php if ($prev_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="p-entry-pager__prev">前の記事</a>
                  <?php endif; ?>
                  <?php if ($next_post) : ?>
                    <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="p-entry-pager__next">次の記事</a>
                  <?php endif; ?>
                </div>
                <a href="<?php echo esc_url(get_post_type_archive_link(get_post_type())); ?>" class="p-entry-pager__archive c-button c-button--normal">お知らせ一覧に戻る</a>
              </div>
              <!-- p-entry-pager -->
            </div>
            <div class="p-entry__side">
              <?php get_sidebar('single'); ?>
            </div>
          </div>
          <!-- p-entry__body -->
  </div>
  <!-- p-entry__main -->
  </article>
  </div>
  <!-- p-single -->
</main>

<?php get_footer(); ?>