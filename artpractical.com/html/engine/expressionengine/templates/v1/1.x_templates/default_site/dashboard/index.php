{assign_variable:my_weblog="features"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
{embed="artpractical/meta"}
<title>Art Practical - Editorial Dashboard</title>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
<link rel='stylesheet' type='text/css' media='all' href='{stylesheet={my_template_group}/screen}'>
{embed="artpractical/scripts"}
</head>

<body id="bodyDashboard">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	<div id="main">
	
		<div id="content">
		
		
		
			<div id="colOne">
				<h3>Features</h3>
				<ul>
					{exp:weblog:entries weblog="{my_weblog}" orderby="title" sort="asc" disable="member_data|trackbacks" dynamic="off"}
						<li>
							<a href="{title_permalink='feature'}">
								{title}
							</a>
							<p>
								{pubStatus}
							</p>
						</li>
					{/exp:weblog:entries}
				</ul>
			
			</div>
			<!-- #colOne -->
			
			<div id="colTwo">
				<h3>TBA</h3>
				<p>TBA</p>
			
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
