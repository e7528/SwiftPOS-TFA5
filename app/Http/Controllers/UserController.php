<?php
namespace App\Http\Controllers;
use Illuminate\View\View;
class UserController extends Controller
{
    // TFA5 deliberately uses a static PHP array; no database is queried.
    public const SAMPLE_USERS = [
        ['id' => 1, 'username' => 'admin_reign', 'full_name' => 'Adrien Russel Tan'],
        ['id' => 2, 'username' => 'mgr_echo', 'full_name' => 'Jericho Macarang'],
        ['id' => 3, 'username' => 'cashier_aaa', 'full_name' => 'Alicia Aquino'],
        ['id' => 4, 'username' => 'cashier_bbb', 'full_name' => 'Bea Bautista'],
        ['id' => 5, 'username' => 'inv_ccc', 'full_name' => 'Carlo Cruz'],
    ];

    public function index(): View
    {
        return view('users.index', ['users' => self::SAMPLE_USERS]);
    }
}
