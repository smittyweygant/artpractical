<div id="navigation">
	<ul id="navLeft">
		{exp:weblog:entries weblog="issues" dynamic="off" orderby="date" sort="desc" limit="1" disable="categories|category_fields|member_data"}
			<li id="navIssues"><a href="{title_permalink='current'}">Current</a> /</li>
		{/exp:weblog:entries}	
		<li id="navEvents"><a href="{site_url}events/">Events</a> /</li>
		<li id="navNews"><a href="{site_url}news/">News</a> /</li>
		<li id="navPast"><a href="{site_url}past/">Past</a>/</li>
		<li id="navLetters"><a href="{site_url}letters_to_the_editor/">Letters</a></li>
		<li id="navTalking"><a href="{site_url}talking_cure/">Talking Cure</a> /</li>
		<li id="navContributors"><a href="{site_url}contributors">Contributors</a> /</li>
		<li id="navContribute"><a href="{site_url}about_contribute_support">Contribute</a></li>
	</ul>
	<ul id="navRight">
		<li id="navAbout"><a href="{site_url}about_contribute_support">About</a> /</li>
		<li id="navSupport"><a href="{site_url}about_contribute_support/#support">Support</a></li>
	</ul>
</div>
	<div id="search">
		{exp:search:simple_form no_result_page="search/noresults" search_in="everywhere"}
			<div>		
				<label for="keywords">Search:</label>
				<input type="text" name="keywords" id="keywords" class="inputSearch clear" value="Search" size="18" maxlength="100">
				<input type="submit" value="GO"  class="butSubmit submit">
			</div>
		{/exp:search:simple_form}
	</div>
<h1>
	<a href="{site_url}">
		<img src="{site_url}images/art-practical.png" alt="Art Practical">
	</a>
</h1>
