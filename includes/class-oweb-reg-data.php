<?php

/**
 * The main class to handle the registration data
 * for form transmission.
 */
class OWEB_Reg_Data
{

    private $url;
    private $x_api_key;
    private $x_optigem_client;
    private $option_gb;        // option to handle billing information by guardian object
    private $data = array(
        'projectNumber' => -1,
        'participants'  => array(),
    );
    private $multi_project = array();

    /**
     * Log data into error log buffer
     */
    public function log_data(): void
    {
        error_log('***** CLASS(' . __CLASS__ . ') *****');
        error_log('[' . 'url: ' . $this->url . ']');
        error_log('[' . 'x-optigem-client: ' . $this->x_optigem_client . ']');
        error_log('[' . 'projectNumber: ' . $this->data['projectNumber'] . ']');
        error_log('[' . 'participants (count): ' . count($this->data['participants']) . ']');
    }

    /**
     * Returns how many participants are ready to be submitted.
     */
    public function get_participant_count(): int
    {
        return count($this->data['participants']);
    }

    /**
     * Constructor
     *
     * @param  $url
     * @param  $api_key
     * @param  $client
     */
    public function __construct(string $url, ?string $api_key = null, ?string $client = null)
    {
        $this->url              = $url;
        $this->x_api_key        = $api_key;
        $this->x_optigem_client = $client;
        $this->option_gb        = false;
    }

    /**
     * Sets the Guardian Billing Option
     *
     * @param bool $value
     */
    public function set_option_gb(bool $value): void {
        $this->option_gb = $value;
    }

    /**
     * Gets the Guarding Billing Option
     *
     * @return
     */
    public function get_option_gb(): bool {
        return (bool) $this->option_gb;
    }

    /**
     * Sets the Project Number
     *
     * @param  int $pn
     */
    public function set_project_number(int $pn): void
    {
        $this->data['projectNumber'] = $pn;
    }

    /**
     * Adds a participant object to lists of participants
     *
     * @param  $participant
     */
    public function add_participant($participant): void
    {
        $this->data['participants'][] = $participant;
    }

    /**
     * Gets a participant object by ID
     *
     * @param  $id
     * @return the participant object or null
     */
    public function &get_participant_by_id($id): ?array
    {
        if (empty($this->data['participants'])) {
            return null;
        }

        return $this->data['participants'][$id];
    }

    /**
     * Get the URL string
     *
     * @return
     */
    public function get_url(): string
    {
        return $this->url;
    }

    /**
     * Return the Multi Project Array
     *
     * @return
     */
    public function get_multi_project(): array
    {
        return $this->multi_project;
    }

    /**
     * Sets the API key and return it
     *
     * @param  $apikey
     * @return the API key string
     */
    public function set_api_key(string $apikey): string
    {
        return $this->x_api_key = $apikey;
    }

    /**
     * Gets the API key
     *
     * @return returns the API key string
     */
    public function get_api_key(): string
    {
        return $this->x_api_key;
    }

    /**
     * Sets the Client ID
     *
     * @param  $client_id
     * @return the client ID number
     */
    public function set_client_id(int $client_id): int
    {
        return $this->x_optigem_client = $client_id;
    }

    /**
     * Gets the Client ID
     *
     * @return the client ID number
     */
    public function get_client_id(): int
    {
        return $this->x_optigem_client;
    }

    /**
     * Generate a JSON string from data array and returns it
     *
     * @return the json string
     */
    public function generate_json(bool $pretty = false): string
    {
        if ($pretty) {
            $json = json_encode($this->data, JSON_PRETTY_PRINT);
        } else {
            $json = json_encode($this->data, JSON_UNESCAPED_UNICODE);
        }

        return $json;
    }

    /**
     * Adds a guradian object to the participant given
     *
     * @param  $participant
     * @param  $guardian
     * @return
     */
    private function add_guardian(&$participant, $guardian): void
    {
        if ($participant == null || $guardian == null) {
            return;
        }

        /**
         * Check if Guardian object is invalid
         */
        if ($guardian['firstname'] == "" || $guardian['lastname'] == "") {
            oweb_pr_debug("Guardian data is invalid and will not be added.");
            $participant['legalGuardian'] = null;
        } else {
            oweb_pr_debug('Add Guardian');
            $participant['legalGuardian'] = $guardian;
        }
    }

