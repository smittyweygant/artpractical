<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Filter by events_range
 *
 * @package        low_search
 * @author         Lodewijk Schutte ~ Low <hi@gotolow.com>
 * @link           http://gotolow.com/addons/low-search
 * @copyright      Copyright (c) 2014, Low
 */
class Low_search_filter_events_ranges extends Low_search_filter {

	/**
	 * Current collections
	 */
	private $_collections = array();
	private $_collections_entry_ids = array();
	private $_ranges = array('today', 'oneday', 'openingsoon', 'closingsoon', 'onview');

	public function filter($entry_ids)
	{
		
		// --------------------------------------
		// Get event range
		// --------------------------------------

		$range = $this->params->get("events_range");

		// --------------------------------------
		// Bail out if there are no range
		// --------------------------------------

		if (!$range)  return $entry_ids;
		
		
		// --------------------------------------
		// Bail out if there are is not supported range
		// --------------------------------------

		if (!in_array($range, $this->_ranges)) return $entry_ids;

		// --------------------------------------
		// Log it
		// --------------------------------------
		$this->_log('Applying: '.__CLASS__.' range: '.$range);
		
		// --------------------------------------
		// Set internal collections array based on param
		// --------------------------------------
		$this->_collections = ($cols = $this->params->get('collection'))
			? ee()->low_search_collection_model->get_by_param($cols)
			: array();

		// If no entry ids were given, limit to all in collection
		if (!$entry_ids && $this->_collections)
		{
			//Get collections entry_ids
			ee()->db->select('entry_id')
				->from(ee()->low_search_index_model->table())
				->where_in('collection_id', low_flatten_results($this->_collections, 'collection_id'));
	
			$query = ee()->db->get();
	
			//Store current collections entry_ids
			$this -> _collections_entry_ids = low_flatten_results($query->result_array(), 'entry_id');
		} else {
			$this -> _collections_entry_ids	= $entry_ids;		
		}

		//If no limiter, return $entry_ids
		if(!$this -> _collections_entry_ids){
			$this->_log('Search by events ranges: No limit by entries.');
			
			return $entry_ids;
		}

		// --------------------------------------
		// Get entries from low_events table 
		// --------------------------------------		

		$today = new DateTime();

		$tomorrow = new DateTime();
		$tomorrow -> add(new DateInterval('P1D'));
		
		$six_days_from_now = new DateTime();
		$six_days_from_now -> add(new DateInterval('P6D'));


		ee()->db->select('entry_id')
		        ->from('low_events')
 		        ->where_in('entry_id', $this -> _collections_entry_ids); // Limit by collections entry_ids

		switch($range){
			case 'today':
		        ee()->db->where('start_date', $today -> format('Y-m-d'));
				ee()->db->order_by("end_date", "asc");
			break;
			case 'oneday':
			
		        ee()->db->where('start_date', 'end_date', FALSE);
		        ee()->db->where('start_date >= ', $today -> format('Y-m-d'));
		        ee()->db->where('end_date <= ', $six_days_from_now -> format('Y-m-d'));
				ee()->db->order_by("end_date", "asc");

			break;
			case 'openingsoon':

		        ee()->db->where('start_date >= ', $tomorrow -> format('Y-m-d'));
		        ee()->db->where('start_date <= ', $six_days_from_now -> format('Y-m-d'));
				ee()->db->order_by("end_date", "asc");

			break;
			case 'closingsoon':

		        ee()->db->where('start_date !=', 'end_date', FALSE);
		        ee()->db->where('end_date >= ', $today -> format('Y-m-d'));
		        ee()->db->where('end_date <= ', $six_days_from_now -> format('Y-m-d'));
				ee()->db->order_by("end_date", "asc");

			break;
			case 'onview':

		        ee()->db->where('start_date <= ', $today -> format('Y-m-d'));
		        ee()->db->where('end_date >= ', $today -> format('Y-m-d'));
				ee()->db->order_by("end_date", "asc");

			break;
		}

/*
echo ee()->db->_compile_select();
die();
*/
		$query = ee()->db->get();
		

		//No results
		if ($query->num_rows == 0)
		{
			$this->_log('Search by events ranges: No results.');
		}

/*
		echo $range;
		echo '<pre>';
		print_r(array_unique(low_flatten_results($query->result_array(), 'entry_id')));
		echo '</pre>';		
		die();
*/
		
		//Return entry ids
		return array_unique(low_flatten_results($query->result_array(), 'entry_id'));
	}

	public function fixed_order()
	{
		return TRUE;
	}

	// --------------------------------------------------------------------

	/**
	 * Results: remove rogue {low_search_events_range:...} vars
	 */
	public function results($query)
	{
		$this->_remove_rogue_vars('events_range:');
		return $query;
	}
}
// End of file lsf.events_ranges.php
