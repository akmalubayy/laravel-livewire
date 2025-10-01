<?php

namespace App\Http\Livewire\Client;

use App\Repositories\Client\ClientRepositoryInterface;
use Livewire\Component;
use Livewire\WithPagination;

class ClientTable extends Component
{
    use WithPagination;

    protected $clientRepository;
    protected $paginationTheme = 'bootstrap';

    public $orderColumn = 'created_at';
    public $sortOrder = 'DESC';
    public $sortLink = '<i class="sorticon fas fa-solid fa-caret-up"></i>';

    public $searchTerm = '';

    protected $listeners = ['clientStore' => 'render'];

    public function boot(ClientRepositoryInterface $clientRepository)
    {
        $this->clientRepository = $clientRepository;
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
        return $this->clientRepository->clientTableRender($this->orderColumn, $this->sortOrder, $this->searchTerm);
    }

    public function delete($id)
    {
        return $this->clientRepository->deleteClient($id);
    }
}
