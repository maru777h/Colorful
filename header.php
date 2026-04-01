<!DOCTYPE html>
<html lang="ja" prefix="og: http://ogp.me/ns#">

<head>

	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="format-detection" content="telephone=no">

	<title>Colorful</title>
	<!-- <meta name="description" content=""> -->
	<!-- <link rel="icon" href="<?php //echo get_template_directory_uri(); 
								?>/img/favicon.png">  設定画面より-->

	<meta property="og:title" content="Colorful">
	<meta property="og:type" content="website">
	<meta property="og:url" content="https://example.com/">
	<meta property="og:image" content="https://example.com/img/ogp.png">
	<meta property="og:site_name" content="Colorful">
	<meta property="og:description" content="">
	<meta name="twitter:card" content="summary_large_image">
	<link rel="icon" href="./img/icon-home.png">

	<!-- functions.phpのwp_enqueue_scriptsを動かす処理 -->
	<?php wp_head(); ?>

	<script src="https://cdn.jsdelivr.net/npm/sine-waves@0.0.2/sine-waves.min.js"></script>

</head>

<body>

	<header id="js-header" class="p-header">
		<!-- <div class="p-header__inner"> -->
		<div class="p-header__content">
			<h1 class="p-header__logo">
				<a href="<?php echo home_url('/'); ?>" id="js-logo" class="">
					<img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo_header.png" alt="からふる Colorful">
				</a>
			</h1>
			<div id="js-drawer" class="p-header__drawer">
				<div class="p-header__drawer-inner">
					<nav class="p-header-nav">
						<ul class="p-header-nav__list">
							<!-- <li class="p-header-nav__item">
									<a
										href="<?php echo home_url('/'); ?>"
										class="p-header-nav__link  <?php if (is_front_page()) : ?>is-current<?php endif; ?>">
										TOP
									</a>
								</li> -->
							<li class="p-header-nav__item">
								<a
									href="<?php echo get_permalink(get_page_by_path('about')); ?>"
									class="p-header-nav__link <?php if (is_page('about')) : ?>is-current<?php endif; ?>">
									初めての方へ
								</a>
							</li>
							<li class="p-header-nav__item">
								<a
									href="<?php echo get_permalink(get_page_by_path('flow')); ?>"
									class="p-header-nav__link <?php if (is_page('flow')) : ?>is-current<?php endif; ?>">
									からふるについて
								</a>
							</li>
							<li class="p-header-nav__item">
								<a
									href="<?php echo get_permalink(get_page_by_path('price')); ?>"
									class="p-header-nav__link <?php if (is_page('price')) : ?>is-current<?php endif; ?>">
									定例会の概要
								</a>
							</li>
							<li class="p-header-nav__item">
								<a
									href="<?php echo get_permalink(get_page_by_path('price')); ?>"
									class="p-header-nav__link <?php if (is_page('price')) : ?>is-current<?php endif; ?>">
									ブログ
								</a>
							</li>
							<!-- <li class="p-header-nav__item has-children">
								<button class="p-header-nav__button js-dropdown">ブログ</button>
								<ul class="p-header-nav__sub-list js-dropdown-sub-list">
									<li class="p-header-nav__sub-item">
										<a
											href="<?php echo get_post_type_archive_link('news'); ?>"
											class="p-header-nav__sub-link <?php if (is_post_type_archive('news') || is_singular('news') || is_tax('news_category')) : ?>is-current<?php endif; ?>">
											お知らせ
										</a>
									</li>
									<li class="p-header-nav__sub-item">
										<a
											href="<?php echo get_post_type_archive_link('post'); ?>"
											class="p-header-nav__sub-link <?php if (is_home() || is_singular('post') || is_category() || is_tag() || is_date()) : ?>is-current<?php endif; ?>">
											スタッフブログ
										</a>
									</li>
								</ul>
							</li>
							<li class="p-drawer-nav__item has-children">
								<button class="p-drawer-nav__button js-accordion">最新情報</button>
								<ul class="p-drawer-nav__sub-list js-accordion-sub-list">
									<li class="p-drawer-nav__sub-item">
										<a href="<?php echo get_post_type_archive_link('news'); ?>" class="p-drawer-nav__sub-link <?php if (is_post_type_archive('news') || is_singular('news') || is_tax('news_category')) : ?>is-current<?php endif; ?>">お知らせ</a>
									</li>
									<li class="p-drawer-nav__sub-item">
										<a
											href="<?php echo get_post_type_archive_link('post'); ?>"
											class="p-drawer-nav__sub-link <?php if (is_home() || is_singular('post') || is_category() || is_tag() || is_date()) : ?>is-current<?php endif; ?>">
											スタッフブログ
										</a>
									</li>
								</ul>
							</li> -->
						</ul>
					</nav>
					<div class="p-header__buttons">
						<a href="#contact" class="c-button c-button--green">お問い合わせ<span class="c-button--arrow c-button--arrow-green"></span></a>
						<a href="#" class="c-button c-button--yellow">オンライン予約<span class="c-button--arrow c-button--arrow-yellow"></span></a>
					</div>
				</div>
			</div>
		</div>
		<!-- p-header__content -->

		<!-- バーガーボタン -->
		<button id="js-header-toggle" class="c-header-toggle p-header__toggle">
			<span class="c-header-toggle__open"></span>
			<span class="c-header-toggle__open"></span>
			<span class="c-header-toggle__open"></span>

			<span class="c-header-toggle__close"></span>
			<span class="c-header-toggle__close"></span>
		</button>
		<!-- </div> -->
		<!-- p-header__inner -->
		<div id="js-header-overlay" class="p-header__overlay"></div>
	</header>