{assign_variable:master_weblog_name="reviews"}
{exp:rss:feed weblog="{master_weblog_name}"}

<?xml version="1.0" encoding="{encoding}"?>
<rss version="2.0"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
    xmlns:admin="http://webns.net/mvcb/"
    xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#"
    xmlns:atom="http://www.w3.org/2005/Atom"
    xmlns:content="http://purl.org/rss/1.0/modules/content/">
    <channel>
    
    <title>{exp:xml_encode}KQED Reviews | Art Practical{/exp:xml_encode}</title>
    <link>{weblog_url}</link>
    <description>{weblog_description}</description>
    <dc:language>{weblog_language}</dc:language>
    <dc:rights>Copyright (c) {gmt_date format="%Y"}, Art Practical</dc:rights>
    <dc:date>{gmt_date format="%Y-%m-%dT%H:%i:%s%Q"}</dc:date>
    <admin:generatorAgent rdf:resource="http://expressionengine.com/" />
    <atom:link href="{site_url}rss/issues/" rel="self" type="application/rss+xml" />

{exp:weblog:entries weblog="{master_weblog_name}" limit="20" rdf="off" dynamic_start="on" disable="member_data|trackbacks" }
    <item>
      <title><![CDATA[{title}
      	{reverse_related_entries weblog="issues" status="open" limit="1"}
          	
          	{if no_reverse_related_entries}
         	 ** Not Yet Live **
      		{/if}
    	{/reverse_related_entries}
      ]]></title>
      <link>{title_permalink=review}</link>
      <content:encoded><![CDATA[{reviewColOne} {reviewColTwo}]]></content:encoded>
      <description><![CDATA[
      	{exp:lg_better_meta_pl:template url_title="{url_title}"}
      		{description}
      	{/exp:lg_better_meta_pl:template}
      ]]></description>
      <author>
      	{related_entries id="reviewAuthorBio"}
      		{title}
      		{if no_related_entries}
      			{reviewAuthor}
      		{/if}
      	{/related_entries}
      </author>
      <dc:date>{gmt_entry_date format="%Y-%m-%dT%H:%i:%s%Q"}</dc:date>
    </item>  
	
{/exp:weblog:entries}
    
    </channel>
</rss>

{/exp:rss:feed}						
