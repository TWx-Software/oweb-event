<?php

global $oweb_curl_response;
$oweb_curl_response = null;

class OWEB_Api_Handler_Generic implements OWEB_Api
{

    public static function send_reg_data(OWEB_Reg_Data $regdata): int
    {
        global $oweb_success_msg;
        global $oweb_error_msg;
        global $oweb_curl_response;

        oweb_pr_debug("*****************************");

        $url = $regdata->get_url();
        $x_api_key = $regdata->get_api_key();
        $client_id = $regdata->get_client_id();

        if (! ($url && $x_api_key && $client_id)) {
            return -1;
        }

        $json = $regdata->generate_json();

        $headers = array(
            'x-api-key: ' . $x_api_key,
            'x-optigem-client: ' . $client_id,
            'Content-Type: application/json',
            'Content-Length: ' . strlen($json),
        );

        $http_code = self::rest_api("POST", $url, $headers, $json);

        switch($http_code) {
            case 200:
                $oweb_success_msg = "Das Anmeldeformular wurde erfolgreich eingereicht!";
                break;
            case 0:
                $oweb_error_msg = "Die Verbindung zum Server ist fehlgeschlagen.";
                oweb_pr_debug('Transport Error: Connection failed.');
                return -1;
            default:
                $curl_response_msg = "";
                if ($oweb_curl_response) {
                    $obj = json_decode($oweb_curl_response);
                    if ($obj && isset($obj->{'message'})) {
                        $curl_response_msg = $obj->{'message'};
                    }
                }
                $oweb_error_msg = "Bei der Einreichung des Formulars ist ein Fehler aufgetreten ($http_code). " . $curl_response_msg;
                return -1;
        }

        return 0;
    }

    static function rest_api($method, $url, $headers, $data)
    {
        global $oweb_curl_response;

        $response = OWEB_Transport::request($method, $url, $headers, $data);

        $oweb_curl_response = $response['body'];

        oweb_pr_debug('HTTP Response Code: ' . $response['status']);

        return $response['status'];
    }

    public static function send_json(string $jsondata): int
    {
        /** not supported yet. */
        return 0;
    }
}
