<?php

Route::get('/login', 'AuthController@login')
    ->middleware('guest');

Route::post('/login', 'AuthController@login')
    ->middlewareGroup('guest');

Route::get('/register', 'AuthController@register')
    ->middleware('guest');

Route::post('/register', 'AuthController@register')
    ->middlewareGroup('guest');

Route::get('/dashboard', 'DashboardController@index')
    ->middlewareGroup('auth');

Route::post('/logout', 'AuthController@logout')
    ->middlewareGroup('auth');

Route::get('/tenders/approve', 'TenderController@approve')
    ->middlewareGroup('auth');

Route::get('/tenders/{id}', 'TenderController@show')
    ->middlewareGroup('auth');

Route::post('/tenders/{id}/approve', 'TenderController@approve')
    ->middleware('can:approve,Tender');

Route::get('/dashboard/admin', 'DashboardController@admin')
    ->middlewareGroup('auth');

Route::get('/dashboard/officer', 'DashboardController@officer')
    ->middlewareGroup('auth');

Route::get('/dashboard/vendor', 'DashboardController@vendor')
    ->middlewareGroup('auth');
