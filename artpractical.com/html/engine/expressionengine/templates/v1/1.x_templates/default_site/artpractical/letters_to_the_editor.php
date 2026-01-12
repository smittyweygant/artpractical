{assign_variable:my_weblog="letters"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template
	title="Letters to The Editor"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyLetters">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">
			<div class="wrapH2">
				<h2>Letters to the Editor</h2>
				<!-- AddThis Button BEGIN -->
				<div class="addthis_toolbox addthis_default_style">
					<a href="http://www.addthis.com/bookmark.php?v=250&amp;username=xa-4bd0b41629c3747a" class="addthis_button_compact">Share</a>
				</div>
				<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#username=xa-4bd0b41629c3747a"></script>
				<!-- AddThis Button END -->		
			</div>
			<p id="pLetters">
				<em>Letters to the Editor</em> offers our audience the opportunity to respond to the articles they&#39;ve read on Art Practical. We strongly encourage multiple viewpoints on a single exhibition or event, and hope this page will prompt in-depth conversations between artists, writers, and our readership. If you are interested in submitting a Letter to the Editor, please send to: <a href="mailto:letters@artpractical.com">letters@artpractical.com</a>. 
			</p>
			<div id="colOne">
				<div class="panelEvents">
					{exp:weblog:entries limit="2" weblog="{my_weblog}" disable="categories|category_fields|member_data" paginate="bottom"}	
						{if count == "2"}
							</div>
							</div>
							<!-- #colOne -->
							<div id="colTwo">
								<div class="panelEvents">		
									<div class="event">
										<h4>{title}</h4>
										<h5 class="eventPeople">by {letterAuthor}</h5>
										<h5>{entry_date format="%M %d %Y"}</h5>
										
										{if letterShotgunReview != 0}
											<p class="pResponse">
												In response to 
												{related_entries id="letterShotgunReview"}
													<a href="{title_permalink='shotgun_review'}">{title}</a>.
												{/related_entries}
											</p>
										{if:elseif letterReview != 0}
											<p class="pResponse">
												In response to 
												{related_entries id="letterReview"}
													<a href="{title_permalink='review'}">{title}</a>.
												{/related_entries}
											</p>											
										{if:elseif letterFeature != 0}
											<p class="pResponse">
												In response to 
												{related_entries id="letterFeature"}
													<a href="{title_permalink='feature'}">{title}</a>.
												{/related_entries}
											</p>	
										{/if}
										
										{letterContent}
									</div>
								</div></div><!-- #colTwo -->
						{if:elseif count==total_results}
								<div class="event">
									<h4>{title}</h4>
									<h5 class="eventPeople">by {letterAuthor}</h5>
									<h5>{entry_date format="%M %d %Y"}</h5>
										{if letterShotgunReview != 0}
											<p class="pResponse">
												In response to 
												{related_entries id="letterShotgunReview"}
													<a href="{title_permalink='shotgun_review'}">{title}</a>.
												{/related_entries}
											</p>
										{if:elseif letterReview != 0}
											<p class="pResponse">
												In response to 
												{related_entries id="letterReview"}
													<a href="{title_permalink='review'}">{title}</a>.
												{/related_entries}
											</p>											
										{if:elseif letterFeature != 0}
											<p class="pResponse">
												In response to 
												{related_entries id="letterFeature"}
													<a href="{title_permalink='feature'}">{title}</a>.
												{/related_entries}
											</p>	
										{/if}
									{letterContent}
								</div>
							</div></div><!-- #colTwo -->
						{if:else}
							<div class="event">
								<h4>{title}</h4>
								<h5 class="eventPeople">by {letterAuthor}</h5>
								<h5>{entry_date format="%M %d %Y"}</h5>
										{if letterShotgunReview != 0}
											<p class="pResponse">
												In response to {letterShotgunReview}
												{related_entries id="letterShotgunReview"}
													<a href="{title_permalink='shotgun_review'}">{title}</a>.
												{/related_entries}
											</p>
										{if:elseif letterReview != 0}
											<p class="pResponse">
												In response to 
												{related_entries id="letterReview"}
													<a href="{title_permalink='review'}">{title}</a>.
												{/related_entries}
											</p>											
										{if:elseif letterFeature != 0}
											<p class="pResponse">
												In response to 
												{related_entries id="letterFeature"}
													<a href="{title_permalink='feature'}">{title}</a>.
												{/related_entries}
											</p>	
										{/if}
								{letterContent}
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
