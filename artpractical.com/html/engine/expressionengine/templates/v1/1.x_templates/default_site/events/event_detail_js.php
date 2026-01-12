{assign_variable:my_weblog="issues"}
{assign_variable:my_template_group="artpractical"}

<?php $id =$_SERVER['QUERY_STRING']; if (preg_match("/[0-9][0-9][0-9][0-9]/", $id, $output)) { $id = $output[0]; } ?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template 
    title="Event"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
<script type="text/javascript">
function nl2br (str, is_xhtml) {
// Converts newlines to HTML line breaks 
//
// version: 909.322
// discuss at: http://phpjs.org/functions/nl2br
// +   original by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
// +   improved by: Philip Peterson
// +   improved by: Onno Marsman
// +   improved by: Atli Þór
// +   bugfixed by: Onno Marsman
// +      input by: Brett Zamir (http://brett-zamir.me)
// +   bugfixed by: Kevin van Zonneveld (http://kevin.vanzonneveld.net)
// *     example 1: nl2br('Kevin\nvan\nZonneveld');
// *     returns 1: 'Kevin<br />\nvan<br />\nZonneveld'
// *     example 2: nl2br("\nOne\nTwo\n\nThree\n", false);
// *     returns 2: '<br>\nOne<br>\nTwo<br>\n<br>\nThree<br>\n'
// *     example 3: nl2br("\nOne\nTwo\n\nThree\n", true);
// *     returns 3: '<br />\nOne<br />\nTwo<br />\n<br />\nThree<br />\n'
	var breakTag = '';
	breakTag = '<br />';
	if (typeof is_xhtml != 'undefined' && !is_xhtml) {
		breakTag = '<br>';
	}
	return (str + '').replace(/([^>]?)\n/g, '$1'+ breakTag +'\n');
}
// This function adds line breaks to the HS event description
function addBreaks() { 
var oneTwo = document.getElementById("description").innerHTML;
var twoThree = nl2br(oneTwo, false);
document.getElementById("description").innerHTML = twoThree;
} 
</script>
</head>

<body id="bodyEventdetail">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">
			<div class="wrapH2">
				<h2>Event</h2>
				<!-- AddThis Button BEGIN -->
				<div class="addthis_toolbox addthis_default_style">
					<a href="http://www.addthis.com/bookmark.php?v=250&amp;username=xa-4bd0b41629c3747a" class="addthis_button_compact">Share</a>
				</div>
				<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#username=xa-4bd0b41629c3747a"></script>
				<!-- AddThis Button END -->		
			</div>
			<div id="event">
				{exp:ano_xml_parser:fetch source='http://api.happenstand.com/v1/events/detail?id=<?php print $id; ?>&api_key=6cb3d6c6ad54b77d7f43743f9d72b1212017e568175a7b10301b7ba1b5f1bcb8&format=xml' refresh='30' parent_tag='response' child_tag='event'}

					<h3>{event_name}</h3>
					<h4>{event_date_display}</h4>
					<h4>{event_places_place_name}</h4>
					{if event_images_image_id} 
						<div id="eventImage">
						<img src="{event_images_image_dir}{event_images_image_id}_m.jpg" alt="">
						<p class="caption">{event_images_image_caption}</p>
						</div>
					{/if}
					<div id="description">{event_description}</div>
	
					<h4 class="linkHs">Happenstand link: <a href="{event_url}" onclick="target='newwindow'">{event_url}</a></h4>
				{/exp:ano_xml_parser:fetch} 
			</div>
		</div>
		<!-- #content -->


		{embed="artpractical/sidebar"}

	</div>
	<!-- #main -->
	{embed="artpractical/footer"}

</div>
<!-- #wrapper -->
<script type="text/javascript">
window.onload = addBreaks;
</script>
</body>
</html>
