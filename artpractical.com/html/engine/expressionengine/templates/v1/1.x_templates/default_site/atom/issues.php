{assign_variable:master_weblog_name="issues"}
{assign_variable:atom_feed_location="atom/issues/"}

{exp:rss:feed weblog="{master_weblog_name}"}

<?xml version="1.0" encoding="{encoding}"?>
<feed xmlns="http://www.w3.org/2005/Atom" xml:lang="{weblog_language}">

    <title type="text">{exp:xml_encode}Issues | Art Practical{/exp:xml_encode}</title>
    <subtitle type="text">{exp:xml_encode}{weblog_description}{/exp:xml_encode}</subtitle>
    <link rel="alternate" type="text/html" href="{weblog_url}" />
    <link rel="self" type="application/atom+xml" href="{site_url}atom/issues/" />
    <updated>{gmt_edit_date format='%Y-%m-%dT%H:%i:%sZ'}</updated>
    <rights>Copyright (c) {gmt_date format="%Y"}, Art Practical</rights>
    <generator uri="http://expressionengine.com/" version="{version}">ExpressionEngine</generator>
    <id>tag:{trimmed_url},{gmt_date format="%Y:%m:%d"}</id>

{exp:weblog:entries weblog="{master_weblog_name}" limit="15" rdf="off" dynamic_start="on" disable="member_data|trackbacks"}
    <entry>
      <title><![CDATA[{issueNumber} {title}]]></title>
      <link rel="alternate" type="text/html" href="{url_title_path=issue}" />
      <id>tag:{trimmed_url},{gmt_entry_date format="%Y"}:{relative_url}/{weblog_id}.{entry_id}</id>
      <published>{gmt_entry_date format="%Y-%m-%dT%H:%i:%sZ"}</published>
      <updated>{gmt_edit_date format='%Y-%m-%dT%H:%i:%sZ'}</updated>
      <author>
            <name>{author}</name>
      </author>
      <content type="html"><![CDATA[<img src="{issueImage}" alt=""><br>{issueDescription}]]></content>
    </entry>
{/exp:weblog:entries}

</feed>

{/exp:rss:feed}	
