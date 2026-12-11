<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers oweb_list_templates
 * @covers oweb_get_template
 * @covers oweb_get_user_template_store
 * @covers oweb_get_system_template_store
 */
class TemplateStoreTest extends TestCase
{
    /** @var string */
    private $system_dir;

    /** @var string */
    private $user_dir;

    protected function setUp(): void
    {
        $this->system_dir = sys_get_temp_dir() . '/oweb-tpl-system-' . uniqid( '', true );
        $this->user_dir   = sys_get_temp_dir() . '/oweb-tpl-user-' . uniqid( '', true );
    }

    protected function tearDown(): void
    {
        foreach ( array( $this->system_dir, $this->user_dir ) as $dir ) {
            if ( is_dir( $dir ) ) {
                foreach ( glob( $dir . '/*.json' ) ?: array() as $file ) {
                    unlink( $file );
                }
                @rmdir( $dir );
            }
        }
    }

    private function template( string $id, string $category = '' ): OWEB_Form_Definition
    {
        $definition          = new OWEB_Form_Definition();
        $definition->id      = $id;
        $definition->title   = ucfirst( $id );
        $definition->category = $category;
        $definition->rows    = array(
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true ),
        );

        return $definition;
    }

    public function test_user_store_save_get_list_export_import_delete(): void
    {
        $store = new OWEB_Form_Store_File( $this->user_dir );

        $this->assertTrue( $store->save( $this->template( 'kurs-a', 'Kurse' ) ) );

        $restored = $store->get( 'kurs-a' );
        $this->assertNotNull( $restored );
        $this->assertSame( 'Kurse', $restored->category );

        $this->assertArrayHasKey( 'kurs-a', $store->list() );

        $json = $store->export( 'kurs-a' );
        $this->assertNotSame( '', $json );
        $this->assertStringContainsString( '"category":"Kurse"', $json );

        $imported = $store->import( $json );
        $this->assertTrue( $imported );

        $this->assertTrue( $store->delete( 'kurs-a' ) );
        $this->assertNull( $store->get( 'kurs-a' ) );
    }

    public function test_list_merges_system_and_user_with_source(): void
    {
        $system = new OWEB_Form_Store_File( $this->system_dir );
        $user   = new OWEB_Form_Store_File( $this->user_dir );

        $system->save( $this->template( 'only-system', 'Events' ) );
        $user->save( $this->template( 'only-user', 'Kurse' ) );

        $templates = oweb_list_templates( $system, $user );

        $this->assertSame( 'system', $templates['only-system']['source'] );
        $this->assertSame( 'user', $templates['only-user']['source'] );
    }

    public function test_user_template_wins_on_id_collision(): void
    {
        $system = new OWEB_Form_Store_File( $this->system_dir );
        $user   = new OWEB_Form_Store_File( $this->user_dir );

        $system->save( $this->template( 'same-id', 'Events' ) );
        $user->save( $this->template( 'same-id', 'Kurse' ) );

        $templates = oweb_list_templates( $system, $user );

        $this->assertCount( 1, $templates );
        $this->assertSame( 'user', $templates['same-id']['source'] );
        $this->assertSame( 'Kurse', $templates['same-id']['definition']->category );
    }

    public function test_list_sorted_by_category_then_title(): void
    {
        $system = new OWEB_Form_Store_File( $this->system_dir );
        $user   = new OWEB_Form_Store_File( $this->user_dir );

        $system->save( $this->template( 'b-event', 'Events' ) );
        $system->save( $this->template( 'a-kurs', 'Kurse' ) );
        $user->save( $this->template( 'a-event', 'Events' ) );

        $templates = oweb_list_templates( $system, $user );
        $titles    = array_map( static function ( $item ) {
            return $item['definition']->id;
        }, array_values( $templates ) );

        $this->assertSame( array( 'a-event', 'b-event', 'a-kurs' ), $titles );
    }

    public function test_get_prefers_user_over_system(): void
    {
        $system = new OWEB_Form_Store_File( $this->system_dir );
        $user   = new OWEB_Form_Store_File( $this->user_dir );

        $system->save( $this->template( 'dual', 'Events' ) );
        $user->save( $this->template( 'dual', 'Kurse' ) );

        $template = oweb_get_template( 'dual', $user, $system );

        $this->assertNotNull( $template );
        $this->assertSame( 'user', $template['source'] );
        $this->assertSame( 'Kurse', $template['definition']->category );
    }

    public function test_get_returns_null_for_unknown(): void
    {
        $system = new OWEB_Form_Store_File( $this->system_dir );
        $user   = new OWEB_Form_Store_File( $this->user_dir );

        $this->assertNull( oweb_get_template( 'does-not-exist', $user, $system ) );
    }
}
