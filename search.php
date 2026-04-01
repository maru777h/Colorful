<!-- blog一覧ページ -->

<?php get_header(); ?>

<main id="page-blog" class="page-blog">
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
            <span class="c-page-header__title-en">blog</span>
            <span class="c-page-header__title-ja">スタッフブログ</span>
          </h1>
        </div>
        <p class="c-page-header__description">Acu-Rebootのスタッフブログでは、PCワーク特有の不調の専門的なメカニズムや、忙しい仕事の合間にできる効率的なセルフケア方法、そしてスタッフの視点から見た健康情報をお届けします。</p>
      </div>
    </div>
  </section>


  <!-- 検索 -->
  <section class="p-page-blog__filter c-background--dot">
    <div class="p-page-blog__inner l-container l-container--narrow ">
      <div class="p-page-blog__filter-contents">
        <details class="p-page-blog__accordion" open>
          <summary class="p-page-blog__title">記事の絞り込み</summary>
          <div class="p-page-blog__accordion-wrap">
            <form action="<?php echo esc_url(home_url('/')); ?>" method="get" class="p-page-blog__form">


              <label for="search" class="p-page-blog__subtitle">キーワード：「<?php echo get_search_query(); ?>」の検索結果 <?php echo $wp_query->found_posts; ?>件</label>
              <div class="p-page-blog__search-box">
                <input class="p-page-blog__search" type="search" id="search" placeholder="ここにキーワードを入力" name="s">
                <button type="submit" class="p-page-blog__submit">検索</button>
              </div>
            </form>
            <div class="p-page-blog__categories">
              <label class="p-page-blog__subtitle">カテゴリー</label>
              <ul class="p-page-blog__categories-list">
                <li class="p-page-blog__category <?php if (!is_category()) echo 'is-active'; ?>">
                  <a href="<?php echo esc_url(get_post_type_archive_link('post')); ?>" class="p-page-blog__link">すべて</a>
                </li>

                <?php
                $cats = get_categories();
                if ($cats):
                  foreach ($cats as $cat):
                    $cat_link = get_category_link($cat->term_id);
                    $active_class = (is_category($cat->term_id)) ? 'is-active' : '';
                ?>
                    <li class="p-page-blog__category <?php echo $active_class; ?>">
                      <a href="<?php echo esc_url($cat_link); ?>" class="p-page-blog__link"><?php echo esc_html($cat->name); ?></a>
                    </li>
                <?php endforeach;
                endif; ?>
              </ul>
            </div>
          </div>
        </details>
      </div>
    </div>
  </section>

  <!-- 記事一覧 -->
  <section class="p-page-blog__articles u-ptb-l c-background--primary-50">
    <div class="p-page-blog__inner">
      <div class="p-page-blog__wrapper">

        <div class="p-page-blog__articles-contents">
          <ul class="p-page-blog__list">

            <!-- 記事取得 -->
            <?php if (have_posts()): ?>
              <?php while (have_posts()): the_post(); ?>

                <li class="p-page-blog__item">
                  <article class="p-page-blog__card c-archive-card">
                    <a href="<?php the_permalink(); ?>">
                      <div class="c-archive-card__item">
                        <div class="c-archive-card__image">
                          <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail(); ?>
                          <?php else : ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_noimg.png" alt="">
                          <?php endif; ?>
                        </div>
                        <h2 class="c-archive-card__title"><?php the_title(); ?></h2>
                        <div class="c-archive-card__body">
                          <div class="c-archive-card__info">
                            <time datetime="<?php echo get_the_date('c'); ?>" class="c-archive-card__date"><?php echo get_the_date('Y.m.d'); ?></time>
                            <span class="c-archive-card__label"> <?php $category = get_the_category();
                                                                  if ($category[0]): ?>
                                <?php echo $category[0]->cat_name; ?>
                              <?php endif; ?></span>
                          </div>
                          <p class="c-archive-card__text"><?php echo esc_html(get_the_excerpt()); ?></p>
                        </div>
                      </div>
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