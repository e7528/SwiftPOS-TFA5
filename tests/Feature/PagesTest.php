<?php
namespace Tests\Feature;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class PagesTest extends TestCase
{
    public function test_all_four_pages_work_without_a_database_connection(): void
    {
        DB::shouldReceive('connection')->never();
        foreach (['/' => 'Terminal Dashboard', '/about' => 'About SwiftPOS', '/customers' => 'Customer Accounts', '/users' => 'User Accounts'] as $url => $title) {
            $response = $this->get($url)->assertOk()->assertSee($title);
            foreach (['home', 'about', 'customers.index', 'users.index'] as $route) {
                $response->assertSee(route($route), false);
            }
        }
    }
    public function test_account_pages_receive_and_render_at_least_five_static_records(): void
    {
        foreach (['customers', 'users'] as $directory) {
            $response = $this->get('/'.$directory)->assertOk();
            $records = $response->viewData($directory);
            $this->assertIsArray($records);
            $this->assertGreaterThanOrEqual(5, count($records));
            foreach ($records as $record) {
                $response->assertSee($record['full_name']);
                $response->assertSee($record[$directory === 'customers' ? 'email' : 'username']);
            }
        }
    }
    public function test_missing_phone_is_presented_clearly(): void
    {
        $this->get('/customers')->assertOk()->assertSee('Patricia Tan')->assertSee('Not provided');
    }
}
