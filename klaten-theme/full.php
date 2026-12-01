<?php /* Template Name: full */ ?>
<?php get_header(); ?>
	<main class="mx-auto w-full max-w-7xl px-4 py-10 lg:px-8" id="contentxxx">
		<div class="min-w-0 space-y-8">
			<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
			<article <?php post_class('space-y-5') ?> id="post-<?php the_ID(); ?>">
			<h1 class="border-b border-stone-200 pb-3 text-3xl font-semibold text-stone-900"><?php the_title(); ?></h1>
		
				<div class="space-y-4 text-base leading-7 text-stone-700">
					<div>
					<?php if ( function_exists("has_post_thumbnail") && has_post_thumbnail() ) 
					{ the_post_thumbnail('large', array("class" => "mb-6 h-auto w-full max-w-4xl rounded-xl object-cover")); } ?>
					</div>
				<?php the_content('Read the rest of this entry &raquo;'); ?>

<?php if (is_page(array(393))) : ?>
<?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("Artikel Woven Craft") ) :endif; ?>
<?php elseif (is_page(array(516))) : ?>
<?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("Artikel Woman Microenterprise") ) :endif; ?>
<?php else : ?>
	
<?php endif; ?>


				<?php wp_link_pages(array('before' => '<p><strong>Pages:</strong> ', 'after' => '</p>', 'next_or_number' => 'number')); ?>
				</div>
			</article>
			<?php endwhile; endif; ?>
			<div class="mt-4 text-sm"><?php edit_post_link('Edit this entry.', '<span class="text-stone-500 underline underline-offset-4">', '</span>', null, 'text-stone-500 hover:text-stone-900'); ?></div>
		</div>
	</main>
<?php get_footer(); ?>