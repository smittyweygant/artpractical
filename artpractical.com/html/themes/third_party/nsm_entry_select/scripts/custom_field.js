(function($){
	
	$('.nsm_entry_select_autocomplete').each(function(){
		
		var self = $(this),
			self_id = this.id,
			field = self.parents('.publish_nsm_entry_select'),
			field_id = self_id.replace('_search', ''),
			results = field.find('.nsm_entry_select_results'),
			url = Nsm_entry_select.action_url + '&config=' + self.attr('data-config');
		
		self.autocomplete(url, {
			width: 260,
			selectFirst: false,
			formatItem: function(data, i, n, value) {
				return data[1] + ' (' + data[2] + ')';
			},
			formatResult: function(data, value) {
				return data[1];
			}
		});
		
		self.result(function(event, data, formatted) {
			var error_msg = results.find('.error');
			if (error_msg.length > 0) {
				error_msg.hide();
			}
			var duplicates = results.find("input[value='" + data[0] + "']");
			if (data && duplicates.length == 0) {
				var result = '<label><input type="checkbox" name="' + field_id + '[]" value="' + data[0] + '" checked="checked" /> ' + data[1] + ' (' + data[2] + ')</label>';
				results.append(result);
				self.val('');
			}
		});
		
	});
	
})(jQuery);
