<!-- サイドバー -->
<aside class="c-sidebar">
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
</aside>