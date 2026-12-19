<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_estate_access(): void
    {
        $this->get('/')->assertOk()->assertViewIs('demo');
        $this->get('/demo')->assertOk()->assertViewIs('demo');
        $this->post('/harvests')->assertRedirect('/login');
        $account = [
            'name' => 'Mandor', 'estate' => 'Blok Utara',
            'password' => 'contoh-untuk-tes', 'password_confirmation' => 'contoh-untuk-tes',
        ];
        $this->post('/register', $account + ['email'=>'owner@example.test'])->assertRedirect('/');
        $this->get('/')->assertViewIs('estate');
        $this->get('/demo')->assertViewIs('demo');
        $invite = DB::table('estates')->value('invite');
        $task = DB::table('duties')->value('id');
        $this->post('/logout');
        $this->post('/register', $account + ['email'=>'member@example.test','invite'=>$invite])->assertRedirect('/');
        $this->post('/tasks/'.$task, ['done'=>true])->assertNoContent();
        $this->post('/invite')->assertForbidden();
        $this->post('/logout');
        $this->post('/register', $account + ['email'=>'other@example.test'])->assertRedirect('/');
        $this->post('/tasks/'.$task, ['done'=>false])->assertNotFound();
    }
}