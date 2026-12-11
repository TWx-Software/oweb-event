<?php

use PHPUnit\Framework\TestCase;

if (! function_exists('add_action')) {
    function add_action($hook, $callback, $priority = 10, $accepted_args = 1): bool
    {
        if (is_string($callback)) {
            $callback_id = $callback;
        } elseif (is_array($callback)) {
            $callback_id = (is_object($callback[0]) ? spl_object_id($callback[0]) : $callback[0]) . '::' . $callback[1];
        } elseif (is_object($callback)) {
            $callback_id = spl_object_id($callback);
        } else {
            $callback_id = md5((string) $callback);
        }

        $GLOBALS['oweb_test_hooks'][$hook][$priority][$callback_id] = array($callback, $accepted_args);
        return true;
    }
}

if (! function_exists('do_action')) {
    function do_action($hook, ...$args): void
    {
        if (empty($GLOBALS['oweb_test_hooks'][$hook])) {
            return;
        }

        ksort($GLOBALS['oweb_test_hooks'][$hook]);
        foreach ($GLOBALS['oweb_test_hooks'][$hook] as $callbacks) {
            foreach ($callbacks as [$callback, $accepted_args]) {
                call_user_func_array($callback, array_slice($args, 0, $accepted_args));
            }
        }
    }
}

if (! function_exists('wp_unslash')) {
    function wp_unslash($value)
    {
        if (is_array($value)) {
            return array_map('wp_unslash', $value);
        }

        return is_string($value) ? stripslashes($value) : $value;
    }
}

if (! function_exists('sanitize_textarea_field')) {
    function sanitize_textarea_field($value): string
    {
        return is_scalar($value) ? trim(strip_tags((string) $value)) : '';
    }
}

if (! function_exists('map_deep')) {
    function map_deep($value, $callback)
    {
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = map_deep($item, $callback);
            }

            return $value;
        }

        return call_user_func($callback, $value);
    }
}

require_once OWEB_PLUGIN_DIR . '/includes/integrations/elementor.php';

class ElementorIntegrationRecordStub
{
    private $fields;

    public function __construct(array $fields)
    {
        $this->fields = $fields;
    }

    public function get(string $key)
    {
        return 'fields' === $key ? $this->fields : null;
    }
}

class ElementorIntegrationHandlerStub
{
    public array $errors = array();
    public array $messages = array('error' => array(), 'admin_error' => array());
    public bool $is_success = true;

    public function add_error($field, $message = ''): self
    {
        $this->errors[$field] = $message;
        $this->is_success = false;
        return $this;
    }

    public function add_error_message($message): self
    {
        $this->messages['error'][] = $message;
        $this->is_success = false;
        return $this;
    }
}

class ElementorIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        $GLOBALS['oweb_success_msg'] = null;
        $GLOBALS['oweb_error_msg'] = null;
        $GLOBALS['oweb_test_hooks']['oweb_handle_post_data'] = array();
        OWEB_Transport::set_handler(null);
        $_POST = array();
    }

    protected function tearDown(): void
    {
        OWEB_Transport::set_handler(null);
        $_POST = array();
    }

    public function test_integration_uses_validation_hook_not_after_action_hook(): void
    {
        $this->assertArrayHasKey('elementor_pro/forms/validation', $GLOBALS['oweb_test_hooks']);
        $this->assertArrayNotHasKey('elementor_pro/forms/new_record', $GLOBALS['oweb_test_hooks']);
    }

    public function test_unrelated_elementor_forms_are_ignored(): void
    {
        OWEB_Transport::set_handler(
            function () {
                $this->fail('An unrelated Elementor form must not contact OPTIGEM.');
            }
        );

        $handler = new ElementorIntegrationHandlerStub();
        elforms_process_data(
            new ElementorIntegrationRecordStub(
                array('name' => array('id' => 'name', 'value' => 'Contact'))
            ),
            $handler
        );

        $this->assertSame(array(), $handler->errors);
        $this->assertSame(array(), $handler->messages['error']);
    }

    public function test_single_participant_scalar_fields_are_sent_intact(): void
    {
        $sent = null;
        OWEB_Transport::set_handler(
            function ($method, $url, $headers, $body) use (&$sent) {
                $sent = json_decode($body, true);
                return array('status' => 200, 'body' => '{"message":"ok"}');
            }
        );

        $_POST['form_fields'] = array(
            'project_number' => '123',
            'firstname' => 'Jörn',
            'lastname' => 'Wagner',
            'custom6' => 'ja',
            'phoneprivate' => '0170 1234567',
        );

        $handler = new ElementorIntegrationHandlerStub();
        elforms_process_data($this->optigemRecord(), $handler);

        $this->assertSame(123, $sent['projectNumber']);
        $this->assertSame('Jörn', $sent['participants'][0]['firstname']);
        $this->assertSame('Wagner', $sent['participants'][0]['lastname']);
        $this->assertSame('ja', $sent['participants'][0]['custom']['custom6']);
        $this->assertSame('0170 1234567', $sent['participants'][0]['phonePrivate']);
        $this->assertSame(array(), $handler->errors);
    }

    public function test_repeater_fields_map_each_participant_without_leaking_custom_values(): void
    {
        $sent = null;
        OWEB_Transport::set_handler(
            function ($method, $url, $headers, $body) use (&$sent) {
                $sent = json_decode($body, true);
                return array('status' => 200, 'body' => '{"message":"ok"}');
            }
        );

        $_POST['form_fields'] = array(
            'project_number' => '456',
            'firstname' => array(2 => 'Ada', 5 => 'Grace'),
            'lastname' => array(2 => 'Lovelace', 5 => 'Hopper'),
            'custom3' => array(2 => 'first value', 5 => 'second value'),
            'country' => 'Schweiz',
        );

        $handler = new ElementorIntegrationHandlerStub();
        elforms_process_data($this->optigemRecord(), $handler);

        $participants = $sent['participants'];
        $this->assertCount(2, $participants);
        $this->assertSame('Ada', $participants[0]['firstname']);
        $this->assertSame('Lovelace', $participants[0]['lastname']);
        $this->assertSame('first value', $participants[0]['custom']['custom3']);
        $this->assertSame('Grace', $participants[1]['firstname']);
        $this->assertSame('Hopper', $participants[1]['lastname']);
        $this->assertSame('second value', $participants[1]['custom']['custom3']);
        $this->assertSame('Schweiz', $participants[1]['country']);
    }

    public function test_missing_or_empty_firstname_does_not_send_empty_registration(): void
    {
        foreach (array(array('lastname' => 'No First Name'), array('firstname' => array())) as $fields) {
            OWEB_Transport::set_handler(
                function () {
                    $this->fail('A registration without a participant must not be sent.');
                }
            );
            $_POST['form_fields'] = array('project_number' => '123') + $fields;

            $handler = new ElementorIntegrationHandlerStub();
            elforms_process_data($this->optigemRecord(), $handler);

            $this->assertNotEmpty($handler->errors);
            $this->assertNotEmpty($handler->messages['error']);
            $GLOBALS['oweb_test_hooks']['oweb_handle_post_data'] = array();
        }
    }

    public function test_existing_elementor_validation_errors_skip_api_submission(): void
    {
        OWEB_Transport::set_handler(
            function () {
                $this->fail('Invalid Elementor submissions must not contact OPTIGEM.');
            }
        );

        $_POST['form_fields'] = array('project_number' => '123', 'firstname' => 'Ada');
        $handler = new ElementorIntegrationHandlerStub();
        $handler->add_error('email', 'Invalid email');

        elforms_process_data($this->optigemRecord(), $handler);

        $this->assertSame(array('email' => 'Invalid email'), $handler->errors);
    }

    public function test_api_error_is_added_during_validation_and_blocks_form_actions(): void
    {
        OWEB_Transport::set_handler(
            function () {
                return array('status' => 400, 'body' => '{"message":"bad request"}');
            }
        );

        $_POST['form_fields'] = array('project_number' => '123', 'firstname' => 'Ada');
        $handler = new ElementorIntegrationHandlerStub();
        elforms_process_data($this->optigemRecord(), $handler);

        $this->assertNotEmpty($handler->errors);
        $this->assertNotEmpty($handler->messages['error']);
        $this->assertStringContainsString('400', reset($handler->errors));
    }

    public function test_transport_timeout_is_returned_as_an_elementor_validation_error(): void
    {
        OWEB_Transport::set_handler(
            function () {
                return array('status' => 0, 'body' => '', 'error' => 'connection timed out');
            }
        );

        $_POST['form_fields'] = array('project_number' => '123', 'firstname' => 'Ada');
        $handler = new ElementorIntegrationHandlerStub();
        elforms_process_data($this->optigemRecord(), $handler);

        $this->assertNotEmpty($handler->errors);
        $this->assertNotEmpty($handler->messages['error']);
        $this->assertStringContainsString('fehlgeschlagen', reset($handler->errors));
    }

    public function test_debug_log_omits_api_key_and_participant_personal_data(): void
    {
        $regdata = new OWEB_Reg_Data('https://api.example.test');
        $regdata->set_api_key('do-not-log-this-key');
        $regdata->set_client_id(42);
        $regdata->finalize_and_add_participant(
            array('firstname' => 'PrivateFirstName', 'lastname' => 'PrivateLastName'),
            null,
            null
        );

        $log_file = tempnam(sys_get_temp_dir(), 'oweb-log-test-');
        $old_error_log = ini_get('error_log');
        ini_set('error_log', $log_file);

        try {
            $regdata->log_data();
            $log = file_get_contents($log_file);
        } finally {
            ini_set('error_log', $old_error_log);
            unlink($log_file);
        }

        $this->assertStringNotContainsString('do-not-log-this-key', $log);
        $this->assertStringNotContainsString('PrivateFirstName', $log);
        $this->assertStringNotContainsString('PrivateLastName', $log);
        $this->assertStringContainsString('participants (count): 1', $log);
    }

    public function test_elementor_templates_use_correct_ids_options_and_labels(): void
    {
        $template_files = glob(OWEB_PLUGIN_DIR . '/templates/elementor/*.json');
        $this->assertNotEmpty($template_files);

        foreach ($template_files as $template_file) {
            $template = json_decode(file_get_contents($template_file), true);
            $fields = $this->collectFormFields($template);
            $by_label = array();
            foreach ($fields as $field) {
                $by_label[$field['field_label'] ?? ''] = $field;
            }

            $this->assertSame('custom6', $by_label['custom6']['custom_id'], $template_file);
            $this->assertStringContainsString('Schweiz', $by_label['country']['field_options'], $template_file);
            $this->assertStringContainsString('Schweiz', $by_label['g_country']['field_options'], $template_file);
            $this->assertSame('text', $by_label['phonebusiness']['field_type'], $template_file);
            $this->assertSame('text', $by_label['phoneprivate']['field_type'], $template_file);
            $this->assertStringNotContainsString('Vornahme', $by_label['firstname']['placeholder'], $template_file);
            $this->assertStringNotContainsString('Nachnahme', $by_label['lastname']['placeholder'], $template_file);
            $this->assertStringNotContainsString('Vornahme', $by_label['g_firstname']['placeholder'], $template_file);
            $this->assertStringNotContainsString('Nachnahme', $by_label['g_lastname']['placeholder'], $template_file);
        }
    }

    private function optigemRecord(): ElementorIntegrationRecordStub
    {
        return new ElementorIntegrationRecordStub(
            array(
                'project_number' => array(
                    'id' => 'project_number',
                    'type' => 'hidden',
                    'title' => 'project_number',
                    'value' => '123',
                ),
                'tag' => array(
                    'id' => 'tag',
                    'type' => 'hidden',
                    'title' => 'tag',
                    'value' => 'oweb_guardian_billing',
                ),
            )
        );
    }

    private function collectFormFields($value): array
    {
        $fields = array();

        if (! is_array($value)) {
            return $fields;
        }

        if (isset($value['form_fields']) && is_array($value['form_fields'])) {
            $fields = array_merge($fields, $value['form_fields']);
        }

        foreach ($value as $child) {
            if (is_array($child)) {
                $fields = array_merge($fields, $this->collectFormFields($child));
            }
        }

        return $fields;
    }
}
