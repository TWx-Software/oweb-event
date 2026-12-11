<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Renderer
 */
class RendererTest extends TestCase
{
    protected function tearDown(): void
    {
        unset( $GLOBALS['oweb_form_postback'] );
    }

    private function definition(): OWEB_Form_Definition
    {
        $definition = new OWEB_Form_Definition();
        $definition->id    = 'test-form';
        $definition->title = 'Test Form';
        $definition->info  = 'Bitte ausfüllen.';

        return $definition;
    }

    public function test_renders_required_fields(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true, 'placeholder' => '' ),
            array( 'kind' => 'field', 'api_field' => 'lastname', 'required' => true, 'placeholder' => 'Nachname' ),
            array( 'kind' => 'field', 'api_field' => 'emailprivate', 'required' => true, 'placeholder' => '' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( '<h3>Test Form</h3>', $html );
        $this->assertStringContainsString( '<p>Bitte ausfüllen.</p>', $html );
        $this->assertStringContainsString( 'class="reg-form"', $html );
        $this->assertStringContainsString( 'name="firstname"', $html );
        $this->assertStringContainsString( 'name="lastname"', $html );
        $this->assertStringContainsString( 'name="emailPrivate"', $html );
        $this->assertStringContainsString( 'required', $html );
        $this->assertStringContainsString( 'name="oweb-reg-form"', $html );
        $this->assertStringContainsString( 'name="_wpnonce"', $html );
        $this->assertStringContainsString( 'value="', $html );
        $this->assertStringContainsString( 'placeholder="Nachname *"', $html );
    }

