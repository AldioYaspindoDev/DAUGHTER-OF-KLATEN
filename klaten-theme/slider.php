<?php if (is_home()) : ?>
	<div class="w-full overflow-hidden rounded-2xl">

	<?php echo  do_shortcode("[galleryview id=1 showPanels=true  panelWidth=938 panelHeight=322 panelScale=crop transitionSpeed=1100 transitionInterval=4000 fadePanels=true navTheme=light startFrame=1 pauseOnHover=false]"); ?>


	</div> 
<?php else : ?>
	<div class="h-[52px]" aria-hidden="true"></div>
<?php endif; ?>

		