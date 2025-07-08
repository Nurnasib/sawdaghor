<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Agent;
use App\Http\Controllers\Agent\AgentController;
use App\Http\Controllers\Agent\AgentOrderController;
use App\Http\Controllers\Agent\OrderController;
use App\Http\Controllers\Agent\RegistrationController;
use Illuminate\Support\Facades\Route;


Route::controller(RegistrationController::class)->group(function () {
    Route::get('/agent-register', 'register')->name('agent-register');
    Route::get('/agent-login', 'login')->name('agent-login');
    Route::post('/agent_register', 'store')->name('agent_register');
});

Route::get('agents/pdf/{id}', [AgentOrderController::class, 'generatePDF'])->name('agents.generatePDF');

Route::group(['prefix' => 'agent', 'middleware' => ['agent', 'verified', 'user', 'prevent-back-history'], 'as' => 'agent.'], function () {
    Route::controller(AgentController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/products', 'products')->name('allproducts');
    });

    Route::get('/profile', [AgentOrderController::class, 'profile'])->name('profile');
    // Route::get('/orders/{order}/edit', [AgentOrderController::class, 'edit'])->name('orders.edit');
    Route::get('/orders/{order}/show', [AgentOrderController::class, 'show'])->name('orders.show');
    Route::get('/Processing-orders', [AgentOrderController::class, 'processshow'])->name('orders.processshow');

    Route::post('/orders', [AgentOrderController::class, 'store'])->name('orders');
    Route::get('/orders/list', [AgentOrderController::class, 'list'])->name('orders.list');
    Route::post('/agent/store-custom-product', [AgentOrderController::class, 'storeCustomProduct'])->name('store.custom.product');

    Route::put('/agentorder-order/{order}', [AgentOrderController::class, 'updateagentl'])->name('orders-agent.update');
});

Route::post('agent/reject-orders/{id}', [AgentOrderController::class, 'reject'])->name('agent-orders.reject');
Route::post('orders/{id}/addMessage', [AgentOrderController::class, 'addMessage'])->name('orders.addMessage');
