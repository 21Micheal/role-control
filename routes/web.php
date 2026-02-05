<?php

Route::get('/login', 'AuthController@login')
    ->middleware('guest');

Route::post('/login', 'AuthController@authenticate')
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



