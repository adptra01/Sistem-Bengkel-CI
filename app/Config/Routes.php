<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Blade template engine demo
$routes->get('blade', 'BladeController::index');

service('auth')->routes($routes);

$routes->group('', ['filter' => 'session'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Master
    $routes->get('customers', 'CustomerController::index');
    $routes->get('customers/new', 'CustomerController::new');
    $routes->post('customers', 'CustomerController::create');
    $routes->get('customers/(:num)', 'CustomerController::show/$1');
    $routes->get('customers/(:num)/edit', 'CustomerController::edit/$1');
    $routes->post('customers/(:num)/update', 'CustomerController::update/$1');
    $routes->post('customers/(:num)/delete', 'CustomerController::delete/$1');

    $routes->get('vehicles', 'VehicleController::index');
    $routes->get('vehicles/new', 'VehicleController::new');
    $routes->post('vehicles', 'VehicleController::create');
    $routes->get('vehicles/(:num)/edit', 'VehicleController::edit/$1');
    $routes->post('vehicles/(:num)/update', 'VehicleController::update/$1');
    $routes->post('vehicles/(:num)/delete', 'VehicleController::delete/$1');

    $routes->get('parts', 'PartController::index');
    $routes->get('parts/new', 'PartController::new');
    $routes->post('parts', 'PartController::create');
    $routes->get('parts/(:num)/edit', 'PartController::edit/$1');
    $routes->post('parts/(:num)/update', 'PartController::update/$1');
    $routes->post('parts/(:num)/delete', 'PartController::delete/$1');

    $routes->get('services', 'ServiceController::index');
    $routes->get('services/new', 'ServiceController::new');
    $routes->post('services', 'ServiceController::create');
    $routes->get('services/(:num)/edit', 'ServiceController::edit/$1');
    $routes->post('services/(:num)/update', 'ServiceController::update/$1');
    $routes->post('services/(:num)/delete', 'ServiceController::delete/$1');

    $routes->get('suppliers', 'SupplierController::index');
    $routes->get('suppliers/new', 'SupplierController::new');
    $routes->post('suppliers', 'SupplierController::create');
    $routes->get('suppliers/(:num)/edit', 'SupplierController::edit/$1');
    $routes->post('suppliers/(:num)/update', 'SupplierController::update/$1');
    $routes->post('suppliers/(:num)/delete', 'SupplierController::delete/$1');

    // Work Orders
    $routes->get('work-orders', 'WorkOrderController::index');
    $routes->get('work-orders/new', 'WorkOrderController::new');
    $routes->post('work-orders', 'WorkOrderController::create');
    $routes->get('work-orders/(:num)', 'WorkOrderController::show/$1');
    $routes->get('work-orders/(:num)/edit', 'WorkOrderController::edit/$1');
    $routes->post('work-orders/(:num)/update', 'WorkOrderController::update/$1');
    $routes->post('work-orders/(:num)/status', 'WorkOrderController::status/$1');
    $routes->post('work-orders/(:num)/complete', 'WorkOrderController::complete/$1');
    $routes->post('work-orders/parts/(:num)/issue', 'WorkOrderController::issuePart/$1');

    // Inventory
    $routes->get('inventory', 'InventoryController::index');
    $routes->get('inventory/in', 'InventoryController::stockInForm');
    $routes->post('inventory/in', 'InventoryController::stockIn');
    $routes->get('inventory/adjust', 'InventoryController::adjustForm', ['filter' => 'group:owner']);
    $routes->post('inventory/adjust', 'InventoryController::adjust', ['filter' => 'group:owner']);
    $routes->get('inventory/history', 'InventoryController::history');
    $routes->get('inventory/export', 'InventoryController::export');

    // Invoices & Payments
    $routes->get('invoices', 'InvoiceController::index');
    $routes->post('invoices', 'InvoiceController::create');
    $routes->get('invoices/(:num)', 'InvoiceController::show/$1');
    $routes->get('invoices/(:num)/print', 'InvoiceController::print/$1');
    $routes->post('invoices/(:num)/pay', 'InvoiceController::pay/$1');

    $routes->get('payments', 'PaymentController::index');

    // Profil akun sendiri
    $routes->get('profile', 'ProfileController::edit');
    $routes->post('profile', 'ProfileController::update');

    // Owner
    $routes->group('', ['filter' => 'group:owner'], static function ($routes) {
        $routes->get('reports', 'ReportController::index');
        $routes->get('reports/export', 'ReportController::export');
        $routes->get('users', 'UserController::index');
        $routes->get('users/new', 'UserController::new');
        $routes->post('users', 'UserController::create');
        $routes->get('users/(:num)/edit', 'UserController::edit/$1');
        $routes->post('users/(:num)/update', 'UserController::update/$1');
        $routes->post('users/(:num)/delete', 'UserController::delete/$1');
        $routes->get('activity-logs', 'ActivityLogController::index');
    });
});
