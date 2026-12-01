<?php get_header(); ?>
<main class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-10 lg:grid-cols-[minmax(0,1fr)_18rem] lg:px-8" id="contentxx">
<?php include(TEMPLATEPATH."/sidebar.php");?>
	<div class="min-w-0 space-y-8">
		<?php if ( is_category() ) : ?>
		<?php $post = $posts[0]; // Hack. Set $post so that the_date() works. ?>
		<?php /* If this is a category archive */ if (is_category()) { ?>
		<h1 class="border-b border-stone-200 pb-3 text-3xl font-semibold text-stone-900"> <?php single_cat_title(); ?></h1>
		<?php /* If this is a tag archive */ } elseif( is_tag() ) { ?>
		<h1 class="border-b border-stone-200 pb-3 text-3xl font-semibold text-stone-900">Posts Tagged &#8216;<?php single_tag_title(); ?>&#8217;</h1>
		<?php /* If this is a paged archive */ } elseif (isset($_GET['paged']) && !empty($_GET['paged'])) { ?>
		<h1 class="border-b border-stone-200 pb-3 text-3xl font-semibold text-stone-900">Blog Archives</h1>
		<?php } ?>
		<?php while (have_posts()) : the_post(); ?>
		<article <?php post_class('border-b border-stone-200 pb-8') ?> id="post-<?php the_ID(); ?>">
		
		<?php if ( is_category(array(9,12,10,11)) ): ?>
			<div class="space-y-4 text-base leading-7 text-stone-700">
				<?php if ( function_exists("has_post_thumbnail") && has_post_thumbnail() ) { the_post_thumbnail('large', array("class" => "mb-5 h-auto w-full max-w-3xl rounded-xl object-cover")); } ?>


				<h2 class="text-xl font-semibold text-stone-900"><a class="hover:text-stone-600" href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to 
				<?php the_title_attribute(); ?>"><?php the_title(); ?></a></h2>
				<div class="space-y-3 text-base leading-7 text-stone-700">
				<?php echo get_post_meta($post->ID,'a',true);?>
				<?php echo get_post_meta($post->ID,'b',true);?>
				<?php echo get_post_meta($post->ID,'c',true);?>
                                <?php echo get_post_meta($post->ID,'d',true);?>
                                <?php echo get_post_meta($post->ID,'e',true);?></div>
                           
<?php echo get_post_meta($post->ID,'f',true);?><br>
				</div>
			
		<?php else  : ?>	
			<div class="space-y-4 text-base leading-7 text-stone-700">
				<?php if ( function_exists("has_post_thumbnail") && has_post_thumbnail() ) { the_post_thumbnail('large', array("class" => "mb-5 h-auto w-full max-w-3xl rounded-xl object-cover")); } ?>


				<h2 class="text-xl font-semibold text-stone-900"><a class="hover:text-stone-600" href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to 
				<?php the_title_attribute(); ?>"><?php the_title(); ?></a></h2>
				<?php echo get_post_meta($post->ID,'a',true);?>
				<?php echo get_post_meta($post->ID,'b',true);?>
				<?php echo get_post_meta($post->ID,'c',true);?>
				<?php the_excerpt('250'); ?>
			</div>
			<div class="mt-4">
				<a class="inline-flex rounded-full bg-stone-800 px-5 py-2 text-sm font-medium text-white transition hover:bg-stone-700" href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php the_title_attribute(); ?>">Read More &raquo;</a>
			</div>
			<?php endif; ?>
			
		</article>
		<hr class="border-0 border-t border-stone-200" />
		<?php endwhile; ?>
		
		<nav class="flex items-center justify-between gap-4 text-sm" aria-label="Archive pagination">
			<?php if(function_exists('wp_pagenavi')) { wp_pagenavi(); } else { ?>
			<div><?php next_posts_link('&laquo; Older Entries') ?></div>
			<div><?php previous_posts_link('Newer Entries &raquo;') ?></div>
			<?php } ?>
		</nav>
	<?php else :
		if ( is_category() ) { // If this is a category archive
			printf("<h2 class='text-xl font-semibold text-stone-800'>Sorry, but there aren't any posts in the %s category yet.</h2>", single_cat_title('',false));
		} else if ( is_date() ) { // If this is a date archive
			echo("<h2 class='text-xl font-semibold text-stone-800'>Sorry, but there aren't any posts with this date.</h2>");
		} else if ( is_author() ) { // If this is a category archive
			$userdata = get_userdatabylogin(get_query_var('author_name'));
			printf("<h2 class='text-xl font-semibold text-stone-800'>Sorry, but there aren't any posts by %s yet.</h2>", $userdata->display_name);
		} else {
			echo("<h2 class='text-xl font-semibold text-stone-800'>No posts found.</h2>");
		}
		get_search_form();
	endif; ?>
	</div>
</main>
<?php get_footer(); ?>