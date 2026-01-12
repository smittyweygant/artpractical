{assign_variable:my_weblog="authors"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template 
	title="Writers"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyWriters">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">
		<div id="content">	
			<h2>Contributors</h2>	
			<div id="colOne">
				<h3>Writers</h3>
				<ul>
					{exp:weblog:entries weblog="{my_weblog}" orderby="title" sort="asc" disable="categories|category_fields|member_data" dynamic="off"}
						<li>
							<a href="{title_permalink='writer'}">
								{title}
							</a>
						</li>
					{/exp:weblog:entries}
				</ul>
			
			</div>
			<!-- #colOne -->
			
			<div id="colTwo">
				<h3>Writer</h3>
				<p>Please select a writer from the list.</p>		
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
