<?php

namespace App\Controllers\Api;

use App\Services\Finance\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PaymentController extends APIController
{
    public function intent(Request $request)
    {
        $rules = [
            'booking_id' => 'required|integer',
            'method' => 'required|string',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return $this->sendJson([
                'status' => 0,
                'message' => $validator->errors(),
            ]);
        }
        $user = get_user_by_access_token($request->bearerToken());
        $table = (string)$request->get('booking_table', 'booking');
        if (!$user || !in_array($table, ['booking', 'bookings'], true) || !Schema::hasTable($table)) {
            return response()->json(['status' => 0, 'message' => 'Booking unavailable'], 403);
        }
        $owned = DB::table($table)->where($table === 'booking' ? 'ID' : 'id', (int)$request->get('booking_id'))
            ->where($table === 'booking' ? 'buyer' : 'user_id', $user->id)->exists();
        if (!$owned) {
            return response()->json(['status' => 0, 'message' => 'Booking unavailable'], 404);
        }
        return $this->sendJson(app(PaymentService::class)->createIntent(
            (int)$request->get('booking_id'),
            (string)$request->get('method'),
            (string)$request->get('booking_table', 'booking')
        ));
    }

    public function checkout(Request $request)
    {
        $rules = [
            'booking_id' => 'required|integer',
            'method' => 'required|string',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return $this->sendJson([
                'status' => 0,
                'message' => $validator->errors(),
            ]);
        }
        $user = get_user_by_access_token($request->bearerToken());
        $table = (string)$request->get('booking_table', 'booking');
        if (!$user || !in_array($table, ['booking', 'bookings'], true) || !Schema::hasTable($table)) {
            return response()->json(['status' => 0, 'message' => 'Booking unavailable'], 403);
        }
        $owned = DB::table($table)->where($table === 'booking' ? 'ID' : 'id', (int)$request->get('booking_id'))
            ->where($table === 'booking' ? 'buyer' : 'user_id', $user->id)->exists();
        if (!$owned) {
            return response()->json(['status' => 0, 'message' => 'Booking unavailable'], 404);
        }
        return $this->sendJson(app(PaymentService::class)->createIntent(
            (int)$request->get('booking_id'),
            (string)$request->get('method'),
            (string)$request->get('booking_table', 'booking')
        ));
    }

    public function webhook(Request $request)
    {
        $gateway = (string)$request->get('gateway', 'stripe');
        return $this->sendJson(app(PaymentService::class)->handleWebhook($gateway, $request));
    }
}
