<?php

namespace Tests\Feature\Livewire\Item;

use App\Livewire\Item\UploadFileForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class UploadFileFormTest extends TestCase
{
    public function test_renders_successfully()
    {
        Livewire::test(UploadFileForm::class)
            ->assertStatus(200);
    }
}
