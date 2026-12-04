<?php
    if ( function_exists( 'register_nav_menus' ) ) {
    	register_nav_menus(
    		array(
    		  'menu_1' => 'Menu 1',
    		  'menu_2' => 'Menu 2',
			   
    		)
    	);
    }

function klaten_gallery_albums() {
	return array(
		'meeting-lurik-and-ikat' => array(
			'title' => 'Meeting Lurik and Ikat',
			'category' => 'Handloom',
			'card_description' => 'Handwoven traditional textiles & signature bags crafted with natural cotton.',
			'description' => 'Handwoven traditional textiles & signature bags crafted with natural cotton, sustainable teak handles, and heritage Indonesian weaving.',
			'image' => 'https://images.unsplash.com/photo-1605333396654-4c63b2d5b140?q=80&w=600&auto=format&fit=crop',
			'photos' => array(
				'lurik-fabric-detail' => array('title' => 'Lurik Fabric Detail', 'file' => 'kainlurik1.webp'),
				'ikat-thread-detail' => array('title' => 'Ikat Thread Detail', 'file' => 'ikatbenang.webp'),
			),
		),
		'recycled-awul-perca' => array(
			'title' => 'Recycled Awul & Perca',
			'category' => 'Recycled Materials',
			'card_description' => 'Upcycled household packaging crafts and artisan-made accessories turning textile offcuts into meaningful everyday objects.',
			'description' => 'Upcycled household packaging crafts and artisan-made accessories turning textile offcuts into meaningful everyday objects.',
			'image' => 'https://images.unsplash.com/photo-1620799140188-3b2a02fd9a77?q=80&w=600&auto=format&fit=crop',
			'photos' => array(
				'awul-recycled-craft' => array('title' => 'Awul Recycled Craft', 'file' => 'awul.webp'),
				'perca-textile-detail' => array('title' => 'Perca Textile Detail', 'file' => 'kainperca.webp'),
			),
		),
		'artisan-wood-coconut' => array(
			'title' => 'Artisan Wood & Coconut',
			'category' => 'Natural Materials',
			'card_description' => 'Sturdy structured handbags and homewares made from natural coconut fibre and reclaimed teak wood.',
			'description' => 'Sturdy structured handbags and homewares made from natural coconut fibre and reclaimed teak wood.',
			'image' => 'https://images.unsplash.com/photo-1558244661-d248897f7bc4?q=80&w=600&auto=format&fit=crop',
			'photos' => array(
				'coconut-fibre-detail' => array('title' => 'Coconut Fibre Detail', 'file' => 'coconutfibre.webp'),
			),
		),
	);
}

function klaten_shop_products() {
	return array(
		'nindya-yoga-bag-mat' => array(
			'title' => 'Nindya Yoga Bag & Mat',
			'category' => 'Meeting Lurik and Ikat',
			'image' => 'https://images.unsplash.com/photo-1620799140188-3b2a02fd9a77?q=80&w=800&auto=format&fit=crop',
			'images' => array(
				'https://images.unsplash.com/photo-1620799140188-3b2a02fd9a77?q=80&w=800&auto=format&fit=crop',
				'https://images.unsplash.com/photo-1558244661-d248897f7bc4?q=80&w=800&auto=format&fit=crop',
				'https://images.unsplash.com/photo-1605333396654-4c63b2d5b140?q=80&w=800&auto=format&fit=crop',
				'https://images.unsplash.com/photo-1590736969955-71cc94901144?q=80&w=800&auto=format&fit=crop',
			),
			'dimensions' => array('Bag: 30cm × 40cm × 12cm', 'Mat: 65cm × 185cm'),
			'price' => 'Available upon request.',
		),
	);
}

function klaten_register_album_rewrite_rule() {
	add_rewrite_rule('^album/([^/]+)/([^/]+)/?$', 'index.php?pagename=gallery&klaten_album=$matches[1]&klaten_photo=$matches[2]', 'top');
	add_rewrite_rule('^album/([^/]+)/?$', 'index.php?pagename=gallery&klaten_album=$matches[1]', 'top');
	add_rewrite_rule('^shop/([^/]+)/?$', 'index.php?pagename=shop&klaten_product=$matches[1]', 'top');
}
add_action('init', 'klaten_register_album_rewrite_rule');

