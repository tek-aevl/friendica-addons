<?php

/**
 * Name: Ratioed
 * Description: Additional moderation user table with statistics about user behaviour
 * Version: 0.3
 * Author: Matthew Exon <http://mat.exon.name>
 */

use FastRoute\RouteCollector;
use Friendica\Addon\ratioed\RatioedPanel;
use Friendica\Core\Hook;
use Friendica\DI;

/**
 * Sets up the addon hooks and updates data in the database if needed
 */
function ratioed_install()
{
	Hook::register('moderation_users_tabs', 'addon/ratioed/ratioed.php', 'ratioed_users_tabs');
	Hook::register('route_collection', 'addon/ratioed/ratioed.php', 'ratioed_route_collection');

	DI::logger()->info("ratioed: installed");
}

/**
 * Registers the panel as module for /ratioed
 */
function ratioed_route_collection(RouteCollector $routeCollector)
{
	$routeCollector->addRoute(['GET', 'OPTIONS'], '/ratioed[/{action:help}]', RatioedPanel::class);
}

/**
 * @brief Adds additional users tab to the moderation panel
 *
 * @param array $arr Parameters, including "tabs" which is the list to modify, and "selectedTab", which is the currently selected tab ID
 */
function ratioed_users_tabs(array &$arr)
{
	DI::logger()->debug("ratioed: users tabs");

	array_push($arr['tabs'], [
		'label'     => DI::l10n()->t('Behaviour'),
		'url'       => 'ratioed',
		'sel'       => $arr['selectedTab'] == 'ratioed' ? 'active' : '',
		'title'     => DI::l10n()->t('Statistics about users behaviour'),
		'id'        => 'admin-users-ratioed',
		'accesskey' => 'r',
	]);
}
