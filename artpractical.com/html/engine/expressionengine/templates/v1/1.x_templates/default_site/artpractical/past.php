{assign_variable:my_weblog="issues"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template
	title="Past"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyPast">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">
			<div id="colOne">
				<div id="panelIssuePrevious" class="panelIssue">			
					{exp:weblog:entries weblog="{my_weblog}" orderby="date" sort="desc" limit="1" offset="1" disable="categories|category_fields|member_data"}
						<h2><a href="{title_permalink='issue'}">Previous Issue</a></h2>
						<h3><a href="{title_permalink='issue'}"><span>{issueNumber} /</span> {title}</a></h3>
						<a href="{title_permalink='issue'}"><img src="{issueImage}" alt="{title}"></a>
						{issueDescription}
					{/exp:weblog:entries}
				</div>
			</div>
			<!-- #colOne -->

			<div id="colTwo">
				<h2><a href="{site_url}shotgun_review_archive" onclick="target='newwindow'"><img src="{site_url}images/shotgun-review.gif" alt="Shotgun Review"></a></h2>
				<p>
					Shotgun Review was founded in 2005. Most of our current regular contributors began their relationship with Art Practical as writers for Shotgun Review. Since October 2009, all shotgun reviews have appeared as part of the issues for Art Practical, but you can see the site's archive here.
				</p>
				<div class="panelEvents">
					{exp:weblog:entries limit="5" weblog="srArchive" disable="categories|category_fields|member_data"}	
						<div class="event">
							<h4><a href="{title_permalink="shotgun_review_past"}">{title}</a></h4>
							<h5 class="eventPeople">by {srArchiveAuthor}</h5>
							<h5>{srArchiveVenue}</h5>
							<h5>{entry_date format="%M %d %Y"}</h5>
						</div>
					{/exp:weblog:entries}
				</div>
			</div>
			<!-- #colTwo -->
			<div id="secondary">
				<div class="wrapH2">
					<h2>Back Issues</h2>
					<!-- AddThis Button BEGIN -->
					<div class="addthis_toolbox addthis_default_style">
						<a href="http://www.addthis.com/bookmark.php?v=250&amp;username=xa-4bd0b41629c3747a" class="addthis_button_compact">Share</a>
					</div>
					<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#username=xa-4bd0b41629c3747a"></script>
					<!-- AddThis Button END -->		
				</div>
				{exp:weblog:entries weblog="{my_weblog}" orderby="date" sort="desc" limit="5" offset="2" disable="categories|category_fields|member_data" paginate="bottom"}
					<div class="panelPast">
						
						<h3><a href="{title_permalink='issue'}"><span>{issueNumber} /</span> {title}</a></h3>
						<a href="{title_permalink='issue'}"><img src="{issueImage}" alt="{title}"></a>
						<div>
							{related_entries id="issueFeatureOne"}
								<h4>Features</h4>
									<h4><a href="{title_permalink='feature''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueFeatureTwo"}
								<h4><a href="{title_permalink='feature''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueReviewOne"}
								<h4>Reviews</h4>
									<h4><a href="{title_permalink='review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueReviewTwo"}
								<h4><a href="{title_permalink='review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}				
							{related_entries id="issueReviewThree"}
								<h4><a href="{title_permalink='review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueReviewFour"}
								<h4><a href="{title_permalink='review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueReviewFive"}
								<h4><a href="{title_permalink='review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueReviewSix"}
								<h4><a href="{title_permalink='review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueReviewSeven"}
								<h4><a href="{title_permalink='review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}	
							{related_entries id="issueReviewEight"}
								<h4><a href="{title_permalink='review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}													

							{related_entries id="issueShotgunOne"}
							<h4>Shotgun Reviews</h4>
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunTwo"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunThree"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunFour"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunFive"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunSix"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunSeven"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunEight"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunNine"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunTen"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunEleven"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunTwelve"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunThirteen"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunFourteen"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunFifteen"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
							{related_entries id="issueShotgunSixteen"}
								<h4><a href="{title_permalink='shotgun_review''}">{title}</a></h4>
								{if no_related_entries}
								{/if}
							{/related_entries}
						</div>
					</div>
					{paginate}
						<p>Page {current_page} of {total_pages} pages {pagination_links}</p>
					{/paginate}
				{/exp:weblog:entries}
			</div>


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
