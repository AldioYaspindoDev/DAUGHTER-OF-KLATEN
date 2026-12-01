<?php
/**
 * Homepage content managed in the WordPress page editor.
 */
?>
	<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
		<?php $page_content = get_the_content(); ?>
		<?php $page_content_text = trim(wp_strip_all_tags($page_content)); ?>
		<?php if ($page_content_text !== '' || strpos($page_content, '<img') !== false || has_post_thumbnail()) : ?>
		<main class="mx-auto w-full max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
		<article <?php post_class('space-y-4') ?> id="post-<?php the_ID(); ?>">
			<?php if (function_exists('has_post_thumbnail') && has_post_thumbnail()) : ?>
				<?php the_post_thumbnail('large', array('class' => 'mb-6 h-auto w-full rounded-xl object-cover')); ?>
			<?php endif; ?>
			<div class="prose max-w-none space-y-4 text-base leading-7 text-stone-700">
				<?php the_content('Read the rest of this entry &raquo;'); ?>
				<?php wp_link_pages(array('before' => '<nav class="mt-6 flex gap-2" aria-label="Page navigation">', 'after' => '</nav>', 'next_or_number' => 'number')); ?>
			</div>
		</article>
		</main>
		<?php endif; ?>
	<?php endwhile; endif; ?>
