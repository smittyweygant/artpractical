{assign_variable:my_weblog="news"}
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

<body id="bodyNews">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">
			<div class="wrapH2">
				<h2>News</h2>
				<!-- AddThis Button BEGIN -->
				<div class="addthis_toolbox addthis_default_style">
					<a href="http://www.addthis.com/bookmark.php?v=250&amp;username=xa-4bd0b41629c3747a" class="addthis_button_compact">Share</a>
				</div>
				<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#username=xa-4bd0b41629c3747a"></script>
				<!-- AddThis Button END -->		
			</div>
			
			{exp:weblog:entries weblog="{my_weblog}" limit="20" dynamic="off" disable="categories|category_fields|member_data" paginate="bottom"}
				{if count == "1"}<ul id="ulNews">{/if}
				<li>
					<h4>{entry_date format="%m/%d/%Y"}</h4>
					<div class="newsSummary">
						{newsSummary} 
					</div>
					<div class="newsContent">
						{newsContent} 
					</div>
				</li>
				{if count == total_results}</ul>{/if}
				 {paginate}
					<p>Page {current_page} of {total_pages} pages {pagination_links}</p>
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
