<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Include HTMLPurifier
require_once(APPPATH.'third_party/htmlpurifier/library/HTMLPurifier.auto.php');

class Htmlpurifier {

    protected $purifier;

    public function __construct($config = [])
    {
        // Create default configuration
        $configObj = HTMLPurifier_Config::createDefault();

        // Example: allow basic HTML tags
        $configObj->set('HTML.Allowed', 'p,b,strong,i,em,u,a[href|title],ul,ol,li,br,img[src|alt|width|height]');

        // Apply custom config if passed
        if(!empty($config) && is_array($config)){
            foreach ($config as $key => $value) {
                // Only set if directive exists to avoid deprecated warnings
                if(defined('HTMLPurifier_ConfigSchema')) {
                    $configObj->set($key, $value);
                }
            }
        }

        // Create purifier object
        $this->purifier = new HTMLPurifier($configObj);
    }

    public function purify($html)
    {
        return $this->purifier->purify($html);
    }
}
