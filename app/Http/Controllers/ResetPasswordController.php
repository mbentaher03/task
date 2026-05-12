<?php
namespace App\Http\Controllers;

use App\Classe\Mail;
use App\Models\ResetPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    // STEP 1 — Show email form
    public function index()
    {
        if (auth()->check()) {
            return redirect('/');
        }
        return view('reset_password.index');
    }

    // STEP 2 — Send 6-digit code by email
    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Aucun compte associe a cet email.');
        }

        // Generate 6-digit code
        $code = strval(random_int(100000, 999999));

        // Delete old tokens for this user
        ResetPassword::where('user_id', $user->id)->delete();

        // Save token + code
        ResetPassword::create([
            'user_id'    => $user->id,
            'token'      => uniqid('reset_', true),
            'code'       => $code,
            'created_at' => now(),
        ]);

        // Build email content
        $content  = "Bonjour <strong>" . $user->name . "</strong>,<br><br>";
        $content .= "Vous avez demande la reinitialisation de votre mot de passe.<br><br>";
        $content .= "Votre code de verification est :<br><br>";
        $content .= "<div style='font-size:32px;font-weight:bold;letter-spacing:8px;
                     background:#f4f4f4;padding:20px;text-align:center;
                     border-radius:8px;width:fit-content;margin:auto'>";
        $content .= $code;
        $content .= "</div><br>";
        $content .= "Ce code est valable pendant <strong>30 minutes</strong>.<br>";
        $content .= "Si vous n'avez pas fait cette demande, ignorez cet email.<br><br>";
        $content .= "L'equipe Nexus-Board";

        // Send email
        $mail = new Mail();
        $mail->send(
            $user->email,
            $user->name,
            'Votre code de verification - Nexus-Board',
            $content
        );

        // Store email in session
        session(['reset_email' => $user->email]);

        return redirect()->route('reset_password.verify')
                         ->with('success', 'Un code a 6 chiffres a ete envoye a ' . $user->email);
    }

    // STEP 3 — Show code verification form
    public function showVerifyForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('reset_password.index')
                             ->with('error', 'Veuillez d\'abord entrer votre email.');
        }
        return view('reset_password.verify');
    }

    // STEP 4 — Verify the code
    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $email = session('reset_email');

        if (!$email) {
            return redirect()->route('reset_password.index')
                             ->with('error', 'Session expiree. Recommencez.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('reset_password.index')
                             ->with('error', 'Utilisateur introuvable.');
        }

        $resetPassword = ResetPassword::where('user_id', $user->id)
                                       ->where('code', $request->code)
                                       ->first();

        if (!$resetPassword) {
            return back()->with('error', 'Code incorrect. Verifiez votre email.');
        }

        // Check expiry (30 minutes)
        if ($resetPassword->created_at->addMinutes(30)->isPast()) {
            $resetPassword->delete();
            session()->forget('reset_email');
            return redirect()->route('reset_password.index')
                             ->with('error', 'Code expire. Veuillez recommencer.');
        }

        // Store token in session
        session(['reset_token' => $resetPassword->token]);

        return redirect()->route('reset_password.form')
                         ->with('success', 'Code verifie! Choisissez un nouveau mot de passe.');
    }

    // STEP 5 — Show new password form
    public function showResetForm()
    {
        if (!session('reset_token')) {
            return redirect()->route('reset_password.index')
                             ->with('error', 'Acces non autorise.');
        }
        return view('reset_password.reset');
    }

    // STEP 6 — Save new password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        $token = session('reset_token');

        if (!$token) {
            return redirect()->route('reset_password.index')
                             ->with('error', 'Session expiree. Recommencez.');
        }

        $resetPassword = ResetPassword::where('token', $token)->first();

        if (!$resetPassword) {
            return redirect()->route('reset_password.index')
                             ->with('error', 'Lien invalide.');
        }

        // Update password
        $resetPassword->user->update([
            'password' => Hash::make($request->password)
        ]);

        // Clean up
        $resetPassword->delete();
        session()->forget(['reset_email', 'reset_token']);

        return redirect()->route('login')
                         ->with('success', 'Mot de passe mis a jour! Connectez-vous.');
    }
}