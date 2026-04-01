<?php if (!is_page('contact-thanks')) : ?>
    <div class="p-footer-cta">
        <div class="p-footer-cta-box">
            <p class="p-footer-cta-box__text">仕事のパフォーマンスを支える<br class="u-hidden-pc"><span>身体のコンディショニング</span>を、<br>
                自宅で始めませんか。</p>
            <div class="p-footer-cta-box__button">
                <a href="#" class="c-button c-button--primary p-footer-cta-box__button-link">オンライン予約はこちら</a>
            </div>
        </div>
    </div>

    <section id="contact" class="p-footer-contact c-background--page-section c-background--reverse u-ptb-l">
        <div class="l-container">
            <h2 class="c-section-title">
                <span class="c-section-title__en">CONTACT</span>
                <span class="c-section-title__ja">お問い合わせ</span>
            </h2>
            <div class="p-footer-contact-flex">
                <div class="p-footer-contact-flex-content">
                    <h3 class="p-footer-contact-flex-content__title1">お気軽にご質問・ご相談ください。</h3>
                    <p class="p-footer-contact-flex-content__text1">Acu-Reboot（アキュリブート）に興味をもっていただき、誠にありがとうございます。<br>
                        お問い合わせ内容を確認後、原則3営業日以内に担当者よりご連絡いたします。</p>
                    <h3 class="p-footer-contact-flex-content__title2">公式LINEからのお問い合わせ</h3>
                    <p class="p-footer-contact-flex-content__text2">弊社の公式アカウントを友だち追加していただき、お気軽にメッセージしてください。</p>
                    <div class="p-footer-contact-flex-content__button">
                        <a href="" class="c-button c-button--normal p-footer-contact-flex-content__button-link">公式LINEから問い合わせる</a>
                    </div>
                </div>
                <!-- p-footer-contact-flex-content -->
                <div class="p-footer-contact-flex-form">
                    <!-- entry-contact -->
                    <div class="p_entry-content-contact">
                        <?php echo do_shortcode('[contact-form-7 id="a16ad9c" title="お問い合わせ"]'); ?>
                    </div>
                    <!-- /entry-contact -->
                </div>
                <!-- p-footer-contact-flex-form -->
            </div>
            <!-- p-footer-contact-flex -->
        </div>
        <!-- l-container -->
    </section>
    <!-- p-footer-contact -->
<?php endif; ?>

<!-- </main> -->

<!-- footer -->
<footer id="footer" class="p-footer">
    <div class="p-footer__inner">
        <div class="p-footer__contents">
            <div class="p-footer__content">
                <div class="p-footer__logo">
                    <a href="#">
                        <img
                            src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-logo@2x.png"
                            alt="Acu-Reboot"
                            width="200"
                            height="58" />
                    </a>
                </div>
                <div class="p-footer__info">
                    <p class="p-footer__info-item">運営会社名：株式会社Acu-Reboot</p>
                    <p class="p-footer__info-item">事務所所在地：東京都台東区</p>
                    <p class="p-footer__info-item">営業時間：7:00〜20:00</p>
                    <p class="p-footer__info-item">電話番号：03-XXXX-XXXX（仮）</p>
                    <p class="p-footer__info-item">出張可能エリア：東京23区</p>
                </div>
            </div>
            <div class="p-footer__menu">
                <nav class="p-footer__menu-group">
                    <ul>
                        <li class="p-footer__list">
                            <a href="<?php echo get_permalink(get_page_by_path('about')); ?>" class="p-footer__list-item <?php if (is_page('about')) : ?>is-current<?php endif; ?>">鍼灸とは</a>
                        </li>
                        <li class="p-footer__list">
                            <a href="<?php echo get_permalink(get_page_by_path('flow')); ?>" class="p-footer__list-item <?php if (is_page('flow')) : ?>is-current<?php endif; ?>">ご利用の流れ</a>
                        </li>
                        <li class="p-footer__list">
                            <a href="<?php echo get_permalink(get_page_by_path('price')); ?>" class="p-footer__list-item <?php if (is_page('price')) : ?>is-current<?php endif; ?>">サービス料金</a>
                        </li>
                        <li class="p-footer__list">
                            <a href="<?php echo get_post_type_archive_link('post'); ?>" class="p-footer__list-item <?php if (is_home()) : ?>is-current<?php endif; ?>">スタッフブログ</a>
                        </li>
                    </ul>
                    <ul>
                        <li class="p-footer__list">
                            <a href="#privacy" class="p-footer__list-item">プライバシーポリシー</a>
                        </li>
                        <li class="p-footer__list">
                            <a href="#" class="p-footer__list-item">特定商取引法に基づく表記</a>
                        </li>
                        <li class="p-footer__list">
                            <a href="#" class="p-footer__list-item">サイトマップ</a>
                        </li>
                    </ul>
                </nav>
                <div class="p-footer__buttons">
                    <a href="#contact" class="c-button c-button--accent">お問い合わせ</a>
                    <a href="#" class="c-button c-button--primary">オンライン予約</a>
                </div>
            </div>
        </div>
    </div>
    <div class="p-footer__copyright">
        <small class="p-footer__copyright-text">Copyright2026<span>Acu-Reboot</span></small>
    </div>
</footer><!-- /footer -->


<?php wp_footer(); ?>
</body>

</html>