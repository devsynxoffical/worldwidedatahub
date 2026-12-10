<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package theglobaldatabase
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
  <head>
	
	  <meta name="google-site-verification" content="QTlTAuASoIDLiIoodLUzpIi4Xec-lw6JEzzZ69KZCD8" />
	 <meta name="google-site-verification" content="BJMnw3kqFW1yoitGsrTWTDVENvTDTVr8gjAhXbUf8VE" />
	 <meta name="google-site-verification" content="zpoV4SPT9g50Kh8mPvO1KKQ62r-RoMILMTSV1QnxwPw" />
    <!-- Required meta tags -->
    <meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

   <?php wp_head(); ?>
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/vendor/bootstrap.min.css?ver=4.4.1"><!-- self-hosted, identical to the BootstrapCDN 4.4.1 file (same sha384) -->
    <link rel="preload" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/vendor/fonts/mulish-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/vendor/fonts/fonts.css?ver=5.3.0"><!-- self-hosted Muli + Staatliches (was Google Fonts) -->
    <link rel="stylesheet" href="<?php echo esc_url( get_template_directory_uri() ); ?>/css/vendor/font-awesome/css/font-awesome.min.css?ver=4.7.0"><!-- self-hosted Font Awesome 4.7.0 -->
    <?php if ( is_front_page() || is_page_template( array( 'frontpage.php', 'home-new-template.php', 'home-template.php' ) ) ) : ?>
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/css/owl.carousel.min.css">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/css/style.css">
    <link rel="stylesheet" href="<?php bloginfo('template_directory'); ?>/css/responsive.css">    
	

<noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=1780426085470040&ev=PageView&noscript=1"
/></noscript>



	
	  		

<!-- Olark chat + Microsoft Clarity: queued now; script files load after page load, on first interaction or 4s later (speed). -->
<script>
(function(w,d){
  /* Olark stub: calls are queued until the loader arrives */
  var k={s:[],t:[+new Date],c:{},l:"static.olark.com/jsclient/loader.js"};
  var y=w.olark=w.olark||function(){k.s.push(arguments);k.t.push(+new Date)};
  y._=y._||k;
  y.extend=function(i,j){y("extend",i,j)};
  y.identify=function(i){y("identify",k.i=i)};
  y.configure=function(i,j){y("configure",i,j);k.c[i]=j};
  y.identify('1457-474-10-9844');
  /* Clarity stub */
  w.clarity=w.clarity||function(){(w.clarity.q=w.clarity.q||[]).push(arguments)};
  var done=false, ev=['scroll','pointerdown','touchstart','keydown','wheel'];
  function add(src){var t=d.createElement('script');t.async=1;t.src=src;d.head.appendChild(t);}
  function go(){
    if(done)return; done=true;
    ev.forEach(function(e){w.removeEventListener(e,go,{passive:true});});
    add('https://static.olark.com/jsclient/loader.js');
    add('https://www.clarity.ms/tag/ltsm07m91r');
  }
  /* listen only after the page has loaded, so nothing competes with first render */
  w.addEventListener('load',function(){
    ev.forEach(function(e){w.addEventListener(e,go,{passive:true,once:true});});
    setTimeout(go,4000);
  });
})(window,document);
</script>	

