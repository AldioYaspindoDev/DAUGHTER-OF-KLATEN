<aside class="min-w-0 rounded-2xl bg-stone-50 p-5 text-stone-700">
<?php if (is_category(array(17,22)) || is_page(array(516,518,924,880,283,1540))) : ?>
	<ul class="m-0 list-none space-y-6 p-0"><?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("Woman Microenterprise") ) :endif; ?></ul>

<?php elseif (is_category(array(16,23)) || is_page(array(393,493,496,504,752,844,846,281,1433))) : ?>
	<ul class="m-0 list-none space-y-6 p-0"><?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("Woven Craft") ) :endif; ?></ul>

<?php else : ?>
<ul class="m-0 list-none space-y-6 p-0"><?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("Sidebar") ) :endif; ?></ul>
<?php endif; ?>
</aside>