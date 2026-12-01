<?php
/*
Template Name Posts: Woman Microenterprise
*/
?>

<?php get_header(); ?>

<main class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-10 lg:grid-cols-[18rem_minmax(0,1fr)] lg:px-8" id="contentxx">

<aside class="rounded-2xl bg-stone-50 p-5"><ul class="m-0 list-none space-y-6 p-0"><?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("Woman Microenterprise") ) :endif; ?></ul></aside>

	<div class="min-w-0 space-y-8">
	<?php if (have_posts()) : ?>	
	<?php while (have_posts()) : the_post(); ?>
	<article <?php post_class('space-y-5') ?> id="post-<?php the_ID(); ?>">
	<h1 class="border-b border-stone-200 pb-3 text-3xl font-semibold text-stone-900"><?php the_title(); ?></h1>
	
	<div class="space-y-4 text-base leading-7 text-stone-700">
		<?php the_content('Read the rest of this entry &raquo;'); ?>
		<?php wp_link_pages(array('before' => '<p><strong>Pages:</strong> ', 'after' => '</p>', 'next_or_number' => 'number')); ?>
	</div>
	<nav class="flex justify-between gap-4 text-sm" aria-label="Post navigation"><div><?php previous_post_link('&laquo; %link') ?></div><div class="text-right"><?php next_post_link('%link &raquo;') ?></div></nav>
	
	<div class="text-sm"><?php edit_post_link('Edit this entry.', '<span class="text-stone-500 underline underline-offset-4">', '</span>', null, 'text-stone-500 hover:text-stone-900'); ?></div>
	</article>
	
	<?php comments_template(); ?>
	<?php endwhile; ?>
	<?php endif; ?>
	
	</div>
</main>
<?php get_footer(); ?>