<!-- Google tag (gtag.js): skip if Site Kit / another plugin already loaded G-CJ4X3TPFBN to prevent duplicate pageviews -->
<script>
(function(w,d){
  var id = 'G-CJ4X3TPFBN';
  w.dataLayer = w.dataLayer || [];
  if (typeof w.gtag !== 'function') {
    w.gtag = function(){ w.dataLayer.push(arguments); };
  }
  if (!d.querySelector('script[src*="' + id + '"]')) {
    var s = d.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + id;
    d.head.appendChild(s);
    w.gtag('js', new Date());
    w.gtag('config', id);
  }
  // DEVSYNX reporting property for worldwidedatahub.com (GA4 568969173).
  w.gtag('js', new Date());
  w.gtag('config', 'G-ZYY703TH6H');
})(window,document);
</script>
	  
  </head>
  <body <?php body_class(); ?>>
  <header>
    <div class="sandy-header-top">
      <div class="container">
      <?php
      $hero = get_field('top_bar', 'option');  
      if( $hero ): ?>
      <div class="st-headeder-right">
        <a class="current-open" href="<?php echo $hero['phone_link']; ?>"> <i class="fa fa-phone"></i> <span><?php echo $hero['phone']; ?> </span>  </a>
        <a class="current-open" href="<?php echo $hero['whatsapp_link']; ?>"> <i class="fa fa-whatsapp"></i> <span> <?php echo $hero['whatsapp_phone']; ?> </span> </a>
      </div>         
      <div class="st-headeder-left">
        <a class="current-open" href="<?php echo $hero['email_link']; ?>"> <i class="fa fa-envelope"></i> <span> <?php echo $hero['email']; ?></span> </a>
        <a class="current-open" href="<?php echo $hero['skype_link']; ?>"> <i class="fa fa-skype"></i> <span> <?php echo $hero['skype']; ?></span>  </a>
       
      </div>  
      <div class="clearfix"></div> 
         <?php endif; ?>   
      </div>
    </div>
    <div class="header-top">
    <div class="container">
      <div class="logo">
        <a href="<?php echo site_url(); ?>"> <img src="<?php the_field('logo','option'); ?>" alt="WorldWide DataHub logo" width="100%">  </a>
        <button class="menu-btn">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
      <div class="search-form"> 
        <?php dynamic_sidebar('prod_search'); ?>
      </div>
      <div class="header-right-option">
        <div class="search-btn"> 

          <a href="javascript:void(0);" class="search-mobile"> <img src="<?php bloginfo('template_directory'); ?>/img/search.png" alt="Search"> </a> 
          <a href="javascript:void(0);" class="search-cancel" style="display: none"> <i class="fa fa-times" aria-hidden="true"></i></a> 

        </div>
      	<?php if(is_user_logged_in()){ ?>
        <div class="account-btn"> <a href="<?php echo site_url();?>/my-account/"> <img src="<?php bloginfo('template_directory'); ?>/img/user.png" alt="My account"> <span class="account-text"> My Account </span></a> </div>
        <?php } else {  ?>
        	<div class="account-btn"> <a href="<?php echo site_url();?>/my-account/"> <img src="<?php bloginfo('template_directory'); ?>/img/user.png" alt="My account"> <span class="account-text"> Login / Register </span></a> </div>
        <?php } ?>	
        <?php  $count = WC()->cart->cart_contents_count; ?>
        <div class="shoping-cart-btn-h"> <a href="<?php echo site_url('/cart'); ?>"> <img src="<?php bloginfo('template_directory'); ?>/img/cart.png" alt="Shopping cart"> <span class="account-text"> Shopping Cart: </span> <span id="count-cart-items"> <?php if($count > 0): echo esc_html( $count ); else: echo "0"; endif; ?> Items </span></a> </div>
        <div class="header-social-media">
        <?php if( have_rows('header_social', 'option') ):?>
          <ul>
            <?php while( have_rows('header_social', 'option') ): the_row(); ?>
            <li> <a href="<?php  the_sub_field('social_link','option'); ?>"> <i class="fa <?php the_sub_field('social_class','option'); ?>"></i> </a> </li>
            <?php endwhile; ?>
            <!-- <li> <a href=""> <i class="fa fa-twitter-square"></i> </a> </li>
            <li> <a href=""> <i class="fa fa-linkedin-square"></i> </a> </li> -->
          </ul>
          <?php endif; ?>
        </div>
      </div>
      <div class="clearfix"></div>
    </div>


    </div>
    <div class="lower-nav">
      <div class="container">
        <?php
              wp_nav_menu(array(
              'menu'=>'Primary',
              'theme_location' => 'menu-1'
              ));
              ?>
      </div>
    </div>
  </header>
  <div class="mobile-nav-wraper">
      <a class="mobile-menu-close-btn"> 
        <span> </span>
        <span> </span>
      </a>
      <div class="mobile-nav">
        <img src="<?php the_field('logo','option'); ?>" alt="WorldWide DataHub logo" width="100%">
        <?php
        wp_nav_menu(array(
        'menu'=>'Primary',
        'theme_location' => 'menu-1'
        ));
        ?>
      </div>
  </div>  
  <div class="mobile-nav-bg"></div>  

