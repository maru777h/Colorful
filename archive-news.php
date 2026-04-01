<!-- NEWS一覧ページ -->

<?php get_header(); ?>

<main id="archive-news" class="archive-news">
  <section class="c-page-header c-background--page-top">
    <div class="l-container">
      <div class="c-page-header__content">
        <div class="c-page-header__block">
          <?php if (function_exists('bcn_display')) : ?>
            <nav class="c-breadcrumb">
              <?php bcn_display(); ?>
            </nav>
          <?php endif; ?>
          <h1 class="c-page-header__title">
            <span class="c-page-header__title-en">news</span>
            <span class="c-page-header__title-ja">お知らせ</span>
          </h1>
        </div>
        <p class="c-page-header__description">Acu-Reboot（アキュリブート）の営業に関する変更、キャンペーン、システムメンテナンスなど、お客様への重要なお知らせを掲載しています。ご予約、ご利用の前にご確認ください。</p>
      </div>
    </div>
  </section>



  <!-- 記事一覧 -->
  <section class="archive-news__articles c-background--primary-50">
    <div class="archive-news__inner">
      <div class="archive-news__wrapper">
        <div class="archive-news__articles-contents">
          <ul class="p-news-lists">

            <?php if (have_posts()): ?>
              <?php while (have_posts()): the_post(); ?>
                <li class="p-news-item">
                  <article class="p-news-card">
                    <a href="<?php the_permalink(); ?>" class="p-news-card__link">
                      <h2 class="p-news-card__title"><?php the_title(); ?></h2>
                      <div class="p-news-card__meta">
                        <time data="<?php echo get_the_date('c'); ?>" class="p-news-card__date c-blog-card__date"><?php echo get_the_date('Y.m.d'); ?></time>
                        <span class="p-news-card__category c-blog-card__label">
                          <?php
                          $terms = get_the_terms(get_the_ID(), 'news_category');
                          if ($terms && !is_wp_error($terms)) echo esc_html($terms[0]->name);
                          ?>
                        </span>
                      </div>
                      <p class="p-news-card__text c-blog-card__text"><?php echo esc_html(get_the_excerpt()); ?></p>
                    </a>
                  </article>
                </li>
              <?php endwhile; ?>
            <?php endif; ?>

          </ul>


          <!-- ページネーション -->
          <?php
          global $wp_query;
          $total_pages = $wp_query->max_num_pages;
          $current_page = max(1, get_query_var('paged'));

          if ($total_pages > 1) :
            // --- 1. 表示する数字の範囲を計算 ---
            if ($total_pages >= 6) {
              $is_over_6 = true;
              $range = 5; // 常に5つ表示
              $start = $current_page - 2;
              $end = $current_page + 2;

              // 範囲が1を下回らないように調整
              if ($start < 1) {
                $end += abs($start) + 1;
                $start = 1;
              }
              // 範囲が最大ページを超えないように調整
              if ($end > $total_pages) {
                $start -= ($end - $total_pages);
                $end = $total_pages;
              }
              $start = max(1, $start); // 最終防衛ライン
            } else {
              $is_over_6 = false; // 5ページ以下の時は矢印なし
              $start = 1;
              $end = $total_pages;
            }
          ?>

            <nav class="c-pagination u-ptb-pagination" aria-label="ページネーション">
              <ul class="c-pagination-list">

                <?php // --- 2. 最初へ(<<) & 前へ(<) : 6ページ以上かつ1ページ目以外の時 ---
                if ($is_over_6 && $current_page > 1) : ?>
                  <li class="c-pagination-item"><a class="c-pagination-link c-pagination-link--first" href="<?php echo get_pagenum_link(1); ?>" aria-label="最初へ"></a></li>
                  <li class="c-pagination-item"><a class="c-pagination-link c-pagination-link--prev" href="<?php echo get_pagenum_link($current_page - 1); ?>" aria-label="前へ"></a></li>
                <?php endif; ?>

                <?php // --- 3. 数字の部分 ---
                for ($i = $start; $i <= $end; $i++) : ?>
                  <li class="c-pagination-item">
                    <?php if ($current_page === $i) : ?>
                      <span class="c-pagination-link is-active"><?php echo $i; ?></span>
                    <?php else : ?>
                      <a class="c-pagination-link" href="<?php echo get_pagenum_link($i); ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                  </li>
                <?php endfor; ?>

                <?php // --- 4. 次へ(>) & 最後へ(>>) : 6ページ以上かつ最終ページ以外の時 ---
                if ($is_over_6 && $current_page < $total_pages) : ?>
                  <li class="c-pagination-item"><a class="c-pagination-link c-pagination-link--next" href="<?php echo get_pagenum_link($current_page + 1); ?>" aria-label="次へ"></a></li>
                  <li class="c-pagination-item"><a class="c-pagination-link c-pagination-link--last" href="<?php echo get_pagenum_link($total_pages); ?>" aria-label="最後へ"></a></li>
                <?php endif; ?>

              </ul>
            </nav>
          <?php endif; ?>
        </div>

        <!-- サイドバー -->
        <div class="c-sidebar">
          <div class="c-sidebar__wrap">

            <!-- おすすめ記事 -->
            <article class="c-sidebar__item">
              <h2 class="c-sidebar__title">おすすめ記事</h2>
              <ul class="c-sidebar__list">

                <!-- カスタム投稿タイプ 新着3件記事取得 -->
                <?php
                $newPost_args = array(
                  'post_type' => 'post',
                  'posts_per_page' => 3,
                  'orderby' => 'date', // 日付
                  'order' => 'DESC', // 新しいものから
                );
                $newPost_query = new WP_Query($newPost_args); //結果を #newPost_query へ
                ?>

                <?php if ($newPost_query->have_posts()) : ?>
                  <?php while ($newPost_query->have_posts()) : $newPost_query->the_post(); ?>
                    <li class="c-sidebar__item"><a href="<?php the_permalink(); ?>" class="c-sidebar__link"><?php the_title(); ?></a></li>

                  <?php endwhile; ?>
                  <?php wp_reset_postdata();  ?>
                <?php else : ?>
                  <p>現在、お知らせはありません。</p>
                <?php endif; ?>

              </ul>
            </article>

            <!-- 月別記事 -->
            <article class="c-sidebar__item">
              <h2 class="c-sidebar__title">月別記事</h2>
              <ul class="c-sidebar__list">
                <?php
                wp_get_archives(array(
                  'type'   => 'monthly',
                  'limit'  => 10,

                  'format' => 'html',
                ));
                ?>
              </ul>
            </article>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>
<?php get_footer(); ?>