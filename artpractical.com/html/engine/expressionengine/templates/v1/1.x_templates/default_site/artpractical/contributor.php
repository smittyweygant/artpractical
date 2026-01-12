{assign_variable:my_weblog="authors"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template 
    url_title="{segment_2}"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyContributors">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">
		<div id="content">
			<div class="wrapH2">
				<h2>Contributors</h2>
				<!-- AddThis Button BEGIN -->
				<div class="addthis_toolbox addthis_default_style">
					<a href="http://www.addthis.com/bookmark.php?v=250&amp;username=xa-4bd0b41629c3747a" class="addthis_button_compact">Share</a>
				</div>
				<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#username=xa-4bd0b41629c3747a"></script>
				<!-- AddThis Button END -->		
			</div>	
			<div id="colOne">
				<h3>Writers</h3>
				<ul>
					{exp:weblog:entries weblog="{my_weblog}" orderby="title" sort="asc" disable="categories|category_fields|member_data" dynamic="off"}
						<li>
							<a href="{title_permalink='contributor'}">
								{title}
							</a>
						</li>
					{/exp:weblog:entries}
				</ul>		
			</div>
			<!-- #colOne -->		
			<div id="colTwo">		
				<ul id="ulWriters">
					{exp:weblog:entries weblog="{my_weblog}" orderby="title" sort="asc" disable="categories|category_fields|member_data"}
						<li id="{url_title}">
							<h3>{title}</h3>
							<h4>Bio</h4>
							{authorBio}
							<h4>Articles</h4>
							<ul>
								{reverse_related_entries orderby="title"}
									<li>	
										{if weblog == "Shotgun Reviews"}
											<a href="{site_url}shotgun_review/{url_title}">{title}</a>
											
										{if:elseif weblog == "Reviews"}
											<a href="{site_url}review/{url_title}">{title}</a>
										{if:else}
											<a href="{site_url}feature/{url_title}">{title}</a>
										{/if}
									</li>
								{/reverse_related_entries}
							</ul>
						</li>
					{/exp:weblog:entries}
					</ul>		
			</div>
			<!-- #colTwo -->		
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
