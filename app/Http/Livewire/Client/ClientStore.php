<?php

namespace App\Http\Livewire\Client;

use App\Models\Organization;
use App\Repositories\Client\ClientRepositoryInterface;
use Livewire\Component;

class ClientStore extends Component
{
    private $clientRepository;

    public $name;
    public $user_assigned_id;
    public $organization_id;
    public $email;
    public $phone;
    public $is_create_user = false;

    public function boot(ClientRepositoryInterface $clientRepository)
    {
        $this->clientRepository = $clientRepository;
        $this->emit('clientStore');
    }


    public function render()
    {
       return $this->clientRepository->storeRender();
    }

    public function storeClient()
    {
        $this->validate([
            // 'user_assigned_id' => 'required|exists:users,id',
            'organization_id' => 'required|integer|exists:organizations,id',
            'email' => 'required|email|unique:clients,id',
            'phone' => 'required|digits_between:11,15',
        ]);

        $name = $this->name;
        $user_assigned_id = $this->user_assigned_id;
        $organization_id = $this->organization_id;
        $email = $this->email;
        $phone = $this->phone;
        $isCreateUser = $this->is_create_user;

        $this->name = NULL;
        $this->user_assigned_id = NULL;
        $this->organization_id = NULL;
        $this->email = NULL;
        $this->phone = NULL;
        $this->is_create_user = NULL;

        return $this->clientRepository->storeClient($name, $user_assigned_id, $organization_id, $email, $phone, $isCreateUser);
    }
}
