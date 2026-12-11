<?php

class OWEB_Person
{
    public static $data_map = array(
        /**
         * 'shortcode tag', 'optigem API name', 'Description', 'HTML Input Type', 'Limit'
         */
        'optigemid'           => array('optigemId', 'OPTIGEM Personennummer', 'number', -1),
        'lastname'            => array('lastname', 'Nachname', 'text', 50),
        'firstname'           => array('firstname', 'Vorname', 'text', 50),
        'nameaffix'           => array('nameAffix', 'Namenszusatz', 'text', 50),
        'gender'              => array('gender', 'Geschlecht', 'select', -1),
        'personaltitle'       => array('personalTitle', 'Anrede (Herr, Frau etc.)', 'text', 30),
        'professionaltitle'   => array('professionalTitle', 'Titel (Dr. etc.)', 'text', 50),
        'salutation'          => array('salutation', 'Briefanrede', 'text', 80),
        'dateofbirth'         => array('dateOfBirth', 'Geburtsdatum', 'date', -1),
        'street'              => array('street', 'Straße und Hausnummer', 'text', 50),
        'postalcode'          => array('postalCode', 'Postleitzahl', 'text', 10),
        'city'                => array('city', 'Ort / Stadt', 'text', 50),
        'country'             => array('country', 'Land', 'select', 50),
        'email'               => array('email', 'E-Mail-Adresse', 'email', 255),
        'emailprivate'        => array('emailPrivate', 'Private E-Mail-Adresse', 'email', 255),
        'emailbusiness'       => array('emailBusiness', 'Geschäftliche E-Mail-Adresse', 'email', 255),
        'phone'               => array('phone', 'Telefonnummer', 'text', 50),
        'phoneprivate'        => array('phonePrivate', 'Private Telefonnummer', 'text', 50),
        'phonebusiness'       => array('phoneBusiness', 'Geschäftliche Telefonnummer', 'text', 50),
        'mobilephoneprivate'  => array('mobilePhonePrivate', 'Private Handynummer', 'text', 50),
        'mobilephonebusiness' => array('mobilePhoneBusiness', 'Geschäftliche Handynummer', 'text', 50),
        'nationality'         => array('nationality', 'Nationalität', 'text', 30),
        'birthname'           => array('birthname', 'Geburtsname', 'text', 50),
        'birthplace'          => array('birthplace', 'Geburtsort', 'text', 50),
        'hometown'            => array('hometown', 'Heimatort', 'text', 50),
        'profession'          => array('profession', 'Beruf', 'text', 50),
        'function'            => array('function', 'Funktion', 'text', 50),
        'denomination'        => array('denomination', 'Konfession', 'text', 25),
        'weddingdate'         => array('weddingDate', 'Hochzeitsdatum', 'date', -1),
        'baptismdate'         => array('baptismDate', 'Taufdatum', 'date', -1),
        'maritalstatus'       => array('maritalStatus', 'Familienstand', 'select', 20),
        'isinvoicerecipient'   => array('isInvoiceRecipient', 'Rechnung empfangen', 'checkbox', -1)
    );

    public static function has_attr(string $attr)
    {
        return isset(self::$data_map[strtolower($attr)]);
    }

    public static function get_item(string $attr)
    {
        $attr = strtolower($attr);
        if (self::has_attr($attr)) {
            return self::$data_map[$attr];
        }

        return null;
    }

    public static function get_datafield(string $attr)
    {
        $attr = strtolower($attr);
        if (self::has_attr($attr)) {
            return self::$data_map[$attr][0];
        }

        return null;
    }

    public static function dump_data_map()
    {
        echo '<br> ***** DUMP: ' . __CLASS__ . ' ***** <br>';
        foreach (self::$data_map as $key => $value) {
            echo esc_html(__METHOD__ . "[ $key : $value[0], $value[1], $value[2] ] <br>");
        }
    }
}
