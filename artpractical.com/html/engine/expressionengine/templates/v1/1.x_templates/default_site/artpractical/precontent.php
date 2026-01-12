<div id="precontent">
	<table id="panelNews" cellpadding="0" cellspacing="0" border="0">
		<tr>
			<td>
				{exp:weblog:entries weblog="news" orderby="date" sort="desc" dynamic="off" limit="1" disable="categories|category_fields|member_data"}
					{newsSummary}
				{/exp:weblog:entries}
			</td>
			<td class="spacer"></td>
			<td>
				{exp:weblog:entries weblog="news" orderby="date" sort="desc" offset="1" dynamic="off" limit="1" disable="categories|category_fields|member_data"}
					{newsSummary}
				{/exp:weblog:entries}
			</td>
		</tr>
	</table>
	<ul>
		<li><a href="http://www.facebook.com/artpractical"><img src="{site_url}images/icon-facebook.png" alt=""></a></li>
		<li><a href="http://twitter.com/artpractical"><img src="{site_url}images/icon-twitter.png" alt="Twitter"></a></li>
		<li><a href="{site_url}rss/issues/"><img src="{site_url}images/icon-rss.png" alt="Issues RSS Feed"></a></li>
		<li><a href="{site_url}atom/issues/"><img src="{site_url}images/icon-atom.png" alt="Issues Atom Feed"></a></li>
		<li><a href="http://feeds2.feedburner.com/happenstand/sanfrancisco/"><img src="{site_url}images/icon-rss.png" alt="Events RSS Feed"></a></li>
	</ul>
</div>
