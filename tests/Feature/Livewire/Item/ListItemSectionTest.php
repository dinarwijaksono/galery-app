<?php

namespace Tests\Feature\Livewire\Item;

use App\Livewire\Item\ListItemSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class ListItemSectionTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(ListItemSection::class)
            ->assertStatus(200);
    }
}
