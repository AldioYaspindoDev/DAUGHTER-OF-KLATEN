<form role="search" method="get" id="searchform" class="flex w-full max-w-md items-center gap-2" action="<?php echo esc_url(home_url('/')); ?>">
	<label class="sr-only" for="s">Search</label>
	<input type="search" value="<?php echo esc_attr(get_search_query()); ?>" name="s" id="s" placeholder="Search this site..." class="min-w-0 flex-1 rounded-full border border-stone-300 bg-white px-4 py-2 text-sm text-stone-900 outline-none transition focus:border-stone-600 focus:ring-2 focus:ring-stone-200" />
	<button type="submit" class="rounded-full bg-stone-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-stone-700 focus:outline-none focus:ring-2 focus:ring-stone-400">Search</button>
</form>