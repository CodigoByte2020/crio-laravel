<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name'                  => 'required|min:2',
            'tel'                   => 'required|digits:10',
            'mail'                  => 'required|email',
            'location'              => 'required',
            'message'               => 'required|min:25',
            'sendto'                => 'required|in:huevo,pollo,proveedores,facturas,trabajo,quejas',
            'cf-turnstile-response' => 'required',
        ]);

        // Verificar token con Cloudflare
        $turnstile = Http::withOptions(['verify' => false])
            ->asForm()
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret'   => config('services.turnstile.secret'),
                'response' => $request->input('cf-turnstile-response'),
                'remoteip' => $request->ip(),
            ]);

        Log::info('Turnstile response', $turnstile->json() ?? []);

        if (! $turnstile->json('success')) {
            return response()->json([
                'error'  => 'Captcha inválido',
                'detail' => $turnstile->json()
            ], 422);
        }

        $data = $request->only(['name', 'tel', 'mail', 'location', 'message', 'sendto']);

        $sendto = $this->resolveSendto($data['sendto']);

        Mail::to($sendto['to'])
            ->cc($sendto['cc'])
            ->bcc(['gmcontrpuma@gmail.com', 'david.palomar.dapp@gmail.com'])
            ->send(new ContactMail($data));

        return response('enviado', 200);
    }
    private function resolveSendto(string $sendto): array
    {
        $cc = 'mperez@crio.com.mx';

        switch ($sendto) {
            case 'huevo':
                $to = 'gbpool@crio.com.mx';
                break;
            case 'pollo':
                $to = 'vvarguez@crio.com.mx';
                break;
            case 'proveedores':
            case 'facturas':
                $to = 'compras@crio.com.mx';
                break;
            case 'trabajo':
                $to = [
                    'jpinelo@crio.com.mx',
                    'fespadasc@crio.com.mx',
                    'ydpuc@crio.com.mx',
                    'dsanchez@crio.com.mx',
                    'aocampo@crio.com.mx',
                    'oromero@crio.com.mx',
                    'vmchan@crio.com.mx',
                    'acolli@crio.com.mx',
                    'ckoyoc@crio.com.mx',
                    'jmelchor@crio.com.mx',
                    'ecastro@crio.com.mx',
                    'jhurtadog@crio.com.mx',
                ];
                break;
            case 'quejas':
                $to = 'mperez@crio.com.mx';
                break;
            default:
                $to = 'mperez@crio.com.mx';
                break;
        }

        // Si mperez ya es el destinatario principal, no agregarlo en CC
        if ($to === 'mperez@crio.com.mx') {
            $cc = null;
        }

        return ['to' => $to, 'cc' => $cc];
    }
}
