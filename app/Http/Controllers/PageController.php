<?php
namespace App\Http\Controllers;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'customerCount' => count(CustomerController::SAMPLE_CUSTOMERS),
            'userCount' => count(UserController::SAMPLE_USERS),
        ]);
    }
    public function about(): View
    {
        return view('pages.about');
    }
}
