{assign_variable:my_weblog="staticPages"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template 
    title="About / Contribute / Support"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyAbout">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">
	
		<div id="content">	
			{exp:weblog:entries weblog="{my_weblog}" entry_id="16" orderby="date" sort="desc" limit="15" disable="categories|category_fields|member_data"}
				<div id="colOne">		
					{pageColOne}			
				</div>
				<!-- #colOne -->
				<div id="colTwo">	
					{pageColTwo}
				</div>
				<!-- #colTwo -->	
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
