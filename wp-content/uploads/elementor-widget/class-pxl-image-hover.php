<?php

class PxlImageHover_Widget extends Pxltheme_Core_Widget_Base{
    protected $name = 'pxl_image_hover';
    protected $title = 'BR Image Hover';
    protected $icon = 'eicon-parallax';
    protected $categories = array( 'pxltheme-core' );
    protected $params = '{"sections":[{"name":"section_content","label":"Content","tab":"content","controls":[{"name":"image","label":"Image","type":"media"},{"name":"image2","label":"Image Hover","type":"media"}]}]}';
    protected $styles = array(  );
    protected $scripts = array(  );
}