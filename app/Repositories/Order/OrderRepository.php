<?php

namespace App\Repositories\Order;

use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

use Auth;
use Carbon\Carbon;

class OrderRepository implements OrderRepositoryInterface
{
    // Normal Controller
    public function indexPage()
    {
        return view('pages.order.index');
    }

    public function editPage($id)
    {
        $order = Order::with(['user','client','product'])
        ->where('id', $id)->firstOrFail();

        $products = Product::with(['order'])->get();

        return view('pages.order.edit', compact(['order','products']));
    }

    public function updateData($request, $data, $id)
    {
        $order = Order::findOrFail($id);

        $input = array_merge($data, [
            'product_id' => $request->product_id,
            'application_date' => $request->application_date,
            'date_issued' => $request->date_issued,
            'expired_date' => $request->expired_date,
        ]);

        $order->update($input);

        return redirect()->route('orders.index')->with('sukses','Data berhasil diupdate');
    }


    // Livewire Controller
    public function storeFormRender()
    {
        $clients = Client::with(['user','organization','order'])->get();
        $products = Product::with(['order'])->get();

        $parsingData = [
            'clients',
            'products',
        ];

        return view('livewire.order.order-store', compact($parsingData));
    }

    public function storeOrder($client_id, $product_id, $domain, $application_date, $date_issued, $expired_date)
    {
        $input = [
            'client_id' => $client_id,
            'product_id' => $product_id,
            'domain' => $domain,
            'application_date' => $application_date,
            'date_issued' => $date_issued,
            'expired_date' => $expired_date,
        ];

        // dd($input);

        Order::create($input);

        session()->flash('sukses','Data Berhasil Diinput');
    }

    public function orderTableRender($orderColumn, $sortOrder, $searchTerm)
    {
        $user = Auth::user();

        $order = new Order;

        $now = Carbon::today();

        $searchCustom = '%' . $searchTerm . '%';

        // dd($order->searchStatus());

        if($user->can(['add_orders','edit_orders','delete_orders'])) {
            $orders = Order::with(['user','client','product'])
            ->where('application_date', 'LIKE','%'.$searchTerm.'%')
            ->orWhere('domain','LIKE','%'.$searchTerm.'%')
            ->orWhere('date_issued','LIKE','%'.$searchTerm.'%')
            ->orWhere('expired_date','LIKE','%'.$searchTerm.'%')
            ->orWhereHas('client.user', function($query) use ($searchTerm) {
                $query->where('name','LIKE','%'.$searchTerm.'%');
            })
            ->orWhereHas('client.organization', function($query) use ($searchTerm) {
                $query->where('name','LIKE','%'.$searchTerm.'%');
            })
            ->orWhereHas('product', function($query) use ($searchTerm) {
                $query->where('name','LIKE','%'.$searchTerm.'%');
            })
            ->orderBy($orderColumn, $sortOrder)
            ->paginate(5);
        } else {
            $orders = Order::with(['user','client','product'])
            ->where(function($query) use($searchTerm) {
                $query->where('application_date', 'LIKE','%'.$searchTerm.'%')
                ->orWhere('domain','LIKE','%'.$searchTerm.'%')
                ->orWhere('date_issued','LIKE','%'.$searchTerm.'%')
                ->orWhere('expired_date','LIKE','%'.$searchTerm.'%')
                ->orWhereHas('client.user', function($query) use ($searchTerm) {
                    $query->where('name','LIKE','%'.$searchTerm.'%');
                })
                ->orWhereHas('client.organization', function($query) use ($searchTerm) {
                    $query->where('name','LIKE','%'.$searchTerm.'%');
                })
                ->orWhereHas('product', function($query) use ($searchTerm) {
                    $query->where('name','LIKE','%'.$searchTerm.'%');
                });
            })
            ->whereHas('client.user', function($query) {
                $query->where('user_assigned_id', Auth::user()->id);
            })
            ->orderBy($orderColumn, $sortOrder)
            ->paginate(5);

        }

        // dd($orders);
        return view('livewire.order.order-table', compact(['orders']));

    }

    public function deleteOrder($id)
    {
        $order = Order::findOrFail($id);

        $order->delete();

        session()->flash('sukses','Data berhasil dihapus');
    }

}

?>
