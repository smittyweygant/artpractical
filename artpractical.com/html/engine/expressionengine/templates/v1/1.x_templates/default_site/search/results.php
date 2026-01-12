{assign_variable:my_weblog="issues"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyIndex">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">	
			<h2>Search Results</h2>
			
			<table border="0" cellpadding="2" cellspacing="0" id="tableSearchResults">
				<tr>
					<td class="resultHeadTitle"><h4>{lang:title}</h4></td>
					<td class="resultHeadExcerpt"><h4>{lang:excerpt}</h4></td>
				</tr>		
				{exp:search:search_results}				
					<tr>
						<td class="resultTitle" valign="top">
							<b><a href="{auto_path}">{title}</a></b><br>
							{entry_date format="%m/%d/%y"}
						</td>
						<td class="resultExcerpt" valign="top">
							{excerpt}<br><a href="{auto_path}">{exp:trunchtml chars="70"}{auto_path}{/exp:trunchtml}</a>
						</td>
					</tr>
				{/exp:search:search_results}			
			</table>			
			{if paginate}		
				<div class='paginate'>					
					<span class='pagecount'>{page_count}</span>&nbsp; {paginate}				
				</div>
			{/if}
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