    public function test_postback_values_are_embedded_as_safe_json_for_repopulation(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true, 'placeholder' => '' ),
        );
        oweb_set_form_postback(
            array(
                'oweb_form_id' => OWEB_Renderer::form_instance_id( $definition ),
                'firstname'   => '<script>alert("x")</script>',
                'lastname'    => 'Muster',
                'x_api_key'   => 'must-not-be-rendered',
            )
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'data-oweb-postback=', $html );
        $this->assertStringContainsString( '\\u003Cscript\\u003E', $html );
        $this->assertStringNotContainsString( '<script>alert("x")</script>', $html );
        $this->assertStringNotContainsString( 'must-not-be-rendered', $html );
    }

    public function test_postback_values_are_scoped_to_the_matching_form(): void
    {
        $first = $this->definition();
        $first->id = 'first-form';
        $first->rows = array(
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true, 'placeholder' => '' ),
        );

        $second = $this->definition();
        $second->id = 'second-form';
        $second->rows = $first->rows;

        oweb_set_form_postback(
            array(
                'oweb_form_id' => OWEB_Renderer::form_instance_id( $first ),
                'firstname'    => 'Only first',
            )
        );

        $first_html  = OWEB_Renderer::render( $first );
        $second_html = OWEB_Renderer::render( $second );

        $this->assertStringContainsString( 'Only first', $first_html );
        $this->assertStringContainsString( 'data-oweb-postback="[]"', $second_html );
    }

    public function test_renders_country_select(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'country', 'required' => true, 'placeholder' => '' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'name="country"', $html );
        $this->assertStringContainsString( 'Afghanistan', $html );
        $this->assertStringContainsString( '<option', $html );
    }

    public function test_renders_multi_project(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array(
                'kind'     => 'project_number',
                'multi'    => true,
                'title'    => 'Bitte wählen',
                'projects' => array( '1125' => 'Projekt A', '3125' => 'Projekt B' ),
            ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'name="project_number-1125"', $html );
        $this->assertStringContainsString( 'name="project_number-3125"', $html );
        $this->assertStringContainsString( 'value="1125"', $html );
        $this->assertStringContainsString( 'oweb-retreat', $html );
        $this->assertStringContainsString( 'Projekt A', $html );
    }

    public function test_renders_atb_and_acceptance(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'custom12', 'special' => 'atb', 'link' => 'https://example.de/atb', 'required' => true ),
            array( 'kind' => 'field', 'api_field' => 'custom13', 'special' => 'atb_accepted', 'text' => 'Ich bestätige', 'required' => true ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'href="https://example.de/atb"', $html );
        $this->assertStringContainsString( 'id="atb-checkbox"', $html );
        $this->assertStringContainsString( 'Ich bestätige', $html );
    }

    public function test_renders_guardian_button(): void
    {
        $definition = $this->definition();
        $definition->has_guardian_button = true;
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true, 'placeholder' => '' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'form__btn_add_g', $html );
        $this->assertStringContainsString( 'Betreuer einfügen', $html );
        $this->assertStringContainsString( 'form__guardian_templete', $html );
    }

    public function test_renders_hidden_fields(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'hidden', 'key' => 'x_api_key', 'value' => 'secret' ),
            array( 'kind' => 'participant', 'value' => '' ),
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true, 'placeholder' => '' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'name="x_api_key" value="secret"', $html );
        $this->assertStringContainsString( 'name="participant"', $html );
    }

    public function test_renders_builder_style_line_and_separator(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'line', 'title' => 'Personendaten' ),
            array( 'kind' => 'separator' ),
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true, 'placeholder' => '' ),
            array( 'kind' => 'separator' ),
            array( 'kind' => 'field', 'api_field' => 'lastname', 'required' => true, 'placeholder' => '' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'Personendaten', $html );
        $this->assertStringContainsString( 'form_divider', $html );
        $this->assertSame( 2, substr_count( $html, 'class="form__separator"' ) );
    }

    public function test_renders_v262_fields(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'hidden', 'key' => 'paymentidentifier', 'value' => '12345' ),
            array( 'kind' => 'field', 'api_field' => 'isinvoicerecipient', 'placeholder' => 'Rechnung empfangen' ),
            array( 'kind' => 'field', 'api_field' => 'lastname', 'invoice_recipient' => true, 'placeholder' => '' ),
            array( 'kind' => 'field', 'api_field' => 'firstname', 'legal_guardian' => true, 'legal_guardian_group' => 2, 'placeholder' => '' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'name="paymentidentifier" value="12345"', $html );
        $this->assertStringContainsString( 'name="isInvoiceRecipient"', $html );
        $this->assertStringContainsString( 'type="checkbox"', $html );
        $this->assertStringContainsString( 'name="ir_lastname"', $html );
        $this->assertStringContainsString( 'name="lg2_firstname"', $html );
    }

    public function test_renders_text_field_type_override_as_date(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'custom2', 'special' => 'text', 'title' => 'Geburtsdatum', 'placeholder' => 'Bitte eintragen', 'type' => 'date', 'required' => true ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'type="date" class="form__input" name="custom2"', $html );
        $this->assertStringNotContainsString( 'type="text" class="form__input" name="custom2"', $html );
        $this->assertStringContainsString( 'Geburtsdatum', $html );
    }

    public function test_unsafe_type_override_falls_back_to_text(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'custom3', 'special' => 'text', 'title' => 'Notizen', 'placeholder' => 'Bitte eintragen', 'type' => 'file' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringNotContainsString( 'type="file" class="form__input" name="custom3"', $html );
        $this->assertStringContainsString( 'type="text" class="form__input" name="custom3"', $html );
    }

    public function test_invoice_recipient_template_renders_ir_fields(): void
    {
        $store = new OWEB_Form_Store_File( 'forms/templates' );
        $definition = $store->get( 'template_ver62_2__course_reg_invoicerec' );

        $this->assertNotNull( $definition );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'name="ir_firstname"', $html );
        $this->assertStringContainsString( 'name="ir_lastname"', $html );
        $this->assertStringContainsString( 'name="ir_nameAffix"', $html );
        $this->assertStringContainsString( 'name="ir_street"', $html );
        $this->assertStringContainsString( 'name="ir_postalCode"', $html );
        $this->assertStringContainsString( 'name="ir_city"', $html );
        $this->assertStringContainsString( 'name="ir_country"', $html );
        $this->assertStringContainsString( 'name="ir_emailBusiness"', $html );
        $this->assertStringNotContainsString( 'name="ir_g_', $html );
        $this->assertStringContainsString( 'Rechnungsadresse (falls abweichend)', $html );
    }

    public function test_billing_block_renders_after_participants(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'line', 'title' => 'Angaben Teilnehmer:in' ),
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true, 'placeholder' => '' ),
            array( 'kind' => 'field', 'api_field' => 'isinvoicerecipient', 'placeholder' => 'Als Rechnungsempfänger markieren' ),
            array( 'kind' => 'billing_block' ),
            array( 'kind' => 'line', 'title' => 'Rechnungsadresse (falls abweichend)' ),
            array( 'kind' => 'field', 'api_field' => 'firstname', 'invoice_recipient' => true, 'placeholder' => '' ),
            array( 'kind' => 'field', 'api_field' => 'lastname', 'invoice_recipient' => true, 'placeholder' => '' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringContainsString( 'data-oweb-billing-block', $html );
        $this->assertStringContainsString( 'name="ir_firstname"', $html );
        $this->assertStringContainsString( 'name="ir_lastname"', $html );
        $this->assertStringContainsString( 'name="isInvoiceRecipient"', $html );
        $this->assertStringContainsString( 'type="checkbox"', $html );

        $pos_add  = strpos( $html, 'Weitere Person einfügen' );
        $pos_bill = strpos( $html, 'data-oweb-billing-block' );
        $pos_sub  = strpos( $html, 'type="submit"' );

        $this->assertNotFalse( $pos_add );
        $this->assertNotFalse( $pos_bill );
        $this->assertNotFalse( $pos_sub );
        $this->assertGreaterThan( $pos_add, $pos_bill );
        $this->assertLessThan( $pos_sub, $pos_bill );
    }

    public function test_legacy_form_without_billing_block_is_unchanged(): void
    {
        $definition = $this->definition();
        $definition->rows = array(
            array( 'kind' => 'field', 'api_field' => 'firstname', 'placeholder' => '' ),
            array( 'kind' => 'fieldset_block' ),
            array( 'kind' => 'line', 'title' => 'Rechnungsadresse (falls abweichend)' ),
            array( 'kind' => 'field', 'api_field' => 'firstname', 'guardian' => true, 'placeholder' => '' ),
        );

        $html = OWEB_Renderer::render( $definition );

        $this->assertStringNotContainsString( 'data-oweb-billing-block', $html );
        $this->assertStringContainsString( 'name="g_firstname"', $html );
    }
}
