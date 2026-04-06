<?php

class PxlPostNavigation_Widget extends Pxltheme_Core_Widget_Base{
    protected $name = 'pxl_post_navigation';
    protected $title = 'Case  Post Navigation';
    protected $icon = 'eicon-navigation-horizontal';
    protected $categories = array( 'pxltheme-core' );
    protected $params = '{"sections":[{"name":"section_content","label":"Content","tab":"content","controls":[{"name":"color","label":"Color","type":"color","selectors":{"{{WRAPPER}} .pxl-post-navigation a svg path":"stroke: {{VALUE}};"}},{"name":"color_hv","label":"Color Hover","type":"color","selectors":{"{{WRAPPER}} .pxl-post-navigation a:hover svg path":"stroke: {{VALUE}};"}},{"name":"border_width_outline_gradient","label":"Size","type":"slider","control_type":"responsive","size_units":["px"],"range":{"px":{"min":0,"max":300}},"selectors":{"{{WRAPPER}} .pxl-post-navigation a svg":"width: {{SIZE}}{{UNIT}} !important;"}}]}]}';
    protected $styles = array(  );
    protected $scripts = array(  );
}