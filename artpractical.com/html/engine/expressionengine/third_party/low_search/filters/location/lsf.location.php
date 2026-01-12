<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Filter by venue location
 *
 * @package        low_search
 * @author         Lodewijk Schutte ~ Low <hi@gotolow.com>
 * @link           http://gotolow.com/addons/low-search
 * @copyright      Copyright (c) 2014, Low
 */
class Low_search_filter_location extends Low_search_filter {

	/**
	 * Current collections
	 */
	private $_collections = array();
	private $_collections_entry_ids = array();
	private $_locations = array('san francisco', 'oakland', 'berkeley', 'san jose', 'richmond', 'other');

	public function filter($entry_ids)
	{
		
		// --------------------------------------
		// Get event range
		// --------------------------------------

		$locations = $this->params->get("locations");

		// --------------------------------------
		// Bail out if there are no location
		// --------------------------------------

		if (!$locations) return $entry_ids;


		// --------------------------------------
		// Check locations
		
		$_locations = $this->_locations;
		
		$locations = array_filter(explode('|', $locations), function($location) use($_locations) {
			return $location && in_array($location, $_locations);
		});

		// --------------------------------------
		// Bail out if there are is not supported location
		// --------------------------------------

		if (empty($locations)) return $entry_ids;

		// --------------------------------------
		// Log it
		// --------------------------------------
		$this->_log('Applying: '.__CLASS__.' location: '.join(', ', $locations));
		

		//Get city field id
		$field_id = $this->_get_field_id('cf_venues_city');

		// --------------------------------------
		// Bail out if there are no field_id
		// --------------------------------------

		if(!$field_id) return $entry_ids;

		// --------------------------------------
		// Get venues
		// --------------------------------------
		ee()->db->select(array('entry_id', 'field_id_'.$field_id.' as city'))
			->from('channel_data');
			
		foreach($locations as $key => $location){

			if($key == 0){
				if($location == 'other'){
					ee()->db->where_not_in('field_id_'.$field_id, array('san francisco', 'oakland', 'berkeley', 'san jose', 'richmond'));
				} else {
					ee()->db->where_in('field_id_'.$field_id, $location);													
				}
			} else {
				if($location == 'other'){
					ee()->db->or_where_not_in('field_id_'.$field_id, array('san francisco', 'oakland', 'berkeley', 'san jose', 'richmond'));
				} else {
					ee()->db->or_where_in('field_id_'.$field_id, $location);				
				}
			}
		}
/*
echo ee()->db->_compile_select();
die();			
*/

		$query = ee()->db->get();
		
		
		$venues = low_flatten_results($query->result_array(), 'entry_id');

		// --------------------------------------
		// Bail out if there are no venues
		// --------------------------------------
		if(empty($venues)) return $entry_ids;

		//Prefix fields
		$prefix = (version_compare(APP_VER, '2.6.0', '<')) ? 'rel_' : '';

		//Get entry_ids from relationships table
		ee()->db->select($prefix.'parent_id as entry_id')
	        ->from('relationships')
	        ->where_in($prefix.'child_id', $venues);

		if($entry_ids){
		    ee()->db->where_in($prefix.'parent_id', $entry_ids); // Limit by entry_ids			
		}

		$query = ee()->db->get();

		//No results
		if ($query->num_rows == 0)
		{
			$this->_log('Search by location: No results.');
		}
		
/*
		echo '<pre>';
		print_r(array_unique(low_flatten_results($query->result_array(), 'entry_id')));
		echo '</pre>';		
		die();
*/		
		
		//Return entry ids
		return array_unique(low_flatten_results($query->result_array(), 'entry_id'));
	}

/*
	public function fixed_order()
	{
		return TRUE;
	}
*/

	// --------------------------------------------------------------------

	/**
	 * Results: remove rogue {location:...} vars
	 */
	public function results($query)
	{
		$this->_remove_rogue_vars('locations:');
		return $query;
	}
}
// End of file lsf.location.php
