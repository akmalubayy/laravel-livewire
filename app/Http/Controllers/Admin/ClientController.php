<?php

namespace App\Http\Controllers\Admin;

use App\Authorizable;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Repositories\Client\ClientRepositoryInterface;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    use Authorizable;

    private $clientRepostory;

    public function __construct(ClientRepositoryInterface $clientRepository)
    {
        $this->clientRepostory = $clientRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->clientRepostory->indexPage();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return $this->clientRepostory->editPage($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->all();

        $request->validate([
            'name' => 'required|string|min:3',
            'organization_id' => 'required|exists:organizations,id',
            'email' => 'required|email|unique:clients,email,'. $id,
            'phone' => 'required|digits_between:11,15',
        ]);

        return $this->clientRepostory->updateData($request, $data, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->clientRepostory->deleteData($id);
    }
}
