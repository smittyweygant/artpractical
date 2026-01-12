{assign_variable:ad_weblog="adplacement"}
{assign_variable:ad_template_group="artpractical"}
<div id="sidebar">
	<div id="sidebarSubscribe">
		<h4>Subscribe to Newsletter</h4>
		{exp:mailinglist:form list="ap_list"}
			<div>
			<input type="text" name="email" class="inputEmail" value="{email}">
			<input type="submit" value="GO" class="butSubmit">
			</div>
		{/exp:mailinglist:form}
		
	</div>
	<div id="sidebarAds">
	{exp:weblog:entries weblog="{ad_weblog}" orderby="ad_location" sort="asc" limit="15" disable="categories|category_fields|member_data" cache="no" dynamic="off"}
	{reverse_related_entries orderby="random" limit="1" cache="no"}
		<a href="http://{ad_url}" onclick="target='newwindow'"><img src="{ad_image}" alt="{title}"></a>
		{if no_reverse_related_entries}
		{/if}
	{/reverse_related_entries}
	{/exp:weblog:entries}
	</div>
</div>
