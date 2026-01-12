{assign_variable:my_weblog="srArchive"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template
	title="Shotgun Review Archive"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodySra">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">
			<div class="wrapH2">
				<h2><img src="{site_url}images/shotgun-review.gif" alt="Shotgun Review"></h2>
				<!-- AddThis Button BEGIN -->
				<div class="addthis_toolbox addthis_default_style">
					<a href="http://www.addthis.com/bookmark.php?v=250&amp;username=xa-4bd0b41629c3747a" class="addthis_button_compact">Share</a>
				</div>
				<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#username=xa-4bd0b41629c3747a"></script>
				<!-- AddThis Button END -->		
			</div>
			<div id="colOne">
				<div class="panelEvents">
					{exp:weblog:entries limit="12" weblog="{my_weblog}" disable="categories|category_fields|member_data" paginate="bottom"}	
						{if count == "7"}
							</div>
							</div>
							<!-- #colOne -->
							<div id="colTwo">
								<div class="panelEvents">		
									<div class="event">
										<h4><a href="{title_permalink="shotgun_review_past"}">{title}</a></h4>
										<h5 class="eventPeople">by {srArchiveAuthor}</h5>
										<h5>{srArchiveVenue}</h5>
										<h5>{entry_date format="%M %d %Y"}</h5>
									</div>
						{if:elseif count==total_results}
								<div class="event">
									<h4><a href="{title_permalink="shotgun_review_past"}">{title}</a></h4>
									<h5 class="eventPeople">by {srArchiveAuthor}</h5>
									<h5>{srArchiveVenue}</h5>
									<h5>{entry_date format="%M %d %Y"}</h5>
								</div>
							</div></div><!-- #colTwo -->
						{if:else}
							<div class="event">
								<h4><a href="{title_permalink="shotgun_review_past"}">{title}</a></h4>
								<h5 class="eventPeople">by {srArchiveAuthor}</h5>
								<h5>{srArchiveVenue}</h5>
								<h5>{entry_date format="%M %d %Y"}</h5>
							</div>
						{/if}
						
						
							{paginate}
								<div id="secondary"><p>Page {current_page} of {total_pages} pages {pagination_links}</p></div>
							{/paginate}
						
					{/exp:weblog:entries}
		</div>	
		<!-- #content -->
		{embed="artpractical/sidebar"}

	</div>
	<!-- #main -->
	{embed="artpractical/footer"}

</div>
<!-- #wrapper -->
</body>
</html>
