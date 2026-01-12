{assign_variable:my_weblog="issues"}
{assign_variable:my_template_group="artpractical"}
 
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template 
    title="Events"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts_events"}
<script type="text/javascript">
	jQuery().ready(function(){
		jQuery('#colTwo').accordion({
			header: '.anchor',
			autoheight: false,
			active: '<?php if ($_POST["selected"] != "") echo "#anchor" . $_POST["selected"]; else echo "#anchorOpening"; ?>',
		});
	});
</script>
</head>

<body id="bodyEvents" class="bodyEvents">

<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}

	<div id="main">
		<div id="content">
			<div id="colOne">
				<h2>Picks</h2>
				<div class="panelEvents">
					{exp:ano_xml_parser:fetch source='http://api.happenstand.com/v1/events/picks?api_key=6cb3d6c6ad54b77d7f43743f9d72b1212017e568175a7b10301b7ba1b5f1bcb8&loc=1&length=9&format=xml' refresh='30' parent_tag='events' child_tag='event'}
						<div class="event">	

							{if event_image_id != ""}
								<a href="../event_detail_js/{event_id}/"><img src="{event_image_dir}{event_image_id}_t.{event_image_ext}" alt=""></a>
							{/if}
							{if event_people != ""}
								<h5 class="eventPeople">{event_people}</h5>
							{/if}
							<h4><a href="../event_detail_js/{event_id}/">{event_name} @</a></h4>
							<h5>{event_places}</h5>
							<h5>{event_date_display}</h5>
						</div>  

					{/exp:ano_xml_parser:fetch}
				</div>
				<h3>About Happenstand</h3> 
				<div id="panelAboutHs">
					
					<p>
						The preeminent Bay Area arts calendar, Happenstand was established in early 2008. It features a calendar with openings and lectures, list of exhibitions on view, maps locating venues, and a comprehensive archive of previous listings. Through Happenstand, Art Practical will provide readers with seamless integration between events and reviews. 
					</p>
					<p>
						To list your events and exhibitions on Happenstand: <a href="http://www.happenstand.com/suggest" onclick="target='newwindow'">http://www.happenstand.com/suggest</a>
					</p>

				</div>

			</div>
			<!-- #colOne -->
	
			<div id="colTwo" class="basic">

				<a class="anchor" id="anchorOpening">Opening</a>
				<div class="wrapEvents">
					<div class="panelEvents">
						{exp:ano_xml_parser:fetch source='http://api.happenstand.com/v1/events/start?api_key=6cb3d6c6ad54b77d7f43743f9d72b1212017e568175a7b10301b7ba1b5f1bcb8&loc=1&days=14&length=12&format=xml' refresh='30' parent_tag='events' child_tag='event'}
						<div class="event">	

							{if event_image_id != ""}
								<a href="../event_detail_js/{event_id}/"><img src="{event_image_dir}{event_image_id}_t.{event_image_ext}" alt=""></a>
							{/if}
							{if event_people != ""}
								<h5 class="eventPeople">{event_people}</h5>
							{/if}
							<h4><a href="../event_detail_js/{event_id}/">{event_name}</a></h4>
							<h5>{event_places}</h5>
							<h5>{event_date_display}</h5>
						</div>  
						{/exp:ano_xml_parser:fetch}
					</div> 
				</div>
				<a class="anchor" id="anchorClosing">Closing</a>
				<div class="wrapEvents">
					<div class="panelEvents">
						{exp:ano_xml_parser:fetch source='http://api.happenstand.com/v1/events/end?api_key=6cb3d6c6ad54b77d7f43743f9d72b1212017e568175a7b10301b7ba1b5f1bcb8&loc=1&days=14&length=6&format=xml' refresh='30' parent_tag='events' child_tag='event'}
						<div class="event">	

							{if event_image_id != ""}
								<a href="../event_detail_js/{event_id}/"><img src="{event_image_dir}{event_image_id}_t.{event_image_ext}" alt=""></a>
							{/if}
							{if event_people != ""}
								<h5 class="eventPeople">{event_people}</h5>
							{/if}
							<h4><a href="../event_detail_js/{event_id}/">{event_name}</a></h4>
							<h5>{event_places}</h5>
							<h5>{event_date_display}</h5>
						</div>  
						{/exp:ano_xml_parser:fetch}
					</div> 
				</div>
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
