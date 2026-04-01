<?php get_header(); ?>

<main id="page-about" class="page-about">
  <section class="c-page-header c-background--page-top">
    <div class="l-container">
      <div class="c-page-header__content">
        <div class="c-page-header__block">
          <nav class="c-breadcrumb">
            <?php bcn_display(); ?>
          </nav>
          <h1 class="c-page-header__title">
            <span class="c-page-header__title-en">about</span>
            <span class="c-page-header__title-ja">Acu-Rebootの鍼灸とは？</span>
          </h1>
        </div>
        <!-- <p class="c-page-header__description"></p> -->
      </div>
    </div>
  </section>

  <!-- セクション：コンセプト -->
  <section class="p-about-concept">
    <div class="p-about-concept__content">
      <div class="p-about-concept__image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_about-concept.jpg" alt="写真：女性施術者と、座って施術を受ける女性の様子">
      </div>
      <div class="p-about-concept__body">
        <h2 class="p-about-concept__heading">
          一時的な疲労回復だけでなく、<br>
          仕事のパフォーマンス維持を目指し、<br>
          不調が起こりにくい身体づくりをサポート
        </h2>
        <p class="p-about-concept__description">鍼灸は「痛そう」「熱そう」「古い」といったイメージを持たれがちですが、Acu-Rebootの施術は、長時間のPC作業によって引き起こされる筋肉の緊張や自律神経の不調に対し、専門的な知見に基づいたアプローチを行います。私たちはこれを「働く身体のコンディショニング」と捉えています。</p>
      </div>
    </div>
  </section>

  <!-- セクション：鍼灸の3つの作用 -->
  <section class="p-page-about-mechanism c-background--primary-50 u-ptb-l js-scroll-section">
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
      <div class="p-page-about-mechanism__content">
        <h2 class="c-section-title">
          <span class="c-section-title__en">mechanism</span>
          <span class="c-section-title__ja">鍼灸の3つの作用</span>
        </h2>
        <!-- c-section-title -->
        <ul id="js-step-list" class="p-page-about-mechanism__list">
          <li class="p-page-about-mechanism__item js-step-item">
            <article class="p-page-about-mechanism__card js-step-card">
              <div class="p-page-about-mechanism__body">
                <div class="p-page-about-mechanism__heading">
                  <span class="p-page-about-mechanism__number">01</span>
                  <h3 class="p-page-about-mechanism__title">筋膜・深層筋への刺激</h3>
                </div>
                <p class="p-page-about-mechanism__text">表面的なもみほぐしでは届きにくい、長時間のPC姿勢などで凝り固まった深部の筋肉やポイントへ微細な刺激を与えます。物理的な刺激によって、頑固な肩まわりや頭痛に伴う重だるい感覚を和らげ、身体本来の健やかな状態を目指します。</p>
              </div>
              <div class="p-page-about-mechanism__image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_about-mechanism01.jpg" alt="写真：女性施術者と、うつ伏せで施術を受ける女性の様子">
              </div>
            </article>
          </li>
          <li class="p-page-about-mechanism__item js-step-item">
            <article class="p-page-about-mechanism__card js-step-card">
              <div class="p-page-about-mechanism__body">
                <div class="p-page-about-mechanism__heading">
                  <span class="p-page-about-mechanism__number">02</span>
                  <h3 class="p-page-about-mechanism__title">自律神経への作用</h3>
                </div>
                <p class="p-page-about-mechanism__text">多忙な日々やプレッシャーは、身体のスイッチの切り替えを難しくさせることがあります。鍼の心地よい刺激は、リラックスタイムを司る神経系に働きかけ、心身のゆとりをサポートします。「常に緊張している状態」から解き放たれ、質の高い休息時間へと導きます。</p>
              </div>
              <div class="p-page-about-mechanism__image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_about-mechanism02.jpg" alt="写真：仰向けでリラックスする女性の様子">
              </div>
            </article>
          </li>
          <li class="p-page-about-mechanism__item js-step-item">
            <article class="p-page-about-mechanism__card js-step-card">
              <div class="p-page-about-mechanism__body">
                <div class="p-page-about-mechanism__heading">
                  <span class="p-page-about-mechanism__number">03</span>
                  <h3 class="p-page-about-mechanism__title">局所の血液循環の促進</h3>
                </div>
                <p class="p-page-about-mechanism__text">鍼を介した刺激により、対象部位のめぐりを促します。重だるさの原因となる滞りにアプローチし、スッキリとした軽やかな感覚を維持します。デスクワークによる眼精疲労や身体の冷えに対し、内側からコンディションを整えるお手伝いをいたします。</p>
              </div>
              <div class="p-page-about-mechanism__image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_about-mechanism03.jpg" alt="写真：デスクの前で伸びをする女性の様子">
              </div>
            </article>
          </li>
        </ul>
      </div>
    </div>
    <!-- l-container l-container--narrow -->
  </section>

  <!-- セクション：Acu-Rebootの施術の特徴 -->
  <section class="p-page-about-method c-background--page-section u-ptb-l">
    <div class="l-container l-container--narrow">
      <div class="p-page-about-method__content">
        <h2 class="c-section-title">
          <span class="c-section-title__en">method</span>
          <span class="c-section-title__ja">Acu-Rebootの施術の特徴</span>
        </h2>
        <!-- c-section-title -->

        <ul class="p-page-about-method__list">
          <li class="p-method-item">
            <h3 class="p-method-item__heading">1. 鍼の太さ・衛生管理について</h3>
            <ul class="p-method-detail-list">
              <li class="p-method-detail-list__item">
                <div class="p-method-detail-list__image">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_about-method01.png" alt="写真：指に乗せた鍼の様子">
                </div>
                <div class="p-method-detail-list__body">
                  <h4 class="p-method-detail-list__heading">髪の毛よりも細い鍼を使用</h4>
                  <p class="p-method-detail-list__description">当院で使用する鍼は、わずか直径0.12mm〜0.18mm程度。髪の毛（約0.1mm）とほとんど変わらない極細の鍼を採用しています。注射針とは異なり、先端が丸みを帯びた設計のため、ほとんど痛みを感じさせない優しい刺激が特徴です。</p>
                </div>
              </li>
              <li class="p-method-detail-list__item">
                <div class="p-method-detail-list__image">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_about-method02.png" alt="写真：トレーに乗せた個包装の鍼の様子">
                </div>
                <div class="p-method-detail-list__body">
                  <h4 class="p-method-detail-list__heading">使い捨て（ディスポーザブル）鍼の徹底</h4>
                  <p class="p-method-detail-list__description">衛生面での不安をゼロにするため、使用する鍼はすべて一回限りの使い捨てタイプです。国内メーカー製の滅菌済み個包装を施術直前に開封し、安全・清潔な環境を徹底しています。</p>
                </div>
              </li>
              <li class="p-method-detail-list__item">
                <div class="p-method-detail-list__image">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img_about-method03.png" alt="写真：お灸の温かさのイメージ">
                </div>
                <div class="p-method-detail-list__body">
                  <h4 class="p-method-detail-list__heading">心地よい温感のお灸</h4>
                  <p class="p-method-detail-list__description">熱さや痕が残る心配の少ない、じんわりとした温かさが持続するお灸を使用します。リラックスを促すと同時に、PC作業で冷えがちな手足や腰のコンディションをやわらかく整えます。</p>
                </div>
              </li>
            </ul>
          </li>
          <li class="p-method-item">
            <h3 class="p-method-item__heading">2. 元エンジニアの視点による原因特定</h3>
            <p class="p-method-item__description">元エンジニアとしての知見を活かし、業務内容やデバイス環境、作業時の姿勢から、身体への負荷を詳細にヒアリングします。「なぜそこに不調が起きているのか」をシステム的に分析し、一人ひとりのライフスタイルに最適化したオーダーメイドの施術プランを作成します。</p>
          </li>
          <li class="p-method-item">
            <h3 class="p-method-item__heading">3. セルフケアのアドバイス</h3>
            <p class="p-method-item__description">施術の効果をより長く維持いただくため、ご自宅やオフィスで簡単にできるストレッチや姿勢のコツをアドバイスします。不調が起こりにくい環境づくりを、日常のルーティンに組み込みやすい形でご提案いたします。</p>
          </li>
        </ul>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>