function klaten_maybe_flush_album_rewrite_rules() {
	$rewrite_version = '1.0.3';
	if (get_option('klaten_album_rewrite_rules_version') !== $rewrite_version) {
		flush_rewrite_rules(false);
		update_option('klaten_album_rewrite_rules_version', $rewrite_version);
	}
}
add_action('init', 'klaten_maybe_flush_album_rewrite_rules', 99);

function klaten_register_album_query_var($vars) {
	$vars[] = 'klaten_album';
	$vars[] = 'klaten_photo';
	$vars[] = 'klaten_product';
	return $vars;
}
add_filter('query_vars', 'klaten_register_album_query_var');

function klaten_load_album_template($template) {
	if (get_query_var('klaten_product')) {
		return get_theme_file_path('/page-product-detail.php');
	}

	if (get_query_var('klaten_photo')) {
		return get_theme_file_path('/page-gallery-detail.php');
	}

	if (get_query_var('klaten_album')) {
		return get_theme_file_path('/page-album.php');
	}

	return $template;
}
add_filter('template_include', 'klaten_load_album_template');

function klaten_disable_album_canonical_redirect($redirect_url) {
	return (get_query_var('klaten_album') || get_query_var('klaten_photo') || get_query_var('klaten_product')) ? false : $redirect_url;
}
add_filter('redirect_canonical', 'klaten_disable_album_canonical_redirect');

function klaten_route_gallery_menu_item($items) {
	$gallery_page = get_page_by_path('gallery');
	$gallery_url = $gallery_page ? get_permalink($gallery_page) : home_url('/gallery/');

	foreach ($items as $item) {
		if (strcasecmp(trim(wp_strip_all_tags($item->title)), 'gallery') === 0) {
			$item->url = $gallery_url;
		}
	}

	return $items;
}
add_filter('wp_nav_menu_objects', 'klaten_route_gallery_menu_item');

function trim_excerpt($text) {
return rtrim($text,'[...]');
}
add_filter('get_the_excerpt', 'trim_excerpt');

/** Use Tailwind as the only front-end styling system. */
function klaten_dequeue_default_frontend_styles() {
	$style_handles = array(
		'wp-block-library',
		'wp-block-library-theme',
		'global-styles',
		'classic-theme-styles',
		'wp-img-auto-sizes-contain',
		'wp-emoji-styles',
	);

	foreach ($style_handles as $style_handle) {
		wp_dequeue_style($style_handle);
		wp_deregister_style($style_handle);
	}
}
add_action('wp_enqueue_scripts', 'klaten_dequeue_default_frontend_styles', 100);

function klaten_enqueue_theme_styles() {
	wp_enqueue_style(
		'klaten-theme-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get('Version')
	);
}
add_action('wp_enqueue_scripts', 'klaten_enqueue_theme_styles');

remove_action('wp_head', 'wp_enqueue_global_styles');
remove_action('wp_footer', 'wp_enqueue_global_styles', 1);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'print_emoji_detection_script', 7);

 // pagenav 1 2 3
