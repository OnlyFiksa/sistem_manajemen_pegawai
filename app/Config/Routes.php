<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// 1. GUEST ROUTES (Bebas Akses)
// ==========================================
$routes->get('/', 'AuthController::index'); 
$routes->get('/login', 'AuthController::index');
$routes->post('/auth/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');

// ==========================================
// 2. ADMIN ROUTES (Gembok Khusus Admin)
// ==========================================
$routes->group('', ['filter' => 'role:admin'], function($routes) {
    
    // Departments (Task 4)
    $routes->get('/departments', 'DepartmentController::index');
    $routes->get('/departments/create', 'DepartmentController::create');
    $routes->post('/departments/store', 'DepartmentController::store');
    $routes->get('/departments/edit/(:num)', 'DepartmentController::edit/$1');
    $routes->post('/departments/update/(:num)', 'DepartmentController::update/$1');
    $routes->get('/departments/delete/(:num)', 'DepartmentController::delete/$1');

    // Positions (Task 4)
    $routes->get('/positions', 'PositionController::index');
    $routes->get('/positions/create', 'PositionController::create');
    $routes->post('/positions/store', 'PositionController::store');
    $routes->get('/positions/edit/(:num)', 'PositionController::edit/$1');
    $routes->post('/positions/update/(:num)', 'PositionController::update/$1');
    $routes->get('/positions/delete/(:num)', 'PositionController::delete/$1');

    // Employees (Task 5 & 6)
    $routes->get('/employees', 'EmployeeController::index');
    $routes->get('/employees/create', 'EmployeeController::create');
    $routes->post('/employees/store', 'EmployeeController::store');
    $routes->get('/employees/edit/(:num)', 'EmployeeController::edit/$1');
    $routes->post('/employees/update/(:num)', 'EmployeeController::update/$1');
    $routes->get('/employees/delete/(:num)', 'EmployeeController::delete/$1');
});

// ==========================================
// 3. PEGAWAI ROUTES (Gembok Khusus Pegawai)
// ==========================================
$routes->group('', ['filter' => 'role:pegawai'], function($routes) {
    // Task 8
    $routes->get('/profile', 'ProfileController::index');
    $routes->get('/profile/edit', 'ProfileController::edit');
    $routes->post('/profile/update', 'ProfileController::update');
});

// ==========================================
// 4. RESTful API ROUTES (Task 10)
// ==========================================
// API biasanya tidak menggunakan session filter agar bisa diakses Postman
$routes->group('api', function($routes) {
    $routes->get('employees', 'ApiController::index');
    $routes->get('employees/(:num)', 'ApiController::show/$1');
    $routes->post('employees', 'ApiController::create');
    $routes->put('employees/(:num)', 'ApiController::update/$1');
    $routes->delete('employees/(:num)', 'ApiController::delete/$1');
});