Cufon.DOM.ready(function() {
	Cufon.replace(('#navigation ul li a'), { fontFamily: 'proxima nova', separate:'none', hover:true });
	Cufon.replace(('.panelEvents h3'), { separate:'none' });
	Cufon.replace(('#sidebarSubscribe h4'), { fontFamily: 'proxima nova', separate:'none' });
	Cufon.replace(('#panelFeatures h4'));
	Cufon.replace(('#bodyIndex h2'), { separate:'none' });
	Cufon.replace(('#bodyIndex .panelIssue h3'), { fontFamily: 'proxima nova', separate:'none' });
	Cufon.replace(('#bodyCurrent h2'), { fontFamily: 'proxima nova', separate:'none' });
	Cufon.replace(('#bodyCurrent h3'), { separate:'none' });
	Cufon.replace(('#bodyIssue h2'), { fontFamily: 'proxima nova', separate:'none' });
	Cufon.replace(('#bodyIssue h3'), { separate:'none' });
	Cufon.replace(('#bodyFeature h2'), { fontFamily: 'proxima nova', separate:'none' });
	Cufon.replace(('#bodyFeature #colOne h3'));
	Cufon.replace(('#bodyFeature #colTwo h3'));
	Cufon.replace(('#bodyReview h2'), { fontFamily: 'proxima nova', separate:'none' });
	Cufon.replace(('#bodyPast h2'), { separate:'none' });
	Cufon.replace(('#bodyPast h3'), { fontFamily: 'proxima nova', separate:'none' });
	Cufon.replace(('#bodyAbout h2'), { separate:'none' });
	Cufon.replace(('#bodyAbout h3'), { separate:'none' });
	Cufon.replace(('#bodyTalking h2'), { separate:'none' });
	Cufon.replace(('#bodyTalking h3'), { separate:'none' });
	Cufon.replace(('#bodyEvents h2'), { separate:'none' });
	Cufon.replace(('#bodyEventdetail h2'), { separate:'none' });
	Cufon.replace(('#bodyNews h2'), { separate:'none' });
	Cufon.replace(('#bodyWriters h2'), { separate:'none' });
	Cufon.replace(('#bodyLetters h2'), { separate:'none' });
	Cufon.replace(('#bodyWriters h3'), { separate:'none' });
	Cufon.replace(('#bodyContributors h2'), { separate:'none' });
	Cufon.replace(('#bodyContributors h3'), { separate:'none' });	
});

// Written by Jonathan Yarbor of Blazed Designs
// http://blazed-designs.com
// View FormClear Homepage: http://blog.blazed-designs.com/2009/06/12/jquery-plugin-clearform/
// Jquery plugin
// Follow me on twitter @blazedd

(function($){$.fn.formclear = function(opts){var defaults = {inactivecolor: '#666',activecolor: '#000000',emptyval: ""  };var opts = $.extend({}, defaults, opts);return this.each(function() {var obj = $(this);  var normalval;var allowedtext = $(this).is(':text') || $(this).is(':password') || $(this).is('textarea');if(allowedtext){var normalval = obj.val();obj.css('color',opts.inactivecolor);}obj.bind('click',function(){if(allowedtext){if(obj.val()==normalval){obj.val(opts.emptyval);obj.css('color',opts.activecolor);}}});obj.bind('blur',function(){if(allowedtext){if(obj.val()==opts.emptyval || !$.trim(obj.val()).length){obj.val(normalval);obj.css('color',opts.inactivecolor);}}});});};})(jQuery);


  jQuery().ready(function() {  
   jQuery('.clear').formclear(); 
  });
