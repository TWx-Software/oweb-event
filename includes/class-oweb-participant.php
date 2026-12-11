<?php

class OWEB_Participant extends OWEB_Person
{
    public static $data_map = array(
        'referenceid'                   => array('referenceId', 'Optionaler Schlüssel innerhalb des Requests', 'text', 50),
        'comment'                       => array('comment', 'Bemerkung', 'text', -1),
        'subscribetonewsletter'         => array('subscribeToNewsletter', 'Newsletter abonnieren', 'checkbox', -1),
        'custom'                        => array('custom', 'Werte für benutzerspezifische Datenfelder', 'object', -1),
        'custom1'                       => array('custom1', 'Datenfeld 1', 'text', 100),
        'custom2'                       => array('custom2', 'Datenfeld 2', 'text', 100),
        'custom3'                       => array('custom3', 'Datenfeld 3', 'text', 100),
        'custom4'                       => array('custom4', 'Datenfeld 4', 'text', 100),
        'custom5'                       => array('custom5', 'Datenfeld 5', 'text', 100),
        'custom6'                       => array('custom6', 'Datenfeld 6', 'text', 100),
        'custom7'                       => array('custom7', 'Datenfeld 7', 'text', 100),
        'custom8'                       => array('custom8', 'Datenfeld 8', 'text', 100),
        'custom9'                       => array('custom9', 'Datenfeld 9', 'text', 100),
        'custom10'                      => array('custom10', 'Datenfeld 10', 'text', 100),
        'custom11'                      => array('custom11', 'Datenfeld 11', 'text', 100),
        'custom12'                      => array('custom12', 'Datenfeld 12', 'text', 100),
        'custom13'                      => array('custom13', 'Datenfeld 13', 'text', 100),
        'custom14'                      => array('custom14', 'Datenfeld 14', 'text', 100),
        'legalguardianreference'        => array('legalGuardianReference', 'Verweis auf „referenceId“ des Teilnehmers', 'text', 50),
        'legalguardian'                 => array('legalGuardian', 'Kontaktdaten der erziehungsberechtigten Person (kein Teilnehmer)', 'object', -1),
        'pricecategory'                 => array('pricecategory', 'Preiskategorie', 'text', 100)
    );

    public static function has_attr(string $attr)
    {
        if (parent::has_attr($attr)) {
            return true;
        }

        return isset(self::$data_map[strtolower($attr)]);
    }

    public static function get_item($attr)
    {
        if (parent::has_attr($attr)) {
            return parent::get_item($attr);
        }

        $attr = strtolower($attr);
        if (self::has_attr($attr)) {
            return self::$data_map[$attr];
        }

        return null;
    }

    public static function get_datafield(string $attr)
    {
        if (parent::has_attr($attr)) {
            return parent::get_datafield($attr);
        }

        $attr = strtolower($attr);
        if (self::has_attr($attr)) {
            return self::$data_map[$attr][0];
        }

        return null;
    }

    public static function dump_data_map()
    {
        parent::dump_data_map();

        echo '<br> ***** DUMP: ' . __CLASS__ . ' ***** <br>';
        foreach (self::$data_map as $key => $value) {
            echo esc_html(__METHOD__ . "[ $key : $value[0], $value[1], $value[2] ] <br>");
        }
    }
}
