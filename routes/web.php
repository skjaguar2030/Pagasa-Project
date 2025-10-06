<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\Contact;
use App\Livewire\About;
use App\Livewire\EmployerPage;
use App\Livewire\IndividualPage;

Route::get('/', Home::class)->name('home');
Route::get('/contact', Contact::class)->name('contact');
Route::get('/about', About::class)->name('about');
Route::get('/services-employer', EmployerPage::class)->name('employer-page');
Route::get('/services-individual', IndividualPage::class)->name('individual-page');