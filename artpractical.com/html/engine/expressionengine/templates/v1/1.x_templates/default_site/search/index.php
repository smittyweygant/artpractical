{assign_variable:my_weblog="issues"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyIndex">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">
			{exp:search:advanced_form no_result_page="search/noresults" result_page="search/results" cat_style="nested"}
				<div id="searchAdvancedOne">
					<fieldset class="fieldset">
						<legend>{lang:search_by_keyword}</legend>					
						<input type="text" class="input" maxlength="100" size="40" name="keywords">		
						<div class="default">
							<select name="search_in">
								<option value="titles" selected="selected">{lang:search_in_titles}</option>
								<option value="entries">{lang:search_in_entries}</option>
								<option value="everywhere" >{lang:search_everywhere}</option>
							</select>					
						</div>						
						<div class="default">
							<select name="where">
								<option value="exact" selected="selected">{lang:exact_phrase_match}</option>
								<option value="any">{lang:search_any_words}</option>
								<option value="all" >{lang:search_all_words}</option>
								<option value="word" >{lang:search_exact_word}</option>
							</select>
						</div>					
					</fieldset>
					<table cellpadding='0' cellspacing='0' border='0'>
						<tr>
							<td valign="top">
								<div class="defaultBold">{lang:weblogs}</div>								
								<select id="weblog_id" name='weblog_id[]' class='multiselect' size='12' multiple='multiple' onchange='changemenu(this.selectedIndex);'>
									{weblog_names}
								</select>
										
							</td>
							<td valign="top" width="16">&nbsp;</td>
							<td valign="top">
								<div class="defaultBold">{lang:categories}</div>
								<select name='cat_id[]' size='12'  class='multiselect' multiple='multiple'>
									<option value='all' selected="selected">{lang:any_category}</option>
								</select>
									
							</td>
						</tr>
					</table>
				</div>
				<div id="searchAdvancedTwo">
					<fieldset class="fieldset">
						<legend>{lang:search_by_member_name}</legend>
						<input type="text" class="input" maxlength="100" size="40" name="member_name">
						<div class="default"><input type="checkbox" class="checkbox" name="exact_match" value="y">{lang:exact_name_match}</div>	
					</fieldset>		
					<fieldset class="fieldset">
						<legend>{lang:search_entries_from}</legend>
								
						<select name="date" style="width:150px">
							<option value="0" selected="selected">{lang:any_date}</option>
							<option value="1" >{lang:today_and}</option>
							<option value="7" >{lang:this_week_and}</option>
							<option value="30" >{lang:one_month_ago_and}</option>
							<option value="90" >{lang:three_months_ago_and}</option>
							<option value="180" >{lang:six_months_ago_and}</option>
							<option value="365" >{lang:one_year_ago_and}</option>
						</select>				
						<div class="default">
							<input type='radio' name='date_order' value='newer' class='radio' checked="checked">&nbsp;{lang:newer}
							<input type='radio' name='date_order' value='older' class='radio'>&nbsp;{lang:older}
						</div>
					</fieldset>			
					<fieldset class="fieldset">
						<legend>{lang:sort_results_by}</legend>			
						<select name="orderby">
							<option value="date" >{lang:date}</option>
							<option value="title" >{lang:title}</option>
							<option value="most_comments" >{lang:most_comments}</option>
							<option value="recent_comment" >{lang:recent_comment}</option>
						</select>			
						<div class="default">
							<input type='radio' name='sort_order' class="radio" value='desc' checked="checked"> {lang:descending}
							<input type='radio' name='sort_order' class="radio" value='asc'> {lang:ascending}
						</div>
					</fieldset>
				</div>
				
				<div class='searchSubmit'>	
					<input type='submit' value='Search' class='submit' />	
				</div>
			{/exp:search:advanced_form}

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

</body>
</html>
