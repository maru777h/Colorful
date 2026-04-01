<?php get_header(); ?>

<main id="page-price" class="page-price">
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
            <span class="c-page-header__title-en">price</span>
            <span class="c-page-header__title-ja">サービス料金</span>
          </h1>
        </div>
        <p class="c-page-header__description">Acu-Rebootは、移動時間をゼロにすることで、施術そのものに価値を集中させたシンプルな料金体系です。多忙なITワーカーの皆様が、最も効率的に最高のメンテナンスを受けられるよう設計しています。</p>
      </div>
    </div>
  </section>

  <!-- 料金に関する特記事項のセクション -->
  <section class="p-page-price-notes c-background--dot">
    <div class="l-container l-container--narrow">
      <div class="p-page-price-notes__content">
        <h2 class="p-page-price-notes__heading">料金に関する特記事項</h2>
        <ul class="p-page-price-notes__list">
          <li class="p-page-price-notes__item">表示価格は全て税込みです。</li>
          <li class="p-page-price-notes__item">東京23区への出張費は、施術料金に含まれていますので、追加の交通費は原則発生いたしません。</li>
          <li class="p-page-price-notes__item">お支払い方法は、現金・クレジットカードがご利用いただけます。施術終了後に現地でお支払いをお願いいたします。</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- プラン詳細のセクション -->
  <section class="p-page-price-plans c-background--primary-50 u-ptb-l js-scroll-section">

    <!-- スクロールライン -->
    <div class="l-scroll-bg l-scroll-bg--left">
      <!-- pc -->
      <div class="l-scroll-line__pc">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="1440"
          height="522"
          viewBox="0 0 1440 522"
          fill="none">
          <path
            d="M0 0.539734C0 0.539734 167.401 260.54 720 260.54C1272.6 260.54 1440 520.54 1440 520.54"
            stroke="#1F8C8A"
            stroke-width="2" />
        </svg>
      </div>
      <!-- sp -->
      <div class="l-scroll-line__sp">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          width="390"
          height="275"
          viewBox="0 0 390 275"
          fill="none">
          <path
            d="M0 0.313599C0 0.313599 45.3377 137.314 195 137.314C344.662 137.314 390 274.314 390 274.314"
            stroke="#1F8C8A"
            stroke-width="2" />
        </svg>
      </div>
    </div>


    <div class="l-container l-container--narrow">
      <div class="p-page-price-plans__content">
        <h2 class="c-section-title">
          <span class="c-section-title__en">plan</span>
          <span class="c-section-title__ja">プラン詳細</span>
        </h2>
        <!-- c-section-title -->
        <ul class="p-page-price-plans__list">

          <?php
          $blog_query = new WP_Query(
            array(
              'post_type' => 'plan',
              'orderby' => 'date',
              'order'   => 'ASC',
              'tax_query'      => [
                [
                  'taxonomy' => 'plan-now',
                  'field'    => 'slug',
                  'terms'    => ['plan-now-detail'],
                ],
              ]
            )
          );
          ?>
          <?php if ($blog_query->have_posts()) : ?>
            <?php while ($blog_query->have_posts()) : ?>
              <?php $blog_query->the_post(); ?>

              <li class="p-page-price-plans__item">
                <article class="p-plan-card">
                  <div class="p-plan-card__main">
                    <div class="p-plan-card__summary">
                      <div class="p-plan-card__header">
                        <div class="p-plan-card__meta">
                          <span class="p-plan-card__tag"><?php the_field('plan_label'); ?></span>
                          <p class="p-plan-card__time">
                            <span class="p-plan-card__time-label">時間：</span>
                            <span class="p-plan-card__time-value"><?php the_field('plan_time'); ?></span>
                          </p>
                        </div>
                        <hgroup class="p-plan-card__heading">
                          <p class="p-plan-card__subtitle"><?php the_field('plan_subtitle'); ?></p>
                          <h3 class="p-plan-card__title"><?php the_field('plan_title'); ?></h3>
                        </hgroup>
                      </div>
                      <p class="p-plan-card__price">
                        <span class="p-plan-card__price-label">施術料金</span>
                        <span class="p-plan-card__value">
                          <span class="p-plan-card__amount"><?php echo number_format(get_field('plan_price')); ?></span>
                          <span class="p-plan-card__unit"><?php the_field('plan_unit'); ?></span>
                        </span>
                      </p>
                    </div>
                    <!-- p-plan-card__summary -->
                    <div class="p-plan-card__image">
                      <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail(); ?>
                      <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_noimg.png" alt="">
                      <?php endif; ?>
                    </div>
                  </div>
                  <!-- p-plan-card__main -->
                  <div class="p-plan-card__details">
                    <p class="p-plan-card__description"><?php echo nl2br(get_field('plan_description')); ?></p>
                    <div class="p-plan-card__target">
                      <h4 class="p-plan-card__target-title">こんなあなたにおすすめ！</h4>
                      <p class="p-plan-card__target-text"><?php the_field('plan_recommend'); ?></p>
                    </div>
                  </div>
                </article>
              </li>

            <?php endwhile; ?>
          <?php endif; ?>
          <?php wp_reset_postdata(); ?>

        </ul>
      </div>
    </div>
    <!-- l-container l-container--narrow -->
  </section>

  <!-- オプションサービスのセクション -->
  <section class="p-page-price-options c-background--page-section u-ptb-l">
    <div class="l-container l-container--narrow">
      <div class="p-page-price-options__content">
        <h2 class="c-section-title">
          <span class="c-section-title__en">option</span>
          <span class="c-section-title__ja">オプションサービス</span>
        </h2>
        <!-- c-section-title -->

        <p class="p-page-price-options__lead">さらに深いリラックスとコンディショニングのために、以下のオプションサービスをご用意しております。</p>
        <ul class="p-page-price-options__list">
          <li class="p-option-item">
            <h3 class="p-option-item__heading">延長オプション（15分）：1,980円</h3>
            <p class="p-option-item__description">特に疲れが溜まっている部位の集中的なケアや、ストレッチ指導に時間をかけたい場合にご利用ください。</p>
          </li>
          <li class="p-option-item">
            <h3 class="p-option-item__heading">アロマオイルケア（10分）：1,500円</h3>
            <p class="p-option-item__description">鍼灸と合わせて、アロマオイルによるリラックス効果をプラス。症状やお好みに合わせて、アロマの種類を選べます。</p>
          </li>
        </ul>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>