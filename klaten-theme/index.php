<?php get_header(); ?>
<section>
<main class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-8 px-4 py-10 lg:grid-cols-[minmax(0,1fr)_18rem] lg:px-8" id="contentxx">
	<?php include(TEMPLATEPATH."/sidebar.php");?>
	<div class="min-w-0">
		<div class="space-y-8">
			<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
			<div <?php post_class() ?> id="post-<?php the_ID(); ?>">
		<h2 class="mb-5 border-b border-stone-200 pb-3 text-2xl font-semibold text-stone-900"><a class="hover:text-stone-600" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			
				<div class="space-y-4 text-base leading-7 text-stone-700">
					<div>
					<?php if ( function_exists("has_post_thumbnail") && has_post_thumbnail() ) 
					{ the_post_thumbnail('large', array("class" => "mb-6 h-auto w-full max-w-3xl rounded-xl object-cover")); } ?>
					</div>
				<?php the_content('Read the rest of this entry &raquo;'); ?>

<?php if (is_page(array(393))) : ?>
<?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("Artikel Woven Craft") ) :endif; ?>
<?php elseif (is_page(array(516))) : ?>
<?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("Artikel Woman Microenterprise") ) :endif; ?>
<?php elseif (is_page(array(20))) : ?>

<!-- Histats.com  START  (standard)-->
<script type="text/javascript">document.write(unescape("%3Cscript src=%27http://s10.histats.com/js15.js%27 type=%27text/javascript%27%3E%3C/script%3E"));</script>
<a href="http://www.histats.com" target="_blank" title="free web tracker" ><script  type="text/javascript" >
try {Histats.start(1,1941412,4,401,118,80,"00011111");
Histats.track_hits();} catch(err){};
</script></a>
<noscript><a href="http://www.histats.com" target="_blank"><img  src="http://sstatic1.histats.com/0.gif?1941412&101" alt="free web tracker" border="0"></a></noscript>
<!-- Histats.com  END  -->

<?php else : ?>
	
<?php endif; ?>


				<?php wp_link_pages(array('before' => '<p><strong>Pages:</strong> ', 'after' => '</p>', 'next_or_number' => 'number')); ?>
				</div>
			</div>
			<hr class="my-8 border-0 border-t border-stone-200" />
			<?php endwhile; endif; ?>
			<div class="mt-4 text-sm"><?php edit_post_link('Edit this entry.', '<span class="text-stone-500 underline underline-offset-4">', '</span>', null, 'text-stone-500 hover:text-stone-900'); ?></div>
		</div>
	</div>

</main>
</section>
<?php get_footer(); ?>