function wp_pagenavi($before = '', $after = '') {
global $wpdb, $wp_query;
if (is_single())
return;
$pagenavi_options = array();
$pagenavi_options['pages_text'] = __('Page %CURRENT_PAGE% of %TOTAL_PAGES%');
$pagenavi_options['current_text'] = '%PAGE_NUMBER%';
$pagenavi_options['page_text'] = '%PAGE_NUMBER%';
$pagenavi_options['first_text'] = __('&#9668; First');
$pagenavi_options['last_text'] = __('Last &#9658;');
$pagenavi_options['next_text'] = __('&#9658;');
$pagenavi_options['prev_text'] = __('&#9668;');
$pagenavi_options['dotright_text'] = __('...');
$pagenavi_options['dotleft_text'] = __('...');
$pagenavi_options['style'] = 1;
$pagenavi_options['num_pages'] = 5;
$pagenavi_options['always_show'] = 0;
$request = $wp_query->request;
$posts_per_page = intval(get_query_var('posts_per_page'));
$paged = intval(get_query_var('paged'));
$numposts = $wp_query->found_posts;
$max_page = intval($wp_query->max_num_pages);
if (empty($paged) || $paged == 0)
$paged = 1;
$pages_to_show = intval($pagenavi_options['num_pages']);
$larger_page_to_show = intval($pagenavi_options['num_larger_page_numbers']);
$larger_page_multiple = intval($pagenavi_options['larger_page_numbers_multiple']);
$pages_to_show_minus_1 = $pages_to_show - 1;
$half_page_start = floor($pages_to_show_minus_1/2);
$half_page_end = ceil($pages_to_show_minus_1/2);
$start_page = $paged - $half_page_start;
if ($start_page <= 0)
$start_page = 1;
$end_page = $paged + $half_page_end;
if (($end_page - $start_page) != $pages_to_show_minus_1) {
$end_page = $start_page + $pages_to_show_minus_1;
}
if ($end_page > $max_page) {
$start_page = $max_page - $pages_to_show_minus_1;
$end_page = $max_page;
}
if ($start_page <= 0)
$start_page = 1;
$larger_pages_array = array();
if ( $larger_page_multiple )
for ( $i = $larger_page_multiple; $i <= $max_page; $i += $larger_page_multiple )
$larger_pages_array[] = $i;
if ($max_page > 1 || intval($pagenavi_options['always_show'])) {
$pages_text = str_replace("%CURRENT_PAGE%", number_format_i18n($paged), $pagenavi_options['pages_text']);
$pages_text = str_replace("%TOTAL_PAGES%", number_format_i18n($max_page), $pages_text);
echo $before.'<nav class="mt-8 flex flex-wrap items-center gap-2 text-sm text-stone-700" aria-label="Pagination">'."\n";
switch(intval($pagenavi_options['style'])) {
// Normal
case 1:
if (!empty($pages_text)) {
echo '<span class="mr-2 text-stone-500">'.$pages_text.'</span>';
}
if ($start_page >= 2 && $pages_to_show < $max_page) {
$first_page_text = str_replace("%TOTAL_PAGES%", number_format_i18n($max_page), $pagenavi_options['first_text']);
echo '<a href="'.clean_url(get_pagenum_link()).'" class="rounded-lg border border-stone-200 px-3 py-2 transition hover:border-stone-500 hover:text-stone-950" title="'.$first_page_text.'">'.$first_page_text.'</a>';
if (!empty($pagenavi_options['dotleft_text'])) {
echo '<span class="px-2 text-stone-400">'.$pagenavi_options['dotleft_text'].'</span>';
}
}
$larger_page_start = 0;
foreach($larger_pages_array as $larger_page) {
if ($larger_page < $start_page && $larger_page_start < $larger_page_to_show) {
$page_text = str_replace("%PAGE_NUMBER%", number_format_i18n($larger_page), $pagenavi_options['page_text']);
echo '<a href="'.clean_url(get_pagenum_link($larger_page)).'" class="rounded-lg border border-stone-200 px-3 py-2 transition hover:border-stone-500 hover:text-stone-950" title="'.$page_text.'">'.$page_text.'</a>';
$larger_page_start++;
}
}
previous_posts_link($pagenavi_options['prev_text']);
for($i = $start_page; $i <= $end_page; $i++) {
if ($i == $paged) {
$current_page_text = str_replace("%PAGE_NUMBER%", number_format_i18n($i), $pagenavi_options['current_text']);
echo '<span class="rounded-lg bg-stone-800 px-3 py-2 font-semibold text-white" aria-current="page">'.$current_page_text.'</span>';
} else {
$page_text = str_replace("%PAGE_NUMBER%", number_format_i18n($i), $pagenavi_options['page_text']);
echo '<a href="'.clean_url(get_pagenum_link($i)).'" class="rounded-lg border border-stone-200 px-3 py-2 transition hover:border-stone-500 hover:text-stone-950" title="'.$page_text.'">'.$page_text.'</a>';
}
}
next_posts_link($pagenavi_options['next_text'], $max_page);
$larger_page_end = 0;
foreach($larger_pages_array as $larger_page) {
if ($larger_page > $end_page && $larger_page_end < $larger_page_to_show) {
$page_text = str_replace("%PAGE_NUMBER%", number_format_i18n($larger_page), $pagenavi_options['page_text']);
echo '<a href="'.clean_url(get_pagenum_link($larger_page)).'" class="rounded-lg border border-stone-200 px-3 py-2 transition hover:border-stone-500 hover:text-stone-950" title="'.$page_text.'">'.$page_text.'</a>';
$larger_page_end++;
}
}
if ($end_page < $max_page) {
if (!empty($pagenavi_options['dotright_text'])) {
echo '<span class="px-2 text-stone-400">'.$pagenavi_options['dotright_text'].'</span>';
}
$last_page_text = str_replace("%TOTAL_PAGES%", number_format_i18n($max_page), $pagenavi_options['last_text']);
echo '<a href="'.clean_url(get_pagenum_link($max_page)).'" class="rounded-lg border border-stone-200 px-3 py-2 transition hover:border-stone-500 hover:text-stone-950" title="'.$last_page_text.'">'.$last_page_text.'</a>';
}
break;
// Dropdown
			case 2;
echo '<form class="flex items-center" action="'.esc_url(home_url('/')).'" method="get">'."\n";
echo '<select class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm" size="1" onchange="document.location.href = this.options[this.selectedIndex].value;">'."\n";
for($i = 1; $i <= $max_page; $i++) {
$page_num = $i;
if ($page_num == 1) {
$page_num = 0;
}
if ($i == $paged) {
$current_page_text = str_replace("%PAGE_NUMBER%", number_format_i18n($i), $pagenavi_options['current_text']);
echo '<option value="'.clean_url(get_pagenum_link($page_num)).'" selected="selected" class="current">'.$current_page_text."</option>\n";
} else {
$page_text = str_replace("%PAGE_NUMBER%", number_format_i18n($i), $pagenavi_options['page_text']);
echo '<option value="'.clean_url(get_pagenum_link($page_num)).'">'.$page_text."</option>\n";
}
}
echo "</select>\n";
echo "</form>\n";
break;
}
echo '</nav>'.$after;
}
}

 // update plugin hide
