<?php

namespace App\Http\Livewire\Organization;

use Illuminate\Support\Str;

use App\Repositories\Organization\OrganizationRepositoryInterface;
use Livewire\Component;

class OrganizationCreate extends Component
{
    public $name;
    public $address;
    public $category;

    private $organizationRepository;

    public function boot(OrganizationRepositoryInterface $organizationRepository)
    {
        $this->organizationRepository = $organizationRepository;
        $this->emit('organizationStore');
    }

    public function render()
    {
        return $this->organizationRepository->organizationCreateFormRender();
    }

    public function storeOrganization()
    {
        $this->validate([
            'name' => 'required|string|min:3',
            'address' => 'required|string',
            'category' => 'required|string',
        ]);

        $name = $this->name;
        $address = $this->address;
        $category = $this->category;

        $this->name = NULL;
        $this->address = NULL;
        $this->category = NULL;

        return $this->organizationRepository->storeOrganization($name, $address, $category);

    }
}
