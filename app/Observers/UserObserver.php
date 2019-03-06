<?php

namespace App\Observers;
use App\User;
use App\Emails;
use Illuminate\Support\Facades\Mail;
class UserObserver
{
    public function created(User $user)
    {
    	
    }
    public function updated(User $user)
    {

    }
}