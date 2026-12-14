<?php

namespace Tests\Feature\Settings;

use App\Livewire\Settings\Appearance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AppearanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_choose_an_appearance(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Appearance::class)
            ->call('setAppearance', 'dark')
            ->assertSet('appearance', 'dark');
    }
}
