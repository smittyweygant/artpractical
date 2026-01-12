<?php

/**
 * Environment Declaration
 * 
 * This switch statement sets our environment. The environment is used primarily
 * in our custom config file setup. It is also used, however, in the front-end
 * index.php file and the back-end admin.php file to set the debug mode
 * 
 * @package    Focus Lab Master Config
 * @version    1.1.1
 * @author     Focus Lab, LLC <dev@focuslabllc.com>
 */
error_reporting(E_ALL);
ini_set('display_errors', FALSE);
ini_set('display_startup_errors', FALSE);
if ( ! defined('ENV'))
{
	switch (strtolower($_SERVER['HTTP_HOST'])) {
		case 'www.artpractical.org' :
			define('ENV', 'prod');
			define('ENV_FULL', 'Production');
			define('ENV_DEBUG', FALSE);
		break;

		case 'artpractical.smittyweygant.com' :
			define('ENV', 'prod');
			define('ENV_FULL', 'Production');
			define('ENV_DEBUG', FALSE);
		break;

		case 'www.artpractical.com' :
			define('ENV', 'prod');
			define('ENV_FULL', 'Production');
			define('ENV_DEBUG', FALSE);
		break;
		
		case '127.0.0.1:8888' :
		case 'localhost:8888' :
			define('ENV', 'dev');
			define('ENV_FULL', 'SWLocalDev');
			define('ENV_DEBUG', FALSE);
		break;

		default :
			define('ENV', 'prod');
			define('ENV_FULL', 'Local');
			define('ENV_DEBUG', FALSE);
		break;
	}
}

/* End of file config.env.php */
/* Location: ./config/config.env.php */
