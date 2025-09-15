<?php
// This file is generated. Do not modify it manually.
return array(
	'banner' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'pizzle/banner',
		'version' => '0.1.0',
		'title' => 'Banner',
		'category' => 'widgets',
		'icon' => 'buddicons-community',
		'description' => 'Custom Banner Block',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'showBanner' => array(
				'type' => 'boolean',
				'default' => true
			),
			'bannerBg' => array(
				'type' => 'string',
				'default' => '#FF0000'
			)
		),
		'textdomain' => 'pizzle',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'demo' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'pizzle/demo',
		'version' => '0.1.0',
		'title' => 'Demo',
		'category' => 'widgets',
		'icon' => 'admin-media',
		'description' => 'Demo Block for Learning Purposes....',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'showInFE' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'textdomain' => 'pizzle',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	)
);
