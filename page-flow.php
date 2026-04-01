<?php get_header(); ?>

<main id="page-flow" class="page-flow">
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
            <span class="c-page-header__title-en">flow</span>
            <span class="c-page-header__title-ja">ご利用の流れ</span>
          </h1>
        </div>
        <p class="c-page-header__description">Acu-Rebootは、多忙なITワーカーの皆様が、往復移動の時間や手間を一切かけることなく施術を受けられるよう、すべてのプロセスをオンライン完結と訪問の簡素化にこだわって設計しています。</p>
      </div>
    </div>
  </section>

  <!-- セクション：ご利用案内 -->
  <section class="p-page-flow-guide c-background--dot">
    <div class="l-container l-container--narrow">
      <div class="p-page-flow-guide__content">
        <h2 class="p-page-flow-guide__heading">ご利用案内</h2>
        <dl class="p-page-flow-guide__list">
          <div class="p-page-flow-guide__item">
            <dt class="p-page-flow-guide__term">出張可能エリア</dt>
            <dd class="p-page-flow-guide__description">東京23区全域（23区内は往診料無料）</dd>
          </div>
          <div class="p-page-flow-guide__item">
            <dt class="p-page-flow-guide__term">営業時間</dt>
            <dd class="p-page-flow-guide__description">9:00 〜 22:00（最終受付 20:30 ）</dd>
          </div>
          <div class="p-page-flow-guide__item">
            <dt class="p-page-flow-guide__term">定休日</dt>
            <dd class="p-page-flow-guide__description">火曜・水曜・臨時休業日あり</dd>
          </div>
          <div class="p-page-flow-guide__item">
            <dt class="p-page-flow-guide__term">お支払い方法</dt>
            <dd class="p-page-flow-guide__description">現金・クレジットカード（施術終了後に現地精算）</dd>
          </div>
          <div class="p-page-flow-guide__item">
            <dt class="p-page-flow-guide__term">所要スペース</dt>
            <dd class="p-page-flow-guide__description">1畳〜2畳程度のスペース（リビングや寝室など）</dd>
          </div>
        </dl>
      </div>
    </div>
  </section>

  <!-- セクション：ご利用の3ステップ -->
  <section class="p-page-flow-step c-background--primary-50 u-ptb-l js-scroll-section">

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
      <div class="p-page-flow-step__content">
        <h2 class="c-section-title">
          <span class="c-section-title__en">step</span>
          <span class="c-section-title__ja">ご利用の３ステップ</span>
        </h2>
        <!-- c-section-title -->
        <ul id="js-step-list" class="p-page-flow-step__list">
          <li class="p-page-flow-step__item js-step-item">
            <article class="p-page-flow-step__card js-step-card">
              <div class="p-page-flow-step__body">
                <div class="p-page-flow-step__heading">
                  <span class="p-page-flow-step__number">STEP ❶</span>
                  <h3 class="p-page-flow-step__title">オンライン予約</h3>
                </div>
                <p class="p-page-flow-step__text">PCまたはスマートフォンから、ご希望の日時とプランを選択してください。簡単な問診項目を入力いただければ、24時間いつでも予約可能です。予約確定メールにて、当日の流れの詳細をお送りします。</p>
              </div>
              <div class="p-page-flow-step__image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_flow-step01.jpg" alt="写真：スマートフォンを操作する様子">
              </div>
            </article>
          </li>
          <li class="p-page-flow-step__item js-step-item">
            <article class="p-page-flow-step__card js-step-card">
              <div class="p-page-flow-step__body">
                <div class="p-page-flow-step__heading">
                  <span class="p-page-flow-step__number">STEP ❷</span>
                  <h3 class="p-page-flow-step__title">ご自宅で迎える</h3>
                </div>
                <p class="p-page-flow-step__text">予約時間にスタッフがご自宅へお伺いします。施術に必要なものは全て持参しますので、お客様はご自宅で待つだけ。玄関先での簡単な確認後、施術場所（リビングなど）へご案内ください。</p>
              </div>
              <div class="p-page-flow-step__image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_flow-step02.jpg" alt="写真：家の玄関の様子">
              </div>
            </article>
          </li>
          <li class="p-page-flow-step__item js-step-item">
            <article class="p-page-flow-step__card js-step-card">
              <div class="p-page-flow-step__body">
                <div class="p-page-flow-step__heading">
                  <span class="p-page-flow-step__number">STEP ❸</span>
                  <h3 class="p-page-flow-step__title">施術・コンディショニング</h3>
                </div>
                <p class="p-page-flow-step__text">身体の状態に合わせたオーダーメイドの施術を実施。施術中はリラックスしていただけます。終了後には、ご自宅で継続できるセルフケアのアドバイスを含めたコンディショニングを行います。</p>
              </div>
              <div class="p-page-flow-step__image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_flow-step03.jpg" alt="写真：女性施術者と、うつ伏せで鍼の施術を受ける女性の様子">
              </div>
            </article>
          </li>
        </ul>
      </div>
    </div>
    <!-- l-container l-container--narrow -->
  </section>

  <!-- セクション：よくあるご質問 -->
  <section class="p-faq c-background--page-section u-ptb-l">
    <div class="l-container l-container--narrow">
      <div class="p-faq__content">
        <h2 class="c-section-title">
          <span class="c-section-title__en">faq</span>
          <span class="c-section-title__ja">よくあるご質問</span>
        </h2>
        <!-- c-section-title -->

        <dl class="p-faq__list">
          <div class="p-faq__item">
            <dt class="p-faq__term">準備するものはありますか？</dt>
            <dd class="p-faq__description">特にございません。施術用のベッドや必要な器具、タオル類は全てスタッフが持参します。お客様はリラックスできる服装でお待ちください。</dd>
          </div>
          <div class="p-faq__item">
            <dt class="p-faq__term">当日の予約やキャンセルについて教えてください。</dt>
            <dd class="p-faq__description">当日の空き状況により予約可能です。オンライン予約サイトにて空き枠をご確認ください。キャンセルの場合は、前日までにご連絡をお願いいたします。</dd>
          </div>
          <div class="p-faq__item">
            <dt class="p-faq__term">スタッフの性別について</dt>
            <dd class="p-faq__description">Acu-Rebootの施術スタッフは、全員女性です。 ご自宅訪問への不安を最大限に取り除くため、プライバシーと清潔感を徹底していますのでご安心ください。</dd>
          </div>
          <div class="p-faq__item">
            <dt class="p-faq__term">領収書は発行してもらえますか</dt>
            <dd class="p-faq__description">はい、発行可能です。確定申告時の医療費控除の対象となる場合もございますので、必要な際はお申し付けください。</dd>
          </div>
        </dl>

      </div>
      <!-- p-faq__content -->
    </div>
  </section>

</main>

<?php get_footer(); ?>