remove_action( 'load-update-core.php', 'wp_update_plugins' );
add_filter( 'pre_site_transient_update_plugins', function ( $value ) {
	return null;
} );

 // update hide
add_filter( 'pre_site_transient_update_core', function ( $value ) {
	return null;
} );


function example_remove_dashboard_widgets() {
	 // Globalize the metaboxes array, this holds all the widgets for wp-admin
 	 global $wp_meta_boxes;

	 // Remove the incomming links widget
	 unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_incoming_links']);	

	 // Remove right now
	 unset($wp_meta_boxes['dashboard']['normal']['core']['dashboard_right_now']);
	 unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_primary']);
	 unset($wp_meta_boxes['dashboard']['side']['core']['dashboard_secondary']);
 }

 // Hoook into the 'wp_dashboard_setup' action to register our function
 add_action('wp_dashboard_setup', 'example_remove_dashboard_widgets' );
 
 
 //__('Appearance'),
function remove_menus () {
 global $menu;
		 $restricted = array(__('Tools'));
		 end ($menu);
		 while (prev($menu)){
			 $value = explode(' ',$menu[key($menu)][0]);
			 if(in_array($value[0] != NULL?$value[0]:"" , $restricted)){unset($menu[key($menu)]);}
		 }
 }
 add_action('admin_menu', 'remove_menus');
 

function bbcode( $attr, $content = null ) {
        $content = clean_pre($content); // Clean pre-tags
        return '<pre"><code>' .
                str_replace('<', '&lt;', $content) . // Escape < chars
                '</code></pre>';
    }
    add_shortcode('code', 'bbcode');

// Hide admin help tab
function hide_help() {
    echo '';
}
add_action('admin_head', 'hide_help');

// Footer version
function remove_footer_admin () {
  echo '<a href="http://http://www.daughterofklaten.com">http://www.daughterofklaten.com</a>,..';
}
add_filter('admin_footer_text', 'remove_footer_admin');

function change_footer_version() {
  return '';
}
add_filter( 'update_footer', 'change_footer_version', 9999 );



// remove meta generator
remove_action('wp_head', 'wp_generator');

