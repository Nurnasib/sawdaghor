<?php


use App\Http\Controllers\AdminController;
use App\Http\Controllers\Agentdist\AgentOrderController;
use App\Http\Controllers\Api\Distributor\DistributorDashboard;
use App\Http\Controllers\Api\Distributor\DistributorDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Distributor\DistributorController;
use App\Http\Controllers\Distributor\DistributorOrderController;
use App\Http\Controllers\Distributor\EmployeeController;
use App\Http\Controllers\Distributor\RegistrationController;




// web.php

Route::get('/payments/filter', [DistributorOrderController::class, 'filter'])->name('payments.filter');
Route::group(['prefix' => 'Distributor', 'middleware' => ['Distributor', 'prevent-back-history'], 'as' => 'Distributor.'], function () {
    Route::controller(DistributorController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/products', 'products')->name('allproducts');
        Route::get('/order-status/{status}', 'status')->name('status');
        Route::get('employee/dashboard', [DistributorController::class, 'dashboard'])->name('employee-dashboard');

        Route::get('/agent', 'agentlist')->name('agents');
        Route::get('/distributor/', 'distributor')->name('distributor');
        Route::get('/create/agent', [AdminController::class, 'create'])->name('agent.create');

        Route::get('employee/{employee}/permissions', [EmployeeController::class, 'permissions'])->name('employee.permissions');
Route::post('employee/{employee}/permissions', [EmployeeController::class, 'storePermissions'])->name('employee.storePermissions');

    });



    Route::get('/profile', [DistributorController::class, 'profile'])->name('profile');

    Route::get('/employee', [EmployeeController::class, 'index'])->name('employee');
    Route::get('/employee/create', [EmployeeController::class, 'create'])->name('employee.create');

    Route::post('/employee', [EmployeeController::class, 'store'])->name('employee_register');

    Route::put('/employee/{id}', [EmployeeController::class, 'update'])->name('employee-update.distributor');

    Route::get('employee/{id}/edit', [EmployeeController::class, 'edit'])->name('employee.edit');

    Route::get('employee/{id}/delete', [EmployeeController::class, 'destroy'])->name('employee.delete');


    Route::get('/orders/{order}/edit', [DistributorOrderController::class, 'edit'])->name('orders.edit');
    Route::get('distributor/orders/{order}/show', [DistributorOrderController::class, 'show'])->name('orders.show');
    Route::get('/Processing-orders', [DistributorOrderController::class, 'processshow'])->name('orders.processshow');

    Route::get('/adminorders/{order}/edit', [AgentOrderController::class, 'edit'])->name('dis.orders.edit');
    Route::get('/orders/{order}/show', [AgentOrderController::class, 'show'])->name('dis.orders.show');
    Route::put('/orders/{order}/assigndistributor', [AgentOrderController::class, 'assigndistributor'])->name('dis.orders.assigndistributor');
    Route::get('orders/{id}/invoice', [AdminController::class, 'invoice'])->name('dis.orders.invoice');

    // Route::put('/agent-adminorderss/{order}', [App\Http\Controllers\Agent\AgentOrderController::class, 'update'])->name('agent.orders.update');

    Route::post('/orders', [DistributorOrderController::class, 'store'])->name('orders');
    Route::get('/orders/list/ss', [DistributorOrderController::class, 'list2'])->name('orders.list');
    Route::get('/paid-history', [DistributorOrderController::class, 'paidhistory'])->name('paid.history');
    Route::get('/agent/orders/list', [DistributorOrderController::class, 'list3'])->name('dis.agent.list');
    Route::post('/Distributor/store-custom-product', [DistributorOrderController::class, 'storeCustomProduct'])->name('store.custom.product');
    Route::put('/Distributororder/{order}', [DistributorOrderController::class, 'update'])->name('orders.update');
});

Route::post('distributor/reject-orders/{id}', [DistributorOrderController::class, 'reject'])->name('distributor-orders.reject');
Route::post('Distributor-orders/{id}/addMessage', [DistributorOrderController::class, 'addMessage'])->name('orders.addMessage2');
