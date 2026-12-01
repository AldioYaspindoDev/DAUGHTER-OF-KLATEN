<?php
/**
 * @package WordPress
 * @subpackage Default_Theme
 */

// Do not delete these lines
	if (!empty($_SERVER['SCRIPT_FILENAME']) && 'comments.php' == basename($_SERVER['SCRIPT_FILENAME']))
		die ('Please do not load this page directly. Thanks!');

	if ( post_password_required() ) { ?>
		<p class="rounded-xl bg-stone-100 p-4 text-sm text-stone-700">This post is password protected. Enter the password to view comments.</p>
	<?php
		return;
	}
?>

<!-- You can start editing here. -->

<section class="mt-12 space-y-6" aria-label="Comments">
<?php if ( have_comments() ) : ?>
	<h2 class="border-b border-stone-200 pb-3 text-2xl font-semibold text-stone-900"><?php comments_number('No Responses', 'One Response', '% Responses' );?> to &#8220;<?php the_title(); ?>&#8221;</h2>

	<ol class="m-0 list-none space-y-6 p-0 [&_ol]:mt-6 [&_ol]:space-y-6 [&_ol]:pl-6">
	<?php wp_list_comments(); ?>
	</ol>

	<nav class="flex justify-between gap-4 text-sm" aria-label="Comment pagination">
		<div><?php previous_comments_link() ?></div>
		<div><?php next_comments_link() ?></div>
	</nav>
 <?php else : // this is displayed if there are no comments so far ?>

	<?php if ('open' == $post->comment_status) : ?>
		<!-- If comments are open, but there are no comments. -->

	 <?php else : // comments are closed ?>
		<!-- If comments are closed. -->
		<p class="rounded-xl bg-stone-100 p-4 text-sm text-stone-700">Comments are closed.</p>

	<?php endif; ?>
<?php endif; ?>


<?php if ('open' == $post->comment_status) : ?>

<div id="respond" class="rounded-2xl border border-stone-200 p-6">


<div class="mb-4 text-sm text-stone-600">
	<small><?php cancel_comment_reply_link(); ?></small>
</div>

<?php if ( get_option('comment_registration') && !$user_ID ) : ?>
<p class="text-sm text-stone-700">You must be <a class="font-medium underline underline-offset-4" href="<?php echo esc_url(get_option('siteurl')); ?>/wp-login.php?redirect_to=<?php echo urlencode(get_permalink()); ?>">logged in</a> to post a comment.</p>
<?php else : ?>
<h2 class="mb-6 text-2xl font-semibold text-stone-900"><?php comment_form_title( 'Leave a Reply', 'Leave a Reply to %s' ); ?></h2>
<form action="<?php echo esc_url(site_url('/wp-comments-post.php')); ?>" method="post" id="commentform" class="space-y-5">
<?php if ( $user_ID ) : ?>
<p class="text-sm text-stone-700">Logged in as <a class="underline underline-offset-4" href="<?php echo esc_url(admin_url('profile.php')); ?>"><?php echo esc_html($user_identity); ?></a>. <a class="underline underline-offset-4" href="<?php echo esc_url(wp_logout_url(get_permalink())); ?>" title="Log out of this account">Log out &raquo;</a></p>
<?php else : ?>

	<label class="block space-y-2 text-sm font-medium text-stone-700" for="author">Name <?php if ($req) echo '(required)'; ?>
		<input class="block w-full rounded-xl border border-stone-300 px-4 py-3 text-base font-normal text-stone-900 outline-none focus:border-stone-600 focus:ring-2 focus:ring-stone-200" type="text" name="author" id="author" value="<?php echo esc_attr($comment_author); ?>" tabindex="1" <?php if ($req) echo "aria-required='true'"; ?> />
	</label>

	<label class="block space-y-2 text-sm font-medium text-stone-700" for="email">Email (will not be published) <?php if ($req) echo '(required)'; ?>
		<input class="block w-full rounded-xl border border-stone-300 px-4 py-3 text-base font-normal text-stone-900 outline-none focus:border-stone-600 focus:ring-2 focus:ring-stone-200" type="email" name="email" id="email" value="<?php echo esc_attr($comment_author_email); ?>" tabindex="2" <?php if ($req) echo "aria-required='true'"; ?> />
	</label>

	<label class="block space-y-2 text-sm font-medium text-stone-700" for="url">Website
		<input class="block w-full rounded-xl border border-stone-300 px-4 py-3 text-base font-normal text-stone-900 outline-none focus:border-stone-600 focus:ring-2 focus:ring-stone-200" type="url" name="url" id="url" value="<?php echo esc_attr($comment_author_url); ?>" tabindex="3" />
	</label>

<?php endif; ?>

<!--<p><small><strong>XHTML:</strong> You can use these tags: <code><?php echo allowed_tags(); ?></code></small></p>-->

	<label class="block space-y-2 text-sm font-medium text-stone-700" for="comment">Comment
		<textarea class="block min-h-40 w-full rounded-xl border border-stone-300 px-4 py-3 text-base font-normal text-stone-900 outline-none focus:border-stone-600 focus:ring-2 focus:ring-stone-200" name="comment" id="comment" rows="6" tabindex="4"></textarea>
	</label>

<p><button name="submit" type="submit" class="rounded-full bg-stone-800 px-6 py-3 text-sm font-semibold text-white transition hover:bg-stone-700 focus:outline-none focus:ring-2 focus:ring-stone-400" id="submit" tabindex="5">Submit Comment</button>
<?php comment_id_fields(); ?>
</p>
<?php do_action('comment_form', $post->ID); ?>

</form>

<?php endif; // If registration required and not logged in ?>
</div>

<?php endif; // if you delete this the sky will fall on your head ?>
</section>