if ( function_exists('register_sidebar') ) {
	register_sidebar(array(
	'name' => 'Sidebar',
	'id' => 'sidebar-main',
		'before_widget' =>  '<li class="list-none">',
		'after_widget' => '</li>',
		'before_title' => '<h2 class="mb-3 border-b border-stone-200 pb-2 text-lg font-semibold text-stone-900">',
        'after_title' => '</h2>',
    ));
	register_sidebar(array(
		'name' => 'Woven Craft',
		'id' => 'sidebar-woven-craft',
		'before_widget' =>  '<li class="list-none">',
		'after_widget' => '</li>',
		'before_title' => '<h2 class="mb-3 border-b border-stone-200 pb-2 text-lg font-semibold text-stone-900">',
        'after_title' => '</h2>',
    ));
	
	register_sidebar(array(
		'name' => 'Woman Microenterprise',
		'id' => 'sidebar-woman-microenterprise',
		'before_widget' =>  '<li class="list-none">',
		'after_widget' => '</li>',
		'before_title' => '<h2 class="mb-3 border-b border-stone-200 pb-2 text-lg font-semibold text-stone-900">',
        'after_title' => '</h2>',
    ));
	
	register_sidebar(array(
		'name' => 'Artikel Woman Microenterprise',
		'id' => 'article-woman-microenterprise',
		'before_widget' =>  '',
		'after_widget' => '',
		'before_title' => '<h2 class="mb-4 border-b border-stone-200 pb-2 text-xl font-semibold text-stone-900">',
        'after_title' => '</h2>',
    ));

	register_sidebar(array(
		'name' => 'Artikel Woven Craft',
		'id' => 'article-woven-craft',
		'before_widget' =>  '',
		'after_widget' => '',
		'before_title' => '<h2 class="mb-4 border-b border-stone-200 pb-2 text-xl font-semibold text-stone-900">',
        'after_title' => '</h2>',
    ));
	
		
}

$themename = "Klaten";
$shortname = str_replace(' ', '_', strtolower($themename));

function get_theme_option($option)
{
	global $shortname;
	return stripslashes(get_option($shortname . '_' . $option));
}

function get_theme_settings($option)
{
	return stripslashes(get_option($option));
}

function cats_to_select()
{
	$categories = get_categories('hide_empty=0'); 
	$categories_array[] = array('value'=>'0', 'title'=>'Select');
	foreach ($categories as $cat) {
		if($cat->category_count == '0') {
			$posts_title = 'No posts!';
		} elseif($cat->category_count == '1') {
			$posts_title = '1 post';
		} else {
			$posts_title = $cat->category_count . ' posts';
		}
		$categories_array[] = array('value'=> $cat->cat_ID, 'title'=> $cat->cat_name . ' ( ' . $posts_title . ' )');
	  }
	return $categories_array;
} 

$options = array (
			
	array(	"type" => "open"),
	
	array(	"name" => "Logo Image",
		"desc" => "Enter the logo image full path (Width 220 px , Height 135 px). Leave it blank if you don't want to use logo image.",
		"id" => $shortname."_logo",
		"std" =>  get_bloginfo('template_url') . "/images/logo.png",
		"type" => "text"),

      	array(	"name" => "Address",
		"desc" => "Address.",
        "id" => $shortname."_ad_sidebar_bottom",
        "type" => "textarea",
		"std" => ''
		),		
		  
	array(	"type" => "close")
	
);

function mytheme_add_admin() {
    global $themename, $shortname, $options;
	
    if ( $_GET['page'] == basename(__FILE__) ) {
    
        if ( 'save' == $_REQUEST['action'] ) {

                foreach ($options as $value) {
                    update_option( $value['id'], $_REQUEST[ $value['id'] ] ); }

                foreach ($options as $value) {
                    if( isset( $_REQUEST[ $value['id'] ] ) ) { update_option( $value['id'], $_REQUEST[ $value['id'] ]  ); } else { delete_option( $value['id'] ); } }

                echo '<meta http-equiv="refresh" content="0;url=themes.php?page=functions.php&saved=true">';
                die;

        } 
    }

    add_theme_page($themename." Options", "".$themename." Options", 'edit_themes', basename(__FILE__), 'mytheme_admin');
}

if ( function_exists('get_sidebars') )
register_sidebar(array('name'=>'get_sidebars',
'id' => 'featured-sidebar',
'before_widget' => '<section id="featured" class="mb-6 rounded-2xl border border-stone-200 p-5">',
'after_widget' => '</section>',
'before_title' => '<h3 class="mb-3 text-lg font-semibold text-stone-900">',
'after_title' => '</h3>',
));

