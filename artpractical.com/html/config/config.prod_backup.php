<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Production config overrides & db credentials
 * 
 * Our database credentials and any environment-specific overrides
 * 
 * @package    Focus Lab Master Config
 * @version    1.1.1
 * @author     Focus Lab, LLC <dev@focuslabllc.com>
 */

$env_db['hostname'] = 'vm-mysql-05.cca.edu';
$env_db['username'] = 'approd';
$env_db['password'] = 'DhRyVb97VxnfYHxD7TsddXtz';
$env_db['database'] = 'artpractical_prod';

$env_config['allow_extensions'] = 'y';
$env_config['upload_preferences'] = array(
	1 => array(                                                            // ID of upload destination
		'name'        => 'V1',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/v1/', // Server path to upload directory
		'url'         => '/uploads/v1/'      // URL of upload directory
	),
	3 => array(                                                            // ID of upload destination
		'name'        => 'Ads',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/ads/', // Server path to upload directory
		'url'         => '/uploads/ads/'      // URL of upload directory
	),
	4 => array(                                                            // ID of upload destination
		'name'        => 'Product and Retail',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/products/', // Server path to upload directory
		'url'         => '/uploads/products/'      // URL of upload directory
	),
	5 => array(                                                            // ID of upload destination
		'name'        => 'TCQ',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/tcq/', // Server path to upload directory
		'url'         => '/uploads/tcq/'      // URL of upload directory
	),
	6 => array(                                                            // ID of upload destination
		'name'        => 'Documents',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.com/uploads/docs/', // Server path to upload directory
		'url'         => '/uploads/docs/'      // URL of upload directory
	),
	8 => array(                                                            // ID of upload destination
		'name'        => 'SR Archive',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/sra/', // Server path to upload directory
		'url'         => '/uploads/sra/'      // URL of upload directory
	),
	9 => array(                                                            // ID of upload destination
		'name'        => 'Events',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/events/', // Server path to upload directory
		'url'         => '/uploads/events/'      // URL of upload directory
	),
	10 => array(                                                            // ID of upload destination
		'name'        => 'Columns',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/columns/', // Server path to upload directory
		'url'         => '/uploads/columns/'      // URL of upload directory
	),
	11 => array(                                                            // ID of upload destination
		'name'        => 'Features',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/features/', // Server path to upload directory
		'url'         => '/uploads/features/'      // URL of upload directory
	),
	12 => array(                                                            // ID of upload destination
		'name'        => 'Issues',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/issues/', // Server path to upload directory
		'url'         => '/uploads/issues/'      // URL of upload directory
	),
	13 => array(                                                            // ID of upload destination
		'name'        => 'Reviews',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/reviews/', // Server path to upload directory
		'url'         => '/uploads/reviews/'      // URL of upload directory
	),
	14 => array(                                                            // ID of upload destination
		'name'        => 'Happenstand_v1',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/happenstand/', // Server path to upload directory
		'url'         => '/uploads/happenstand/'      // URL of upload directory
	),
	15 => array(                                                            // ID of upload destination
		'name'        => 'Pages',                          // Display name in control panel
		'server_path' => '/opt/www/artpractical.cca.edu/uploads/pages/', // Server path to upload directory
		'url'         => '/uploads/pages/'      // URL of upload directory
	)
	
);


/* End of file config.prod.php */
/* Location: ./config/config.prod.php */
