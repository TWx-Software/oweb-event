<?php

use PHPUnit\Framework\TestCase;

/**
 * @covers OWEB_Form_Store_File
 */
class FileStoreTest extends TestCase
{
    /** @var string */
    private $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/oweb-store-' . uniqid( '', true );
    }

    protected function tearDown(): void
    {
        if ( is_dir( $this->dir ) ) {
            foreach ( glob( $this->dir . '/*.json' ) ?: array() as $file ) {
                unlink( $file );
            }
            @rmdir( $this->dir );
        }
    }

    private function definition( string $id ): OWEB_Form_Definition
    {
        $definition          = new OWEB_Form_Definition();
        $definition->id      = $id;
        $definition->title   = ucfirst( $id );
        $definition->rows    = array(
            array( 'kind' => 'field', 'api_field' => 'firstname', 'required' => true, 'placeholder' => '' ),
        );

        return $definition;
    }

    public function test_save_and_get_roundtrip(): void
    {
        $store = new OWEB_Form_Store_File( $this->dir );

        $this->assertTrue( $store->save( $this->definition( 'form-a' ) ) );

        $restored = $store->get( 'form-a' );

        $this->assertNotNull( $restored );
        $this->assertSame( 'form-a', $restored->id );
        $this->assertSame( 'Form-a', $restored->title );
    }

    public function test_get_missing_returns_null(): void
    {
        $store = new OWEB_Form_Store_File( $this->dir );

        $this->assertNull( $store->get( 'nope' ) );
    }

    public function test_save_requires_id(): void
    {
        $store = new OWEB_Form_Store_File( $this->dir );

        $this->assertFalse( $store->save( new OWEB_Form_Definition() ) );
    }

    public function test_list(): void
    {
        $store = new OWEB_Form_Store_File( $this->dir );

        $store->save( $this->definition( 'form-b' ) );
        $store->save( $this->definition( 'form-a' ) );

        $definitions = $store->list();

        $this->assertSame( array( 'form-a', 'form-b' ), array_keys( $definitions ) );
    }

    public function test_delete(): void
    {
        $store = new OWEB_Form_Store_File( $this->dir );

        $store->save( $this->definition( 'form-a' ) );
        $this->assertTrue( $store->delete( 'form-a' ) );
        $this->assertNull( $store->get( 'form-a' ) );
        $this->assertFalse( $store->delete( 'form-a' ) );
    }

    public function test_export_import_roundtrip(): void
    {
        $store = new OWEB_Form_Store_File( $this->dir );

        $store->save( $this->definition( 'form-a' ) );

        $json = $store->export( 'form-a' );
        $this->assertNotSame( '', $json );

        $other = new OWEB_Form_Store_File( $this->dir . '/other' );
        $this->assertTrue( $other->import( $json ) );

        $imported = $other->get( 'form-a' );
        $this->assertNotNull( $imported );
        $this->assertSame( 'form-a', $imported->id );
    }

    public function test_import_rejects_invalid_json(): void
    {
        $store = new OWEB_Form_Store_File( $this->dir );

        $this->assertFalse( $store->import( 'not json' ) );
    }

    public function test_id_is_sanitized_against_path_traversal(): void
    {
        $store = new OWEB_Form_Store_File( $this->dir );

        $this->assertFalse( $store->save( $this->definition( '../../evil' ) ) );
    }
}