<?php

namespace App\Http\Livewire\Product;

use App\Repositories\Product\ProductRepositoryInterface;
use Livewire\Component;
use Livewire\WithPagination;

class ProductTable extends Component
{
    use WithPagination;

    protected $productRepository;
    protected $paginationTheme = 'bootstrap';

    public $orderColumn = 'created_at';
    public $sortOrder = 'DESC';
    public $sortLink = '<i class="sorticon fas fa-solid fa-caret-up"></i>';

    public $searchTerm = '';

    protected $listeners = ['productStore' => 'render'];

    public function boot(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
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
        return $this->productRepository->productTableRender($this->orderColumn,$this->sortOrder,$this->searchTerm);
    }

    public function delete($id)
    {
        return $this->productRepository->deleteProduct($id);
    }
}
