<?php

class PxlTabPagination_Widget extends Pxltheme_Core_Widget_Base{
    protected $name = 'pxl_tab_pagination';
    protected $title = 'Case Tab Pagination';
    protected $icon = 'eicon-animation';
    protected $categories = array( 'pxltheme-core' );
    protected $params = '{"sections":[{"name":"content_alignment_section","label":"Content Alignment","tab":"content","controls":[{"name":"style","label":"Style","type":"select","options":{"style1":"Style 1"},"default":"style1"}]},{"name":"section_style_icon","label":"Icon","tab":"style","controls":[{"name":"bg_color","label":"Background Color Active","type":"color","selectors":{"{{WRAPPER}} .pxl-navigation-tab .pxl-tabs--title .pxl-item--title.active":"background-color: {{VALUE}} !important;"}},{"name":"tl_typography","label":"Typography","type":"typography","control_type":"group","selector":"{{WRAPPER}} .pxl-navigation-tab .pxl-tabs--title .pxl-item--title"}]}]}';
    protected $styles = array(  );
    protected $scripts = array(  );
}