{assign_variable:my_weblog="reviews"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:weblog:entries weblog="{my_weblog}" disable="categories|category_fields|member_data"}
	{exp:lg_better_meta_pl:template 
		url_title="{segment_2}"
		title_suffix="by {reviewAuthor}"
	}
{/exp:weblog:entries}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyReview">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">
		<div id="content">			
			{exp:weblog:entries weblog="{my_weblog}" disable="categories|category_fields|member_data"}			
				{reverse_related_entries limit="1"}
					<div class="wrapH2">
						<h2><span>{issueNumber} / </span> 
						{if IssueHTMLTitle != "" }
							{IssueHTMLTitle}
							{if:else}{title}
						{/if}
						</h2>
						<!-- AddThis Button BEGIN -->
						<div class="addthis_toolbox addthis_default_style">
							<a href="http://www.addthis.com/bookmark.php?v=250&amp;username=xa-4bd0b41629c3747a" class="addthis_button_compact">Share</a>
						</div>
						<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#username=xa-4bd0b41629c3747a"></script>
						<!-- AddThis Button END -->		
					</div>
				{/reverse_related_entries}
				
				<div id="article" class="clearfix">
					<div id="colOne">
						<div id="articleImageTitle">			
							<h3><a href="{reverse_related_entries limit="1"}{title_permalink='issue'}{/reverse_related_entries}">{title}</a></h3>
							{if reviewArtist != ""}
							<h4>{reviewArtist}</h4>
							{/if}
							{if reviewShowDateStart != ""}
							<h4>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h4>
							{/if}
							{if reviewGallery != ""}
							<h4>{reviewGallery}</h4>
							{/if}
							
							{related_entries id="reviewAuthorBio"}
								<h4 class="reviewAuthor">by <a href="{title_permalink='contributor'}">{title}</a></h4>
							
								{if no_related_entries}
									<h4 class="reviewAuthor">by {reviewAuthor}</h4>
								{/if}
							{/related_entries}
						</div>
						{reviewColOne}
					</div>
					<div id="colTwo">
						{reviewColTwo}
						{reverse_related_entries orderby="title"}
        						{if weblog == "Letters to the Editor"}
            							<br/><a href="{site_url}letters_to_the_editor/{url_title}">{title}</a> - <small>{entry_date format='%n.%d.%y'} by {letterAuthor}</small>
							{/if}
						{/reverse_related_entries}
					</div>			
				</div>
				<!-- #article -->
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
