<?php

/////////////////////////////////////////////////////////////////////////
// WordPressに準備されている特定の機能をテーマで使えるようにするための関数
// (用意されてるけどスイッチがオフになってる機能をオンにするための関数)
/////////////////////////////////////////////////////////////////////////
function my_setup()
{
  add_theme_support('post-thumbnails'); //アイキャッチ画像
  add_theme_support('automatic-feed-links'); //RSSフィールド
  add_theme_support('title-tag'); //description
  add_theme_support('html5', array('comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script')); //WordPressで出力するタグをHTML５形式に

  add_post_type_support('page', 'excerpt'); //固有ページの「抜粋」を追加
}
add_action("after_setup_theme", "my_setup");

/////////////////////////////////////////////////////////////////////////
// CSSとJavaScriptを読み込む設定：依存関係を整理しながら、設定できる
/////////////////////////////////////////////////////////////////////////
function my_script_init()
{

  //CSSを読み込むための記述
  wp_enqueue_style("font-awesome", "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css", array(), "5.8.2", "all");

  // SwiperのCSSを読み込む
  wp_enqueue_style(
    'swiper-css',
    'https://unpkg.com/swiper@8/swiper-bundle.min.css',
    array(),
    '8.0.0',
    'all'
  );

  // SwiperのJSを読み込む（フッターで読み込む設定）
  wp_enqueue_script(
    'swiper-js',
    'https://unpkg.com/swiper@8/swiper-bundle.min.js',
    array(),
    false,
    true
  );

  //filemtime：CSSはキャッシュをためてしまう→CSSが更新された時に、見栄えを反映するように設定
  wp_enqueue_style("my", get_template_directory_uri() . "/assets/css/style.css", array(), filemtime(get_theme_file_path('/assets/css/style.css')), "all");


  //  GSAP
  wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), '3.12.2', true);
  //  GSAP-scroll-trigger
  wp_enqueue_script('gsap-scroll-trigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array('gsap'), '3.12.2', true);



  //jQueryは標準で読み込んでくれている
  wp_enqueue_script("my", get_template_directory_uri() . "/assets/js/script.js", array("jquery"), filemtime(get_theme_file_path('/assets/js/script.js')), true);
}
//WPが用意しているタイミングで動かす
add_action("wp_enqueue_scripts", "my_script_init");

/////////////////////////////////////////////////////////////////////////
// ウィジェットの有効化
//  register_sidebarはいくつも設定することができる
/////////////////////////////////////////////////////////////////////////
function my_widget_init()
{
  register_sidebar(
    array(
      'name' => 'サイドバー',
      'id' => 'sidebar',
      'before_widget' => '<div id="%1$s" class="widget %2$s">',
      'after_widget' => '</div>',
      'before_title' => '<div class="c-widget-title">',
      'after_title' => '</div>'
    )
  );
}
add_action('widgets_init', 'my_widget_init');

/////////////////////////////////////////////////////////////////////////
// メニューを有効にするための記述
/////////////////////////////////////////////////////////////////////////

function my_menu_init()
{
  register_nav_menus(
    array(
      'global' => 'ヘッダーメニュー',
      'drawer' => 'ドロワーメニュー',
      'footer' => 'フッターメニュー'
    )
  );
}
//initのタイミングで呼び出す
add_action('init', 'my_menu_init');


/////////////////////////////////////////////////////////////////////////
//  アーカイブタイトル書き換え
//    add_filterで'get_the_archive_title'の内容を、
//    my_archive_titleという関数で書き換え
/////////////////////////////////////////////////////////////////////////

function my_archive_title($title)
{

  if (is_category()) { // カテゴリーアーカイブの場合
    $title = single_cat_title('', false); //”カテゴリー：”を削除
  } elseif (is_tag()) { // タグアーカイブの場合
    $title = single_tag_title('', false);
  } elseif (is_post_type_archive()) { // 投稿タイプのアーカイブの場合
    $title = post_type_archive_title('', false);
  } elseif (is_tax()) { // タームアーカイブの場合
    $title = single_term_title('', false);
  } elseif (is_author()) { // 作者アーカイブの場合
    $title = get_the_author();
  } elseif (is_date()) { // 日付アーカイブの場合
    $title = '';
    if (get_query_var('year')) {
      $title .= get_query_var('year') . '年';
    }
    if (get_query_var('monthnum')) {
      $title .= get_query_var('monthnum') . '月';
    }
    if (get_query_var('day')) {
      $title .= get_query_var('day') . '日';
    }
  }
  return $title;
};
add_filter('get_the_archive_title', 'my_archive_title');

/////////////////////////////////////////////////////////////////////////
//  カテゴリー取得
//    true:aタグ付き。false：カテゴリー名のみ
/////////////////////////////////////////////////////////////////////////
function my_the_post_category($anchor = true)
{
  $category = get_the_category();

  if ($category[0]) {
    if ($anchor) {
      echo "<a href=" . get_category_link($category[0]->term_id) . ">" . $category[0]->cat_name . '</a>';
    } else {
      echo $category[0]->cat_name;
    }
  }
}


