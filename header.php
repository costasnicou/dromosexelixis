<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package dromosexelixis
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	 <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Italianno&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'dromosexelixis' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="top-header">
			<h1>Dromos Exelixis</h1>
		</div>
		<ul class="menu">
			<li class="menu-item"><a href="" class="menu-link">Αρχικη</a></li>
			<li class="menu-item"><a href="" class="menu-link">Αυτοβελτιωση</a></li>
			<li class="menu-item"><a href="" class="menu-link">Οικονομικα</a></li>
			<li class="menu-item"><a href="" class="menu-link">Επιχειρηματικα</a></li>		
			<li class="menu-item"><a href="" class="menu-link">Πνευματικα</a></li>
			<li class="menu-item"><a href="" class="menu-link">Σχεσεις</a></li>
		
		</ul>
	</header><!-- #masthead -->

	