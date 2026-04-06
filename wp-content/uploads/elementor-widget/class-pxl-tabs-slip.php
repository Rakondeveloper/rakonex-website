<?php

class PxlTabsSlip_Widget extends Pxltheme_Core_Widget_Base{
    protected $name = 'pxl_tabs_slip';
    protected $title = 'BR Tabs Slip';
    protected $icon = 'eicon-tabs';
    protected $categories = array( 'pxltheme-core' );
    protected $params = '{"sections":[{"name":"section_layout","label":"Layout","tab":"layout","controls":[{"name":"layout","label":"Templates","type":"layoutcontrol","default":"1","options":{"1":{"label":"Layout 1","image":"https:\/\/rakonex.com\/wp-content\/themes\/garseo\/elements\/templates\/pxl_tabs_slip\/layout-image\/layout1.jpg"}}}]},{"name":"tab_content","label":"Tabs","tab":"content","controls":[{"name":"tabs","label":"Content","type":"repeater","controls":[{"name":"content_template","label":"Select Templates","type":"select","options":{"0":"None","5724":"Pring Month","5726":"Pring Year","7451":"Pring Month - 2","7452":"Pring Year - 2"},"default":"df","description":"Add new tab template: \"<a href=\"https:\/\/rakonex.com\/wp-admin\/edit.php?post_type=pxl-template\" target=\"_blank\">Click Here<\/a>\""}]}]}]}';
    protected $styles = array(  );
    protected $scripts = array( 'garseo-tabs' );
}