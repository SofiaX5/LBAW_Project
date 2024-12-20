<?php

namespace App\Http\Controllers;

use Mail;
use Illuminate\Http\Request;
use App\Mail\MailModel;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use TransportException;
use Exception;

class MailController extends Controller
{

    function toSend (){
        return view('pages.forgotPass');
    }

    function send(Request $request) {
        $user = User::where('email', $request->email)->first();
        if (!$user) return back()->with('error', 'No user found with the provided email.');

        $cod = mt_rand(1000, 9999);
        $missingVariables = [];
        $requiredEnvVariables = [
            'MAIL_MAILER',
            'MAIL_HOST',
            'MAIL_PORT',
            'MAIL_USERNAME',
            'MAIL_PASSWORD',
            'MAIL_ENCRYPTION',
            'MAIL_FROM_ADDRESS',
            'MAIL_FROM_NAME',
        ];
    
        foreach ($requiredEnvVariables as $envVar) {
            if (empty(env($envVar))) {
                $missingVariables[] = $envVar;
            }
        }
    
        if (empty($missingVariables)) {
            $mailData = [
                'email' => $request->email,
            ];

            try {
                $email = $request->email;
                Mail::to($request->email)->send(new MailModel($mailData, $cod));
                $status = 'Success!';
                $message = 'An email has been sent to ' . $request->email;
            } catch (TransportException $e) {
                $status = 'Error!';
                $message = 'SMTP connection error occurred during the email sending process to ' . $request->email;
            } catch (Exception $e) {
                $status = 'Error!';
                $message = 'An unhandled exception occurred during the email sending process to ' . $request->email;
            }

        } else {
            $status = 'Error!';
            $message = 'The SMTP server cannot be reached due to missing environment variables:';
        }

        $request->session()->flash('status', $status);
        $request->session()->flash('message', $message);
        $request->session()->flash('details', $missingVariables);
        return redirect()->route('password.edit', [
            'email' => $request->email,
            'code' => $cod,
        ])->with('success', 'A code has been sent to your email!');
    }

    function editPassword ($email, $code)
    {
        return view('pages.newPass', compact('email', 'code'));
    }

    function updatePassword(Request $request)
    {
        // Wrong code
        if ($request->code !== $request->newCode) { 
            return redirect()->route('password.edit', [
                'email' => $request->email,
                'code' => $request->code, ])->with('error', 'Your code is wrong.');
        }

        // Validate password
        $request->validate([
            'password' => 'nullable|string|min:8',
        ]);
        
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();    
        return redirect()->route('login.form')->with('success', 'Password updated successfully!');
    }
    
    
}