    /**
     * Adds a guardian object to the participant with the specific ID
     *
     * @param  $id
     * @param  $guardian
     */
    public function add_guardian_by_id($id, $guardian): void
    {
            $participant = &$this->get_participant_by_id(0);

            $this->add_guardian($participant, $guardian);
    }

    /**
     * Finalize the participant and
     * add it to the participants array
     *
     * @param  $participant
     * @param  $guardian
     * @param  $custom
     */
    public function finalize_and_add_participant($participant, $guardian, $custom): void
    {
        oweb_pr_debug('Finalize participant data.');

        /**
         * Add the guardian array to the participant
         * only if option_gb is false.
         */
        if ($guardian && ! $this->option_gb) {
            $this->add_guardian($participant, $guardian);
            $guardian = null;
        }

        if ($custom) {
            /**
             * Finalize Custom Object.
             */
            oweb_pr_debug('Add Custom');
            $participant['custom'] = $custom;
            $custom                = null;
        }

        oweb_pr_debug('Add participant.');
        $this->add_participant($participant);
    }

    /**
     * Handle the post data given and prepare the data to be sent.
     *
     * This function is used only in shortcode mode and will be
     * moved into a separate file later.
     *
     * @param  $post The post data to be parsed.
     */
    public function handle_post_data($post): void
    {
        $count   = count($post);
        $counter = 0;

        $participant = null;
        $guardian    = null;
        $custom      = null;
        $invoice_recipient = array();
        $legal_guardians   = array();

        /**
         * This function populates the Reg_Data object from _POST data
         * submitted from the user.
         */

        /**
         * Go through the _POST array and create the data
         */
        foreach ($post as $key => $value) {

            ++$counter;

            if ("x_optigem_client" === $key || "x_api_key" === $key) {
                $this->{$key} = $value;
                continue;
            }

            if ("oweb_recaptcha_token" === $key || "oweb-reg-form" === $key) {
                continue;
            }

            switch ($key) {
                case "project_number":
                    $this->set_project_number($value);
                    continue 2;

                case "paymentidentifier":
                    $this->data['paymentIdentifier'] = (int) $value;
                    break;

                case "paymentmethod":
                    $this->data['paymentMethod'] = (int) $value;
                    break;
            }

            if (str_starts_with($key, 'project_number-')) {
                $this->multi_project[] = $value;
                continue;
            }

            /**
             * First remove the '__clone..' suffix if it has one.
             */
            if (str_contains($key, '__clone')) {
                /* This is a clone element. Remove the suffix. */
                $pos = strpos($key, '__clone');
                $key = substr($key, 0, $pos);
            }

            oweb_pr_debug($counter . '/' . $count . '] Process field: ' . $key);

            if (str_starts_with($key, 'ir_')) {
                /**
                 * Top level invoiceRecipient object. Fields are resolved
                 * through the participant data map after removing the
                 * 'ir_' prefix.
                 */
                $lookup_key = substr($key, 3);

                if (OWEB_Participant::has_attr($lookup_key)) {
                    $datafield = OWEB_Participant::get_datafield($lookup_key);
                    $invoice_recipient[$datafield] = $value;
                }
            } elseif (preg_match('/^lg(\d*)_(.+)$/', $key, $m)) {
                /**
                 * Top level legalGuardians array. The optional group number
                 * after 'lg' addresses a specific entry, e.g. lg_lastname for
                 * the first guardian and lg2_lastname for the second one.
                 * Fields are resolved through the participant data map.
                 */
                $group      = '' === $m[1] ? 1 : (int) $m[1];
                $lookup_key = $m[2];

                if (OWEB_Participant::has_attr($lookup_key)) {
                    $datafield = OWEB_Participant::get_datafield($lookup_key);

                    if (!isset($legal_guardians[$group])) {
                        $legal_guardians[$group] = array();
                    }

                    $legal_guardians[$group][$datafield] = $value;
                }
            } elseif (str_starts_with($key, 'participant')) {
                /**
                 * Finalize the previous participant &
                 * add it to the participants array
                 */
                if ($participant) {
                    /**
                     * Add the guardian array to the participant.
                     */
                    if ($guardian) {
                        $this->add_guardian($participant, $guardian);
                        $guardian = null;
                    }

                    if ($custom) {
                        /**
                         * Finalize Custom Object.
                         */
                        oweb_pr_debug('Add Custom');
                        $participant['custom'] = $custom;
                        $custom                = null;
                    }

                    oweb_pr_debug(__LINE__ . ': Add Participant');
                    $this->add_participant($participant);
                }

                /**
                 * Create the new participant array with the first enrty.
                 */
                oweb_pr_debug('found new participant');
                $participant = array();
            } elseif (str_starts_with($key, 'custom')) {
                if (OWEB_Participant::has_attr($key)) {
                    $datafield = OWEB_Participant::get_datafield($key);
                    if ($custom == null) {
                        oweb_pr_debug('found new custom object');
                        oweb_pr_debug("Custom: Adding field $key ($datafield).");
                        $custom = array($datafield => $value);
                    } else {
                        oweb_pr_debug("Custom: Adding field $key ($datafield).");
                        $custom[$datafield] = $value;
                    }
                }
            } elseif (str_starts_with($key, 'g_')) {
                /**
                 * This is a new guardian element which
                 * belongs to the previous participant element.
                 */
                if ($participant) {
                    /* remove the prefix 'g_' */
                    $lookup_key = substr_replace($key, '', 0, 2);

                    if (OWEB_Participant::has_attr($lookup_key)) {
                        $datafield = OWEB_Participant::get_datafield($lookup_key);
                        $item      = OWEB_Participant::get_item($lookup_key);

                        if ('checkbox' === $item[2]) {
                            $value = self::bool_value($value);
                        }

                        /* Create the array and/or add the new entry */
                        if ($guardian == null) {
                            oweb_pr_debug('found new guardian');
                            $guardian = array($datafield => $value);
                        } else {
                            oweb_pr_debug("Guardian: Adding field $lookup_key ($datafield).");
                            $guardian[$datafield] = $value;
                        }
                    }
                }
            } else {
                /**
                 * This is a participant entry.
                 * Resolve to the camelCase API field name via the data map.
                 */
                if (OWEB_Participant::has_attr($key)) {
                    $datafield = OWEB_Participant::get_datafield($key);
                    $item      = OWEB_Participant::get_item($key);

                    if ('checkbox' === $item[2]) {
                        $value = self::bool_value($value);
                    }

                    oweb_pr_debug("Participant: Adding field $key ($datafield).");
                    $participant[$datafield] = $value;
                }
            }

            /**
             * Check for the last entry in _POST
             */
            if ($counter == $count) {
                /**
                 * Finalize
                 */
                if ($participant) {
                    /**
                     * Finalize Guardian Object.
                     */
                    if ($guardian) {
                        $this->add_guardian($participant, $guardian);
                        $guardian = null;
                    }

                    if ($custom) {
                        /**
                         * Finalize Custom Object.
                         */
                        oweb_pr_debug('Add Custom');
                        $participant['custom'] = $custom;
                        $custom                = null;
                    }

                    oweb_pr_debug(__LINE__ . ': Add Participant');
                    $this->add_participant($participant);
                    $participant = null;
                }

                if ($legal_guardians) {
                    ksort($legal_guardians);
                    $this->data['legalGuardians'] = array_values($legal_guardians);
                }

                /**
                 * OPTIGEM allows isInvoiceRecipient on at most one participant
                 * and forbids an invoiceRecipient object at the same time.
                 * When a participant is flagged, use the participant as the
                 * invoice recipient and drop the separate billing address.
                 * If more than one participant is flagged, keep only the first.
                 */
                $flagged = 0;
                foreach ($this->data['participants'] as &$participant_entry) {
                    if (!empty($participant_entry['isInvoiceRecipient'])) {
                        $flagged++;
                        if ($flagged > 1) {
                            $participant_entry['isInvoiceRecipient'] = false;
                        }
                    }
                }
                unset($participant_entry);

                if ($flagged > 0) {
                    $invoice_recipient = array();
                }

                if ($invoice_recipient) {
                    $this->data['invoiceRecipient'] = $invoice_recipient;
                }
            }
        }
    }

    /**
     * Coerces a checkbox payload value to a boolean.
     *
     * HTML checkboxes submit 'on' when checked and are absent otherwise.
     *
     * @param mixed $value
     * @return bool
     */
    private static function bool_value($value): bool
    {
        return true === $value || 'on' === $value || '1' === $value || 1 === $value;
    }
}
