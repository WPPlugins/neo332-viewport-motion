<?php
/**
 * Plugin Name: Neo332 Viewport Motion
 * Description: Adds lightweight scroll reveal animations to headings, images, and content blocks.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: neo332
 * License: GPL-2.0-or-later
 * Text Domain: neo332-viewport-motion
 */


if (!defined('ABSPATH')) {
  exit;
}

require_once __DIR__ . '/classes/Plugin.php';


$plugin = new neo332_viewport_motion_Plugin(__FILE__);