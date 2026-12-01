<?php get_header(); ?>
<main class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-10 lg:grid-cols-[minmax(0,1fr)_18rem] lg:px-8" id="contentxx">
<?php include(TEMPLATEPATH."/sidebar.php");?>
	<div class="min-w-0 space-y-8">
	<?php if (have_posts()) : ?>
	<h1 class="border-b border-stone-200 pb-3 text-3xl font-semibold text-stone-900">Search Results</h1>
	<?php while (have_posts()) : the_post(); ?>
	<article <?php post_class('border-b border-stone-200 pb-8') ?>>
	<div class="space-y-4 text-base leading-7 text-stone-700">
		<?php if ( function_exists("has_post_thumbnail") && has_post_thumbnail() ) { the_post_thumbnail('large', array("class" => "mb-5 h-auto w-full max-w-3xl rounded-xl object-cover")); } ?>
		<h2 class="text-xl font-semibold text-stone-900"><a class="hover:text-stone-600" href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to 
		<?php the_title_attribute(); ?>"><?php the_title(); ?></a></h2>
		<?php the_excerpt('250'); ?>
	</div>
	<div class="mt-4">
		<a class="inline-flex rounded-full bg-stone-800 px-5 py-2 text-sm font-medium text-white transition hover:bg-stone-700" href="<?php the_permalink() ?>" rel="bookmark" title="Permanent Link to <?php the_title_attribute(); ?>">Read More &raquo;</a>
	</div>
	</article>
	
	<?php endwhile; ?>
	<nav class="flex items-center justify-between gap-4 text-sm" aria-label="Search pagination">
	<?php if(function_exists('wp_pagenavi')) { wp_pagenavi(); } else { ?>
	<div><?php next_posts_link('&laquo; Older Entries') ?></div>
	<div><?php previous_posts_link('Newer Entries &raquo;') ?></div>
	<?php } ?>
	</nav>
	<?php else : ?>
	<h1 class="text-2xl font-semibold text-stone-900">No posts found. Try a different search?</h1>
	<?php get_search_form(); ?>
	<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>