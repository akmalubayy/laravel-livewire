<?php

namespace App\Repositories\Order;

interface OrderRepositoryInterface
{
    // Normal Controller
    public function indexPage();
    public function editPage($id);
    public function updateData($request, $data,$id);


    // Livewire Controller
    public function storeFormRender();
    public function storeOrder($client_id, $product_id, $domain, $application_date, $date_issued, $expired_date);
    public function orderTableRender($orderColumn, $sortOrder, $searchTerm);
    public function deleteOrder($id);

}

?>
