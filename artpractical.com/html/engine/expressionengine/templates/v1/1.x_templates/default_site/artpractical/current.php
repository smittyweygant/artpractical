{assign_variable:my_weblog="issues"}
{assign_variable:my_template_group="artpractical"}

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset={charset}">
{exp:lg_better_meta_pl:template 
    url_title="{segment_2}"
}
<link rel='stylesheet' type='text/css' media='all' href='{site_url}screen/'>
{embed="artpractical/scripts"}
</head>

<body id="bodyIssue">
<div id="wrapper">
	<div id="header">
		{embed="artpractical/navigation"}
	</div>
	{embed="artpractical/precontent"}
	<div id="main">

		<div id="content">

			{exp:weblog:entries weblog="{my_weblog}" limit="1" disable="categories|category_fields|member_data" dynamic="off"}

				<div class="wrapH2">
					<h2><span>{issueNumber} / </span> 
					{if IssueHTMLTitle != "" }
						{IssueHTMLTitle}
						{if:else}{title}
					{/if}
					</h2>
					<!-- AddThis Button BEGIN -->
					<div class="addthis_toolbox addthis_default_style">
						<a href="http://www.addthis.com/bookmark.php?v=250&amp;username=xa-4bd0b41629c3747a" class="addthis_button_compact">Share</a>
					</div>
					<script type="text/javascript" src="http://s7.addthis.com/js/250/addthis_widget.js#username=xa-4bd0b41629c3747a"></script>
					<!-- AddThis Button END -->		
				</div>

				<div id="panelFeatures" class="clearfix">
				<ul class="clearfix" id="issueFeatures">
				{related_entries id="issueFeatureOne"}
					<h3>Features</h3>
					<li>
						<div id="featureOne">
								<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
								<h4><a href="{title_permalink='feature''}">{title}</a></h4>
								<span class="featureAuthor">by {featureAuthor}</span>
								<span>{featureExcerpt}</span>
								<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
						</div>
					</li>
					{if no_related_entries}
	                        	{/if}
				{/related_entries} 

				{related_entries id="issueFeatureTwo"}
					<li class="nomargin">
						<div id="featureTwo">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
						</div>
					</li>
					{if no_related_entries}
	                            	{/if}
                            	
				{/related_entries} 

				{related_entries id="issueFeatureThree"}
					<li>
					<div id="featureOne">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
					</div>
					</li>
					{if no_related_entries}
	                            	{/if}
                    		{/related_entries}

				{related_entries id="issueFeatureFour"}
					<li class="nomargin">
					<div id="featureTwo">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
					</div>
					</li>
					{if no_related_entries}
	                            	{/if}                            	
				{/related_entries}                            	

				{related_entries id="issueFeatureFive"}
					<li>
					<div id="featureOne">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
					</div>
					</li>
					{if no_related_entries}
	                            	{/if}
                            	
				{/related_entries} 

				{related_entries id="issueFeatureSix"}
					<li class="nomargin">
					<div id="featureTwo">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
					</div>
					</li>
					{if no_related_entries}
	                            	{/if}
                    		{/related_entries}

				{related_entries id="issueFeatureSeven"}
					<li>
					<div id="featureOne">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
					</div>
					</li>
					{if no_related_entries}
	                            	{/if}                            	
				{/related_entries}

				{related_entries id="issueFeatureEight"}
					<li class="nomargin">
					<div id="featureTwo">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
					</div>
					</li>
					{if no_related_entries}
	                            	{/if}
                    		{/related_entries}

				{related_entries id="issueFeatureNine"}
					<li>
					<div id="featureOne">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
					</div>
					</li>
					{if no_related_entries}
	                            	{/if}                            	
				{/related_entries}

				{related_entries id="issueFeatureTen"}
					<li class="nomargin">
					<div id="featureTwo">
							<a href="{title_permalink='feature''}"><img src="{featureImageOne}" alt="{title}"></a>
							<h4><a href="{title_permalink='feature''}">{title}</a></h4>
							<span class="featureAuthor">by {featureAuthor}</span>
							<span>{featureExcerpt}</span>
							<h6><a href="{title_permalink='feature''}" class="featureMore">More&nbsp;&#187;</a></h6>
					</div>
					</li>
					{if no_related_entries}
	                            	{/if}
                    		{/related_entries}

				{related_entries id="issueFeatureOne"}
					</div>
					</ul>
					<!-- #panelFeatures -->
					{if no_related_entries}
                    			{/if}
				{/related_entries} 

			{if featuresOnly != "No Reviews" AND featuresOnly != "No Reviews OR Shotguns"}
				{related_entries id="issueReviewOne"}
					<div id="panelReviews">
							<h3>Reviews</h3>
				 
	
					<ul id="issueReviews" class="clearfix">
				{/related_entries}
					{related_entries id="issueReviewOne"}
						<li>
							
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
				 				<h5 class="reviewAuthor">{reviewAuthor}</h5>
								 <h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						</li>
						{if no_related_entries}
	                    {/if}
						{/related_entries} 
				
						{related_entries id="issueReviewTwo"}
							<li class="nomargin">
									<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
					 				<h5 class="reviewAuthor">{reviewAuthor}</h5>
					 				<h4><a href="{title_permalink='review'}">{title}</a></h4>
									{if reviewShowDateStart != ""}
									<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
									{/if}
									{if reviewGallery != ""}
					 				<h5>{reviewGallery}</h5>
					 				{/if}
					 				{if reviewArtist != ""}
					 				<h5>{reviewArtist}</h5>
					 				{/if}
								<!-- #panelReviews --> 
							</li>
						{if no_related_entries}
	                    {/if}
						{/related_entries}
						
						{related_entries id="issueReviewThree"}
						<li>
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
				 				<h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						</li>
						{if no_related_entries}
	                    {/if}
						{/related_entries}
						{related_entries id="issueReviewFour"}
						<li class="nomargin">
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
								 <h5 class="reviewAuthor">{reviewAuthor}</h5>
				 				<h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						</li>
						{if no_related_entries}
	                    {/if}
						{/related_entries}
								
						{related_entries id="issueReviewFive"}
						<li>
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
				 				<h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						</li>
						{if no_related_entries}
	                    {/if}
						{/related_entries}
						{related_entries id="issueReviewSix"}
						<li class="nomargin">
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
				 				<h5 class="reviewAuthor">{reviewAuthor}</h5>
								 <h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						</li>
						{if no_related_entries}
	                    {/if}
						{/related_entries}
						{related_entries id="issueReviewSeven"}
						<li>
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
				 				<h5 class="reviewAuthor">{reviewAuthor}</h5>
								 <h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						{/related_entries}
						{if no_related_entries}
						{/if}							
						</li>

						{related_entries id="issueReviewEight"}
						<li class="nomargin">
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
				 				<h5 class="reviewAuthor">{reviewAuthor}</h5>
								 <h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						{/related_entries}
						{if no_related_entries}
						{/if}							
						</li>	
						
						{related_entries id="issueReviewNine"}
						<li class="nomargin">
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
				 				<h5 class="reviewAuthor">{reviewAuthor}</h5>
								 <h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						{/related_entries}
						{if no_related_entries}
						{/if}							
						</li>
						
						{related_entries id="issueReviewTen"}
						<li class="nomargin">
								<a href="{title_permalink='review'}"><img src="{reviewThumb}" alt="{title}"></a>
				 				<h5 class="reviewAuthor">{reviewAuthor}</h5>
								 <h4><a href="{title_permalink='review'}">{title}</a></h4>
								{if reviewShowDateStart != ""}
								<h5>{reviewShowDateStart format="%M %d"} - {reviewShowDateEnd format="%M %d"}</h5>
								{/if}
								{if reviewGallery != ""}
				 				<h5>{reviewGallery}</h5>
				 				{/if}
				 				{if reviewArtist != ""}
				 				<h5>{reviewArtist}</h5>
				 				{/if}
						{/related_entries}
						{if no_related_entries}
						{/if}							
						</li>						
				{related_entries id="issueReviewOne"}
					</ul>
					</div>
					<!-- #panelReviews --> 
					{if no_related_entries}
                    {/if}
				{/related_entries} 
				
		{/if}

			{if featuresOnly != "No Reviews OR Shotguns" AND featuresOnly != "No Shotguns"}
				{related_entries id="issueShotgunOne"}
				<div id="panelShotgunreviews">
					<h3>Shotgun Reviews</h3>
					<ul id="issueShotgunreviews" class="clearfix">				
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
				{/related_entries} 
				{if no_related_entries}
				{/if}		
					{related_entries id="issueShotgunTwo"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
					{/related_entries} 
								
					{related_entries id="issueShotgunThree"}
						<li>
							<h5 class="reviewAuthor">{reviewAuthor}</h5>
							<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
							<h5>{reviewArtist}</h5>
						</li>
						{if no_related_entries}
						{/if}
					{/related_entries} 
					
					
					{related_entries id="issueShotgunFour"}
						<li class="nomargin">
							<h5 class="reviewAuthor">{reviewAuthor}</h5>
							<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
							<h5>{reviewArtist}</h5>
						</li>
						{if no_related_entries}
						{/if}
					{/related_entries} 
					
					{related_entries id="issueShotgunFive"}
						<li>
							<h5 class="reviewAuthor">{reviewAuthor}</h5>
							<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
							<h5>{reviewArtist}</h5>
						</li>
						{if no_related_entries}
						{/if}
					{/related_entries} 
					
					
					{related_entries id="issueShotgunSix"}
						<li class="nomargin">
							<h5 class="reviewAuthor">{reviewAuthor}</h5>
							<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
							<h5>{reviewArtist}</h5>
						</li>
						{if no_related_entries}
						{/if}
					{/related_entries} 


						{related_entries id="issueShotgunSeven"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunEight"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunNine"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTen"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunEleven"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwelve"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunThirteen"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunFourteen"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunFifteen"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunSixteen"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunSeventeen"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunEighteen"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunNineteen"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwenty"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentyOne"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentyTwo"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentyThree"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentyFour"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentyFive"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentySix"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentySeven"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentyEight"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunTwentyNine"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunThirty"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunThirtyOne"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunThirtyTwo"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunThirtyThree"}
							<li>
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 

						{related_entries id="issueShotgunThirtyFour"}
							<li class="nomargin">
								<h5 class="reviewAuthor">{reviewAuthor}</h5>
								<h4><a href="{title_permalink='shotgun_review'}">{title}</a></h4>
								<h5>{reviewArtist}</h5>
							</li>
							{if no_related_entries}
							{/if}
						{/related_entries} 
						</ul>
					</div>
				{/if}
			{/exp:weblog:entries}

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
