<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SmsApiService;

class SmsApiController extends Controller
{
    public function __construct(protected SmsApiService $smsapi) {}

    public function send(Request $request)
    {
        $request->validate([
            'phone'   => 'required|string',
            'message' => 'required|string|max:160',
        ]);

        $this->smsapi->send($request->phone, $request->message);

        return response()->json(['status' => 'SMS sent successfully']);
    }

    public function ping()
    {
        $authorized = $this->smsapi->ping();

        return response()->json(['authorized' => $authorized]);
    }
}
