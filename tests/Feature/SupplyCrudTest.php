<?php

namespace Tests\Feature;

use App\Filament\Store\Resources\Supplies\Pages\CreateSupply;
use App\Filament\Store\Resources\Supplies\Pages\EditSupply;
use App\Models\Store;
use App\Models\Supply;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SupplyCrudTest extends TestCase
{
    use RefreshDatabase;

    private Store $store;

    protected function setUp(): void
    {
        parent::setUp();

        $this->store = Store::factory()->create();
        $user = User::factory()->create();
        $user->stores()->attach($this->store->id, ['role' => 'owner', 'status' => 'active']);

        $this->actingAs($user);

        Filament::setCurrentPanel('store');
        Filament::setTenant($this->store);
        Filament::bootCurrentPanel();
    }

    public function test_supply_belongs_to_a_store(): void
    {
        $supply = Supply::factory()->create(['store_id' => $this->store->id]);

        $this->assertSame($this->store->id, $supply->store_id);
        $this->assertTrue($this->store->supplies->contains($supply));
    }

    public function test_requires_name_type_and_unit_when_creating(): void
    {
        Livewire::test(CreateSupply::class)
            ->fillForm(['name' => null, 'type' => null, 'unit' => null])
            ->call('create')
            ->assertHasFormErrors([
                'name' => 'required',
                'type' => 'required',
                'unit' => 'required',
            ]);

        $this->assertDatabaseCount('supplies', 0);
    }

    public function test_updates_a_supply(): void
    {
        $supply = Supply::factory()->create(['store_id' => $this->store->id]);

        Livewire::test(EditSupply::class, ['record' => $supply->getRouteKey()])
            ->fillForm(['name' => 'Malha penteada 30.1', 'quantity' => 120])
            ->call('save')
            ->assertHasNoFormErrors();

        $supply->refresh();

        $this->assertSame('Malha penteada 30.1', $supply->name);
        $this->assertEquals(120, (float) $supply->quantity);
    }

    public function test_deletes_a_supply(): void
    {
        $supply = Supply::factory()->create(['store_id' => $this->store->id]);

        Livewire::test(EditSupply::class, ['record' => $supply->getRouteKey()])
            ->callAction(DeleteAction::class);

        $this->assertSoftDeleted($supply);
    }

    public function test_flags_supply_below_minimum_stock(): void
    {
        $low = Supply::factory()->create([
            'store_id' => $this->store->id,
            'quantity' => 3,
            'min_quantity' => 10,
        ]);
        $ok = Supply::factory()->create([
            'store_id' => $this->store->id,
            'quantity' => 50,
            'min_quantity' => 10,
        ]);

        $this->assertTrue($low->isLowStock());
        $this->assertFalse($ok->isLowStock());
    }
}