<?php
/* Template Name: page-contact-thanks.php */
?>

<!-- //////////////////////////////////////
//  お問い合わせ完了ページ：page-contact-thanks.php
//     メインscss：_p-contact-thanks.scss
////////////////////////////////////// -->
<?php get_header(); ?>

<main id="page-contact-thanks" class="page-contact-thanks">
    <section class="c-page-header c-background--page-top">
        <div class="l-container">
            <div class="c-page-header__content">
                <div class="c-page-header__block">
                    <?php if (function_exists('bcn_display')) : ?>
                        <nav class="c-breadcrumb">
                            <?php bcn_display(); ?>
                        </nav>
                    <?php endif; ?>
                    <!-- <h1 class="c-page-header__title">
                        <span class="c-page-header__title-en">price</span>
                        <span class="c-page-header__title-ja">サービス料金</span>
                    </h1> -->
                </div>
                <!-- <p class="c-page-header__description">Acu-Rebootは、移動時間をゼロにすることで、施術そのものに価値を集中させたシンプルな料金体系です。多忙なITワーカーの皆様が、最も効率的に最高のメンテナンスを受けられるよう設計しています。</p> -->
            </div>
        </div>
    </section>
    <!-- c-page-header -->

    <!-- セクション：お問い合わせ完了 -->
    <section class="p-footer-contact-thanks-notes">
        <p class="p-footer-contact-thanks-text">
            お問い合わせフォームを<br class="u-hidden-pc">送信いたしました。<br>
            ありがとうございます。
        </p>
        <div class="l-container l-container--narrow">
            <div class="p-footer-contact-thanks-notes__content">
                <h2 class="p-footer-contact-thanks-notes__heading">重要なご確認事項</h2>
                <ul class="p-footer-contact-thanks-notes__list">
                    <li class="p-footer-contact-thanks-notes__item">ご入力いただいたメールアドレス宛に、お問い合わせ内容の自動返信メールを送信いたしました。</li>
                    <li class="p-footer-contact-thanks-notes__item">自動返信メールが届かない場合、迷惑メールフォルダに入っている可能性や、ご入力いただいたメールアドレスに誤りがある可能性がございます。お手数ですが、ご確認をお願いいたします。</li>
                    <li class="p-footer-contact-thanks-notes__item">自動返信メールが見当たらない場合は、大変恐れ入りますが、再度フォームから送信いただくか、お急ぎの場合はLINEにてご連絡ください。</li>
                </ul>
            </div>
        </div>
        <div class="p-footer-contact-thanks-button">
            <a href="" class="c-button c-button--normal">TOPページに戻る</a>
        </div>
    </section>

</main>



<?php get_footer(); ?>