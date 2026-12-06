<?php
// This file is generated. Do not modify it manually.
return array(
	'custom-pages-loop' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/custom-pages-loop',
		'version' => '0.1.0',
		'title' => 'Custom pages loop',
		'category' => 'widgets',
		'icon' => 'list-view',
		'description' => 'Displays a loop of pages.',
		'example' => array(
			
		),
		'attributes' => array(
			'perPage' => array(
				'type' => 'number',
				'default' => 20
			),
			'order' => array(
				'type' => 'string',
				'default' => 'asc'
			),
			'orderBy' => array(
				'type' => 'string',
				'default' => 'menu_order'
			),
			'parentId' => array(
				'type' => 'number',
				'default' => 0
			)
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'custom-pages-loop',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewStyle' => 'file:./style-view.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'global-alert' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/global-alert',
		'version' => '0.1.0',
		'title' => 'Custom global-alert',
		'category' => 'widgets',
		'icon' => 'info',
		'description' => 'Displays system global-alert',
		'example' => array(
			
		),
		'supports' => array(
			'inserter' => false,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'global-alert',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewStyle' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'homepage-slideshow' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/homepage-slideshow',
		'version' => '0.1.0',
		'title' => 'Custom homepage slideshow',
		'category' => 'widgets',
		'icon' => 'format-gallery',
		'description' => 'Displays custom homepage slideshow',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'homepage-slideshow',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewStyle' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'homepage-testimonials' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/homepage-testimonials',
		'version' => '0.1.0',
		'title' => 'Custom homepage testimonials',
		'category' => 'widgets',
		'icon' => 'testimonial',
		'description' => 'Displays custom homepage testimonials',
		'example' => array(
			
		),
		'supports' => array(
			'inserter' => false,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'homepage-testimonials',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewStyle' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'innerpage-testimonials' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/innerpage-testimonials',
		'version' => '0.1.0',
		'title' => 'Sanders system innerpage-testimonials',
		'category' => 'widgets',
		'icon' => 'testimonial',
		'description' => 'Displays system innerpage-testimonials',
		'example' => array(
			
		),
		'supports' => array(
			'inserter' => false,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'innerpage-testimonials',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'leaflet-map' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/leaflet-map',
		'version' => '0.1.0',
		'title' => 'Custom leaflet map',
		'category' => 'widgets',
		'icon' => 'location-alt',
		'description' => 'Displays custom leaflet map',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'leaflet-map',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewStyle' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'mega-menu' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/mega-menu',
		'version' => '0.1.0',
		'title' => 'Custom mega menu',
		'category' => 'widgets',
		'icon' => 'menu',
		'description' => 'Displays custom mega menu',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'custom-mega-menu',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewStyle' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'quicklaunch' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/quicklaunch',
		'version' => '0.1.0',
		'title' => 'Custom quicklaunch',
		'category' => 'widgets',
		'icon' => 'menu',
		'description' => 'Displays custom quicklaunch',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'quicklaunch',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewStyle' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'section-logos' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'theme-blocks/section-logos',
		'version' => '0.1.0',
		'title' => 'Custom section logos marquee',
		'category' => 'widgets',
		'icon' => 'format-gallery',
		'description' => 'Displays custom section logos marquee',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			),
			'spacing' => array(
				'blockGap' => true,
				'margin' => true,
				'padding' => true
			),
			'customClassName' => true,
			'className' => true
		),
		'textdomain' => 'section-logos',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'viewStyle' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
