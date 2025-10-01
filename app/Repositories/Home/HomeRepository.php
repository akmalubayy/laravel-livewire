<?php

namespace App\Repositories\Home;

use App\Models\Client;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;

class HomeRepository implements HomeRepositoryInterface
{
    public function indexPage()
    {
        if(isAdmin()) {
            $orders = Order::all();
        } else {
            $orders = Order::with(['user','client','product'])
            ->whereHas('client', function($query) {
                $query->where('user_assigned_id', Auth::user()->id);
            })
            ->get();
        }

        $clients = Client::all();
        $users = User::all();

        $orderExpired = Order::with(['user','client','product'])
        ->whereHas('client', function($query) {
            $query->where('user_assigned_id', Auth::user()->id);
        })
        ->whereBetween('expired_date', [ Carbon::now()->subDays(30)->startOfDay(), Carbon::now()->addDays(30)->startOfDay()])
        ->get();

        // dd($orderExpired->count());

        return view('pages.home.index', compact([
            'orders',
            'clients',
            'users',
            'orderExpired'
        ]));
    }
}

?>
