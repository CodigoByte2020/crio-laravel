<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\CurriculumMail;

class CurriculumController extends Controller
{
    public function send(Request $request)
    {
        // Validación server-side
        $request->validate([
            'name'     => 'required|min:2',
            'mail'     => 'required|email',
            'tel'      => 'required|digits:10',
            'location' => 'required',
            'puesto'   => 'required',
            'file_cv'  => 'required|file|mimes:pdf|max:1024', // 1MB
        ]);

        // Guardar PDF en storage/app/solicitudes/
        $fecha     = now()->format('m-d-Y-H-i');
        $original  = pathinfo($request->file('file_cv')->getClientOriginalName(), PATHINFO_FILENAME);
        $fileName  = $fecha . '-' . $this->sanearString($original) . '.pdf';
        $path      = $request->file('file_cv')->storeAs('solicitudes', $fileName);

        $data = [
            'name'     => $request->name,
            'mail'     => $request->mail,
            'tel'      => $request->tel,
            'location' => $request->location,
            'puesto'   => $request->puesto,
            'file'     => $path, // ruta en storage
        ];

        $sendto = $this->resolveSendto($request->location);

        Mail::to($sendto)
            ->bcc(['gmcontrpuma@gmail.com', 'david.palomar.dapp@gmail.com'])
            ->send(new CurriculumMail($data));

        return response('success');
    }

private function resolveSendto(string $location): array
{
    switch ($location) {
        case 'corporativo':
            return ['ecastro@crio.com.mx', 'jhurtadog@crio.com.mx', 'plara@crio.com.mx', 'mrosadol@crio.com.mx', 'rindustriales@crio.com.mx'];
        case 'planta':
            return ['dsanchez@crio.com.mx', 'aocampo@crio.com.mx', 'oromero@crio.com.mx', 'jhurtadog@crio.com.mx'];
        case 'rastro':
            return ['acolli@crio.com.mx', 'ckoyoc@crio.com.mx', 'jmelchor@crio.com.mx', 'jhurtadog@crio.com.mx'];
        case 'macrobodega':
        case 'tekax':
        case 'valladolid':
        case 'campeche':
        case 'cdcarmen':
        case 'escarcega':
        case 'villahermosa':
            return ['jpinelo@crio.com.mx', 'fespadasc@crio.com.mx', 'ydpuc@crio.com.mx', 'jhurtadog@crio.com.mx'];
        case 'cancun':
        case 'chetumal':
        case 'cozumel':
        case 'playacarmen':
            return ['vmchan@crio.com.mx', 'jhurtadog@crio.com.mx'];
        default:
            return ['ecastro@crio.com.mx', 'dsanchez@crio.com.mx', 'aocampo@crio.com.mx', 'oromero@crio.com.mx', 'jhurtadog@crio.com.mx', 'acolli@crio.com.mx', 'ckoyoc@crio.com.mx', 'jmelchor@crio.com.mx', 'vmchan@crio.com.mx'];
    }
}

    private function sanearString(string $str): string
    {
        $str = strtolower(trim($str));
        $str = str_replace(
            ['á','é','í','ó','ú','ü','ñ',' '],
            ['a','e','i','o','u','u','n','-'],
            $str
        );
        $str = preg_replace('/[^a-z0-9\-]/', '', $str);
        return $str;
    }
}