/////////////////////////////////////////////////////////////////////////
//  タグ取得
/////////////////////////////////////////////////////////////////////////
function my_the_tags()
{
  $post_tags = get_the_tags();

  echo '<div class="entry-tag-items">
      <div class="entry-tag-head">タグ</div>';

  //  echo '<pre>'; 
  //  var_dump($post_tags);
  //  echo '</pre>'; 

  if ($post_tags) {
    foreach ($post_tags as $tag):
      echo '<div class="entry-tag-item"><a href="' . get_tag_link($tag->term_id)  . '">' . $tag->name . "</a></div>";
    endforeach;
  }

  echo "</div>";
}

/////////////////////////////////////////////////////////////////////////
//  検索結果から固定ページを除外する
/////////////////////////////////////////////////////////////////////////
function my_posts_search($search, $wp_query)
{

  // 検索結果ページ・メインクエリ・管理画面以外の3つの条件が揃った場合
  if ($wp_query->is_search() && $wp_query->is_main_query() && !is_admin()) {

    // 検索結果を投稿タイプに絞る
    $search .= " AND post_type = 'post' ";

    return $search;
  }

  return $search;
}
add_filter('posts_search', 'my_posts_search', 10, 2);

/////////////////////////////////////////////////////////////////////////
//  Contact Form 7
//     pタグやbrタグを自動挿入させない
/////////////////////////////////////////////////////////////////////////
add_filter('wpcf7_autop_or_not', '__return_false');

/////////////////////////////////////////////////////////////////////////
//  ショートコードの作成
/////////////////////////////////////////////////////////////////////////

//ボタン
function my_shortcode($attrs, $content = '')
{
  return '<div class="entry-btn"><a class="btn" href="' . $attrs['link'] . '">' . $content . '</a></div>';
}
add_shortcode('btn', 'my_shortcode');


//検索フォーム
function my_searchform_shortcode($attrs, $content = '')
{
  //false指定で、echoがかからなくなる
  return get_search_form(false);
}
add_shortcode('search-form', 'my_searchform_shortcode');


/////////////////////////////////////////////////////////////////////////
//  管理画面用のCSS読み込み
/////////////////////////////////////////////////////////////////////////

function my_editor_style()
{
  global $post;

  if (isset($post)) {
    $post_slug = $post->post_name;

    //会社について
    if ($post_slug === 'about') {
      wp_enqueue_style('my-about-editor-style', get_template_directory_uri() . "/css/editor-style-about.css", array(), filemtime(get_theme_file_path('/css/editor-style-about.css')), "all");
    }
    //投稿ページ
    elseif ($post->post_type === 'post') {
      //フォントの読み込み
      wp_enqueue_style("font-awesome", "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css", array(), "5.8.2", "all");
      wp_enqueue_style('my-editor-style', get_template_directory_uri() . "/css/editor-style.css", array(), filemtime(get_theme_file_path('/css/editor-style.css')), "all");
    }
  }
}
//ブロックエディタで読み込まれるように
add_action('enqueue_block_editor_assets', 'my_editor_style');


/////////////////////////////////////////////////////////////////////////
//  お問い合わせ完了ページへ遷移
//     テスト環境用
//           // window.location = '/contact/thanks/';
//           // window.location = '/download/thanks/';
/////////////////////////////////////////////////////////////////////////
function redirect_to_thanks_page()
{
  echo <<< EOD
      <script>
        document.addEventListener('wpcf7mailsent',function(){
          window.location = '/acu-reboot/contact-thanks/';
        });

      </script>
    EOD;

  // if (is_page('contact')) {
  //   //複数行を出力できる構文:メールの送信が成功した場合に発火するイベントを埋め込む
  //   echo <<< EOD
  //     <script>
  //       document.addEventListener('wpcf7mailsent',function(){
  //         window.location = '/GlobalStandard/contact/thanks/';
  //       });

  //     </script>
  //   EOD;
  // } elseif (is_page('download')) {
  //   //複数行を出力できる構文:メールの送信が成功した場合に発火するイベントを埋め込む
  //   echo <<< EOD
  //     <script>
  //       document.addEventListener('wpcf7mailsent',function(){
  //         window.location = '/GlobalStandard/download/thanks/';
  //       });

  //     </script>
  //   EOD;
  // }
  //ダウンロードページも作成
}
add_action('wp_footer', 'redirect_to_thanks_page');

/////////////////////////////////////////////////////////////////////////
//  Fontsを読み込み
/////////////////////////////////////////////////////////////////////////

function add_fontawesome()
{
  echo '<link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.1/css/all.css">';
  //メインフォント
  echo '<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fira+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Noto+Sans+JP:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">';
}
add_action('wp_head', 'add_fontawesome');


/////////////////////////////////////////////////////////////////////////
//   script.jsに type="module" を付与する
/////////////////////////////////////////////////////////////////////////
add_filter('script_loader_tag', function ($tag, $handle, $src) {
  if ('my' !== $handle) {
    return $tag;
  }
  return '<script type="module" src="' . esc_url($src) . '"></script>';
}, 10, 3);
