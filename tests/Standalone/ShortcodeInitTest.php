<?php

use PHPUnit\Framework\TestCase;

/**
 * Verifies that the legacy [oweb-form] shortcode is wired through the shared
 * parser and renderer and stays compatible with the attribute syntax it has
 * always used.
 */
class ShortcodeInitTest extends TestCase
{
    public function test_oweb_form_init_uses_shared_renderer(): void
    {
        $atts = array(
            'x_optigem_client' => '50',
            'project_number'   => '2712001',
            'submit_button_text' => 'Anmelden',
            'line1'            => 'Angaben Teilnehmer:in',
            'participant'      => '',
            'r_firstname'      => '',
            'r_lastname'       => '',
            'pricecategory'    => 's-box:Ticket/Standard/Supporter',
            'r_custom14'       => 's-atb:https://example.de/datenschutz',
        );

        $expected = OWEB_Renderer::render( OWEB_Legacy_Shortcode_Parser::parse( $atts ), 'Sample Event' );

        $this->assertSame( $expected, oweb_form_init( $atts, 'Sample Event' ) );
    }

    public function test_oweb_form_init_renders_legacy_content(): void
    {
        $html = oweb_form_init(
            array(
                'project_number' => '50',
                'r_firstname'    => '',
                'g_emailbusiness' => 'E-Mail',
                'submit_button_text' => 'Anmelden',
            ),
            'Sample Event'
        );

        $this->assertStringContainsString( '<h3>Sample Event</h3>', $html );
        $this->assertStringContainsString( 'name="firstname"', $html );
        $this->assertStringContainsString( 'name="g_emailBusiness"', $html );
        $this->assertStringContainsString( 'name="project_number"', $html );
        $this->assertStringContainsString( '>Anmelden</button>', $html );
        $this->assertStringContainsString( 'name="oweb-reg-form"', $html );
    }
}