function mytheme_admin() {

    global $themename, $shortname, $options;

    if ( $_REQUEST['saved'] ) echo '<div id="message" class="updated fade"><p><strong>'.$themename.' settings saved.</strong></p></div>';
    
?>
<div class="wrap">
<h2><?php echo $themename; ?> settings</h2>
<p>Leave blank any field if you don't want it to be shown/displayed.</p>
<form method="post">

<?php foreach ($options as $value) { 
    
	switch ( $value['type'] ) {
	
		case "open":
		?>
		<table>
		
        
        
		<?php break;
		
		case "close":
		?>
		
        </table><br />
        
        
		<?php break;
		
		case "title":
		?>
		<table><tr>
	        	<td colspan="2"><h3><?php echo $value['name']; ?></h3></td>
        </tr>
                
        
		<?php break;

		case 'text':
		?>
        
        <tr>
            <td width="20%" rowspan="2" valign="middle"><strong><?php echo $value['name']; ?></strong></td>
			<td><input class="regular-text" name="<?php echo $value['id']; ?>" id="<?php echo $value['id']; ?>" type="<?php echo $value['type']; ?>" value="<?php echo get_theme_settings( $value['id'] ); ?>" /></td>
        </tr>

        <tr>
            <td><small><?php echo $value['desc']; ?></small></td>
		</tr><tr><td colspan="2"><hr /></td></tr>

		<?php 
		break;
		
		case 'textarea':
		?>
        
        <tr>
            <td width="20%" rowspan="2" valign="middle"><strong><?php echo $value['name']; ?></strong></td>
			<td><textarea class="large-text" name="<?php echo $value['id']; ?>" id="<?php echo $value['id']; ?>" rows="6"><?php echo get_theme_settings( $value['id'] ); ?></textarea></td>
            
        </tr>

        <tr>
            <td><small><?php echo $value['desc']; ?></small></td>
		</tr><tr><td colspan="2"><hr /></td></tr>

		<?php 
		break;
		
		case 'select':
		?>
        <tr>
            <td width="20%" rowspan="2" valign="middle"><strong><?php echo $value['name']; ?></strong></td>
            <td width="80%">
				<select name="<?php echo $value['id']; ?>" id="<?php echo $value['id']; ?>">
					<?php 
						foreach ($value['options'] as $option) { ?>
						<option value="<?php echo $option['value']; ?>" <?php if ( get_theme_settings( $value['id'] ) == $option['value']) { echo ' selected="selected"'; } ?>><?php echo $option['title']; ?></option>
						<?php } ?>
				</select>
			</td>
       </tr>
                
       <tr>
            <td><small><?php echo $value['desc']; ?></small></td>
	</tr><tr><td colspan="2"><hr /></td></tr>

		<?php
        break;
            
		case "checkbox":
		?>
            <tr>
            <td width="20%" rowspan="2" valign="middle"><strong><?php echo $value['name']; ?></strong></td>
                <td width="80%"><? if(get_theme_settings($value['id'])){ $checked = "checked=\"checked\""; }else{ $checked = ""; } ?>
                        <input type="checkbox" name="<?php echo $value['id']; ?>" id="<?php echo $value['id']; ?>" value="true" <?php echo $checked; ?> />
                        </td>
            </tr>
                        
            <tr>
                <td><small><?php echo $value['desc']; ?></small></td>
		   </tr><tr><td colspan="2"><hr /></td></tr>
            
        <?php 		break;
	
 
} 
}
?>

<!--</table>-->

<p class="submit">
<input name="save" type="submit" value="Save changes" />    
<input type="hidden" name="action" value="save" />
</p>
</form>

<?php
}
add_action('admin_menu', 'mytheme_add_admin');

function sidebar_ads_125()
{
	 global $shortname;
	 $option_name = $shortname."_ads_125";
	 $option = get_option($option_name);
	 $values = explode("\n", $option);
	 if(is_array($values)) {
	 	foreach ($values as $item) {
		 	$ad = explode(',', $item);
		 	$banner = trim($ad['0']);
		 	$url = trim($ad['1']);
		 	if(!empty($banner) && !empty($url)) {
		 		echo "<a href=\"$url\" target=\"_blank\" rel=\"noopener noreferrer\"><img class=\"h-auto max-w-full rounded-lg\" src=\"$banner\" alt=\"\" /></a> \n";
		 	}
		 }
	 }
}
?>
<?php if ( function_exists("add_theme_support") ) { add_theme_support("post-thumbnails"); } ?>
