<?php
defined('BASEPATH') OR exit('No direct script access allowed');



$route['accommodation'] = 'accommodation/index';

$route['default_controller'] = 'welcome';
$route['(:any)'] = 'welcome/$1';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;
