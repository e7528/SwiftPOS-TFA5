<?php
namespace App\Http\Controllers;
use Illuminate\View\View;
class CustomerController extends Controller
{
    // TFA5 deliberately uses a static PHP array; no database is queried.
    public const SAMPLE_CUSTOMERS = [
        ['id' => 101, 'full_name' => 'Maria Santos', 'email' => 'maria.santos@example.com', 'phone' => '+63 917 123 4567'],
        ['id' => 102, 'full_name' => 'Juan Dela Cruz', 'email' => 'juan.delacruz@example.com', 'phone' => '+63 918 234 5678'],
        ['id' => 103, 'full_name' => 'Carla Reyes', 'email' => 'carla.reyes@example.com', 'phone' => '+63 920 345 6789'],
        ['id' => 104, 'full_name' => 'Eduardo Ramos', 'email' => 'eduardo.ramos@example.com', 'phone' => '+63 922 456 7890'],
        ['id' => 105, 'full_name' => 'Patricia Tan', 'email' => 'patricia.tan@example.com', 'phone' => null],
    ];

    public function index(): View
    {
        return view('customers.index', ['customers' => self::SAMPLE_CUSTOMERS]);
    }
}
