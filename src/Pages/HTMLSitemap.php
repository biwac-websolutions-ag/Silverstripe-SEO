<?php

namespace PlasticStudio\SEO\Pages;

use Page;
use SilverStripe\CMS\Model\SiteTree;
use PlasticStudio\SEO\Generators\SitemapGenerator;

class HTMLSitemap extends Page {

	private static $allowed_children = 'none';
	private static $singular_name = 'HTML Sitemap';
	private static $plural_name = 'HTML Sitemaps';
	private static $class_description = 'Adds an html sitemap generated from the site tree';
	private static $cms_icon_class = 'font-icon-sitemap';
	private static $table_name = 'HTMLSitemap';
	
	private static $db = [];

	private static $has_one = [];
	
	private static $defaults = [
		'ShowInMenus' => 0,
		'Sort' => 10000
	];

	public function getCMSFields()
	{
		$fields = parent::getCMSFields();
		$fields->removeByName('Content');
		return $fields;
	}

    public function getSitemap()
    {
        $generator = new SitemapGenerator();
        return $generator->getSitemapHTML();
    }

}