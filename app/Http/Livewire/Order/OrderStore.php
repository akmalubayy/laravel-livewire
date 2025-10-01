<?php

namespace App\Http\Livewire\Order;

use App\Repositories\Order\OrderRepositoryInterface;
use Carbon\Carbon;
use Livewire\Component;

class OrderStore extends Component
{
    private $orderRepository;

    public $client_id;
    public $domain;
    public $product_id;
    public $application_date;
    public $date_issued;
    public $expired_date;

    public function boot(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->application_date = Carbon::today()->toDateString();
        $this->date_issued = Carbon::today()->toDateString();
        $this->expired_date = Carbon::today()->toDateString();
        $this->emit('orderStore');
    }

    public function render()
    {
        return $this->orderRepository->storeFormRender();
    }

    public function storeOrder()
    {
        $this->validate([
            'client_id' => 'required|exists:clients,id',
            'product_id' => 'required|exists:products,id',
            'domain' => 'required|min:4',
            'application_date' => 'required|date',
            'date_issued' => 'required|date',
            'expired_date' => 'required|date|after_or_equal:date_issued',
        ]);

        $client_id = $this->client_id;
        $product_id = $this->product_id;
        $domain = $this->domain;
        $application_date = $this->application_date;
        $date_issued = $this->date_issued;
        $expired_date = $this->expired_date;

        $this->client_id = NULL;
        $this->product_id = NULL;
        $this->domain = NULL;
        $this->application_date = NULL;
        $this->date_issued = NULL;
        $this->expired_date = NULL;

        return $this->orderRepository->storeOrder($client_id, $product_id, $domain, $application_date, $date_issued, $expired_date);
    }
}
