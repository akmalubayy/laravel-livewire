<?php

namespace App\Http\Livewire\Product;

use App\Repositories\Product\ProductRepositoryInterface;
use Livewire\Component;

class ProductStore extends Component
{
    private $procuctRepository;

    public $name;
    public $type;

    public function boot(ProductRepositoryInterface $productRepository)
    {
        $this->procuctRepository = $productRepository;
        $this->emit('productStore');
    }

    public function render()
    {
        return view('livewire.product.product-store');
    }

    public function storeProduct()
    {
        $this->validate([
            'name' => 'required|string|min:3',
            'type' => 'required|string|min:3',
        ]);

        $name = $this->name;
        $type = $this->type;

        $this->name = NULL;
        $this->type = NULL;

        return $this->procuctRepository->storeProduct($name, $type);
    }
}
