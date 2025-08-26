<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Traits\Authorisable;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Exception;


class UsersAccountController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
  	public function __construct()
  	{
          $this->middleware(['auth']);
    }


    public function showResetPasswordForm()
    {
        return view('admin.users.accounts.password_reset');
    }

    public function resetPassword(Request $request)
    {
      try {

         $validator = Validator::make($request->all(), [
               'password' => [
                   'required',
                   'string',
                   'min:8',
                   'regex:/^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]+$/',
                   'confirmed',
               ],
           ]);

           if ($validator->fails()) {
             return back()->withInput()
                  ->withErrors(['unexpected_error' =>  "password validation failed"]);
            }


          $newPassword = bcrypt($request->get('password'));
          $oldPassword = bcrypt($request->get('old_password'));

          $user= Auth::user();
          if($user->password != $oldPassword){
            return back()->withInput()
                 ->withErrors(['unexpected_error' => "your old password doesnt not match with your new password"]);
          }

          $user->password = $newPassword;
          $user->save();
          return back()->with('success_message', 'Password was updated successfully');


      } catch (Exception $exception) {
         return back()->withInput()
             ->withErrors(['unexpected_error' => $exception->getMessage()]);
      }
    }

  }
