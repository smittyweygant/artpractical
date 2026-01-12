{assign_variable:my_weblog="issues"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts_events"}
</head>

<body id="bodyIndex">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">
			<div id="colOne">
				<div class="panelIssue">			
					{exp:weblog:entries weblog="{my_weblog}" orderby="date" sort="desc" limit="1" disable="categories|category_fields|member_data"}
						<h2><a href="{title_permalink='current'}">Current Issue</a></h2>
						<h3><a href="{title_permalink='current'}"><span>{issueNumber} /</span> {if IssueHTMLTitle != "" }{IssueHTMLTitle}{if:else}{title}{/if}</a></h3>
						<a href="{title_permalink='current'}"><img src="{issueImage}" alt="{title}"></a>
						{issueDescription}
					{/exp:weblog:entries}
				</div>
				<h2>Previous Issues</h2>
				{exp:weblog:entries weblog="{my_weblog}" orderby="date" sort="desc" offset="1" limit="2" disable="categories|category_fields|member_data"}

				<div class="panelIssue">
						<h3><a href="{title_permalink='issue'}"><span>{issueNumber} /</span> {title}</a></h3>
						<h4>Features</h4>
						{related_entries id="issueFeatureOne"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureTwo"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureThree"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureFour"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureFive"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureSix"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureSeven"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureEight"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureNine"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueFeatureTen"}
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
						{/related_entries}

					{if featuresOnly != "No Reviews" AND featuresOnly != "No Reviews OR Shotguns"}
						<h4>Reviews</h4>
						{related_entries id="issueReviewOne"}
							<h4><a href="{title_permalink='review''}">{title}</a></h4>
						{/related_entries}
						{related_entries id="issueReviewTwo"}
							<h4><a href="{title_permalink='review''}">{title}</a></h4>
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
					{/if}

					{if featuresOnly != "No Reviews OR Shotguns" AND featuresOnly != "No Shotguns"}
						<h4>Shotgun Reviews</h4>
						{related_entries id="issueShotgunOne"}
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
					{/if}

				</div>
				{/exp:weblog:entries}

			</div>
			<!-- #colOne -->

			<div id="colTwo">
				<h2><a href="events/">Events</a></h2>
				<div class="panelEvents">
					<h3><a href="events/">Picks</a></h3>
					{exp:ano_xml_parser:fetch source='http://api.happenstand.com/v1/events/picks?api_key=6cb3d6c6ad54b77d7f43743f9d72b1212017e568175a7b10301b7ba1b5f1bcb8&loc=1&length=3&format=xml' refresh='0' 

parent_tag='events' child_tag='event'}

						<div class="event">

							{if event_image_id != ""}
								<a href="{site_url}events/event_detail_js/{event_id}/"><img src="{event_image_dir}{event_image_id}_t.{event_image_ext}" alt=""></a>
							{/if}
							{if event_people != ""}
								<h5 class="eventPeople">{event_people}</h5>
							{/if}
							<h4><a href="{site_url}events/event_detail_js/{event_id}/">{event_name}</a></h4>
							<h5>{event_places}</h5>
							<h5>{event_date_display}</h5>
						</div>  
					{/exp:ano_xml_parser:fetch}
					<h4><a href="{site_url}events/events_more/">See More</a></h4>
				</div> 

				<div class="panelEvents">
					<h3><a href="events/">Opening</a></h3>
					{exp:ano_xml_parser:fetch source='http://api.happenstand.com/v1/events/start?api_key=6cb3d6c6ad54b77d7f43743f9d72b1212017e568175a7b10301b7ba1b5f1bcb8&loc=1&days=14&length=3&format=xml' refresh='0' 

parent_tag='events' child_tag='event'}
	
						<div class="event">
	
							{if event_image_id != ""}
								<a href="{site_url}events/event_detail_js/{event_id}/"><img src="{event_image_dir}{event_image_id}_t.{event_image_ext}" alt=""></a>
							{/if}
							{if event_people != ""}
								<h5 class="eventPeople">{event_people}</h5>
							{/if}
							<h4><a href="{site_url}events/event_detail_js/{event_id}/">{event_name}</a></h4>
							<h5>{event_places}</h5>
							<h5>{event_date_display}</h5>
	
						</div>  
	
					{/exp:ano_xml_parser:fetch}
					<h4><a href="{site_url}events_more/">See More</a></h4>
				</div> 
	
				<div class="panelEvents">
					<h3><a href="events/#h2Closing">Closing</a></h3>
					{exp:ano_xml_parser:fetch source='http://api.happenstand.com/v1/events/end?api_key=6cb3d6c6ad54b77d7f43743f9d72b1212017e568175a7b10301b7ba1b5f1bcb8&loc=1&days=14&length=3&format=xml' refresh='0' 

parent_tag='events' child_tag='event'}
	
						<div class="event">
							{if event_image_id != ""}
								<a href="{site_url}events/event_detail_js/{event_id}/"><img src="{event_image_dir}{event_image_id}_t.{event_image_ext}" alt=""></a>
							{/if}
							{if event_people != ""}
								<h5 class="eventPeople">{event_people}</h5>
							{/if}
							<h4><a href="{site_url}events/event_detail_js/{event_id}/">{event_name}</a></h4>
							<h5>{event_places}</h5>
							<h5>{event_date_display}</h5>  
						</div>
					{/exp:ano_xml_parser:fetch}
					<form name="formClosing" action="{site_url}events/events_more/" method="post" id="formClosing">
						<input type="hidden" name="selected" value="Closing">
						<h4><a id="moreClosing" href="javascript: submitform()">See More</a></h4>
					</form> 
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
