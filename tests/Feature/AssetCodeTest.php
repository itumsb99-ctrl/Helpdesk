<?php

namespace Tests\Feature;

use App\Models\Asset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_asset_code_is_generated_when_not_provided(): void
    {
        $asset = Asset::create(['device_name' => 'Laptop Test']);

        $this->assertSame('AST-IT-0001', $asset->asset_code);
    }

    public function test_admin_provided_asset_code_is_preserved_and_normalized(): void
    {
        $asset = Asset::create([
            'device_name' => 'PC Test',
            'asset_code' => 'ast-it-0099',
        ]);

        $this->assertSame('AST-IT-0099', $asset->asset_code);
    }

    public function test_next_generated_code_uses_the_highest_existing_sequence(): void
    {
        Asset::create([
            'device_name' => 'Existing Asset',
            'asset_code' => 'AST-IT-0020',
        ]);

        $asset = Asset::create(['device_name' => 'New Asset']);

        $this->assertSame('AST-IT-0021', $asset->asset_code);
    }
}
