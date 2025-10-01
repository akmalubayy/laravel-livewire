<?php

namespace App\Http\Livewire\Organization;

use App\Repositories\Organization\OrganizationRepositoryInterface;
use Livewire\Component;
use Livewire\WithPagination;

class OrganizationTable extends Component
{
    use WithPagination;

    private $organizationRepository;


    protected $paginationTheme = 'bootstrap';

    public $orderColumn = 'created_at';
    public $sortOrder = 'desc';
    public $sortLink = '<i class="sorticon fas fa-solid fa-caret-up"></i>';

    public $searchTerm = '';

    protected $listeners = ['organizationStore' => 'render'];

    // bisa mount atau boot
    public function boot(OrganizationRepositoryInterface $organizationRepository)
    {
        $this->organizationRepository = $organizationRepository;
    }

    public function update()
    {
        $this->resetPage();
    }

    public function sortOrder($columnName = '')
    {
        $caretOrder = 'up';
        if($this->sortOrder == 'asc') {
            $this->sortOrder = 'desc';
            $caretOrder = 'down';
        } else {
            $this->sortOrder = 'asc';
            $caretOrder = 'up';
        }

        $this->sortLink = '<i class="sorticon fas fa-solid fa-caret-'.$caretOrder.'"></i>';

        $this->orderColumn = $columnName;
    }


    public function render()
    {
        return $this->organizationRepository->organizationTableRender($this->orderColumn,$this->sortOrder,$this->searchTerm);
    }

    public function delete($id)
    {
        return $this->organizationRepository->deleteOrganization($id);
    }
}
