<?php

class OWEB_Api_Handler_WP implements OWEB_Api
{
    public static function send_reg_data(OWEB_Reg_Data $regdata): int
    {
        global $oweb_success_msg;
        global $oweb_error_msg;

        $url = $regdata->get_url();
        $x_api_key = $regdata->get_api_key();
        $client_id = $regdata->get_client_id();

        if (! ($url && $x_api_key && $client_id)) {
            return -1;
        }

        $json = $regdata->generate_json();

        $headers = [
            'x-api-key' => $x_api_key,
            'x-optigem-client' => $client_id,
            'Content-Type' => 'application/json',
        ];

        $response = OWEB_Transport::request('POST', $url, $headers, $json);

        $http_code = $response['status'];

        if (0 === $http_code) {
            $oweb_error_msg = "Die Verbindung zum Server ist fehlgeschlagen.";
            oweb_pr_debug('Transport Error: connection failed.');
            return -1;
        }

        oweb_pr_debug('Response Code: [ ' . $http_code . ' ]');

        switch ($http_code) {
            case 200:
                $oweb_success_msg = "Das Anmeldeformular wurde erfolgreich eingereicht!";
                oweb_pr_debug('oweb_success_msg: ' . $oweb_success_msg);
                break;
            default:
                $body_msg = '';
                $decoded = json_decode($response['body']);
                if ($decoded && isset($decoded->{'message'})) {
                    $body_msg = $decoded->{'message'};
                }
                $oweb_error_msg = "Bei der Einreichung des Formulars ist ein Fehler aufgetreten ($http_code). " . $body_msg;
                oweb_pr_debug('OPTIGEM rejected the registration with HTTP ' . $http_code . '.');
                return -1;
        }

        return 0;
    }

    public static function send_json(string $jsondata): int
    {
        /** not supported yet. */
        return 0;
    }
}
