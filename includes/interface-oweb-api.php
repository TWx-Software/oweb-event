<?php

/**
 * OWEB Rest Api Comminication Interface
 */

interface OWEB_Api
{
    /**
     * send JSON data
     *
     * @param OWEB_Reg_Data $regdata Registration Data Object
     * @return int Error code or 0 for success
     */
    public static function send_reg_data(OWEB_Reg_Data $regdata): int;

    /**
     * send JSON data
     *
     * @param string $jsondata JSON data as string
     * @return int Error code or 0 for success
     */
    public static function send_json(string $jsondata): int;
}
