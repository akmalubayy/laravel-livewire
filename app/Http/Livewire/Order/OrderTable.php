<?php

namespace App\Http\Livewire\Order;

use App\Repositories\Order\OrderRepositoryInterface;
use Livewire\Component;
use Livewire\WithPagination;

class OrderTable extends Component
{
    use WithPagination;

    protected $orderRepository;
    protected $paginationTheme = 'bootstrap';

    public $orderColumn = 'created_at';
    public $sortOrder = 'DESC';
    public $sortLink = '<i class="sorticon fas fa-solid fa-caret-up"></i>';

    public $searchTerm = '';

    protected $listeners = ['orderStore' => 'render'];


    public function boot(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function update()
    {
        $this->resetPage();
    }

    public function sortOrder($columnName = '')
    {
        $caretOrder = 'up';

        if($this->sortOrder == 'ASC')
        {
            $this->sortOrder = 'DESC';
            $caretOrder = 'down';
        } else {
            $this->sortOrder = 'ASC';
            $caretOrder = 'up';
        }

        $this->sortLink = '<i class="sorticon fas fa-solid fa-caret-'.$caretOrder.'"></i>';
        $this->orderColumn = $columnName;
    }

    public function render()
    {
        return $this->orderRepository->orderTableRender($this->orderColumn, $this->sortOrder, $this->searchTerm);
    }

    public function delete($id)
    {
        return $this->orderRepository->deleteOrder($id);
    }
}
