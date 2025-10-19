<?php

namespace App\Http\Controllers\Trips;
use App\Http\Controllers\Controller;
use App\Models\Trips\Booking;
use App\Models\Trips\Room;
use App\Models\Trips\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{

    // public function sab_ballance_api(Request $reqs)
    // {
    //     // Generate the URL for the external API request
    //     $usid = auth('api')->user();
    //     $amount = $reqs->num * 120;
    //     $user = CustomerWallet::with('wallet')->find($usid->id);
    //     if ($user->balance >= $amount) {
    //         $url = $this->domainName . '/sabaunits?&userid=' . $reqs->userId .
    //             '&mobile=' . $reqs->mobile .
    //             '&transid=' . $this->transid .
    //             '&token=' .  $this->GenerateToken($this->transid, $reqs->mobile, $reqs->userId) .
    //             '&num=' . $reqs->num;

    //         $response = Http::withoutVerifying()->post($url);
    //         $statusCode = $response->status();
    //         $responseBody = json_decode($response->getBody(), true);
    //         // Check if the response from the API was successful
    //         if (isset($responseBody['resultCode']) && $responseBody['resultCode'] == 0) {
    //             // If successful, create a new record in YM_bill_ballance_table
    //             $resdata = YM_bill_ballance_table::create([
    //                 'userId' => $reqs->userId,
    //                 'Op_type' => 'شحن وحدات سبأفون حسب الطلب ',
    //                 'Op_resultCode' => $responseBody['resultCode'],
    //                 'Op_resultDesc' => $responseBody['resultDesc'],
    //                 'mobile' => $reqs->mobile,
    //                 'amount' => $reqs->num,
    //                 'Op_transid' => $responseBody['transid'],
    //                 'Op_ref_id' => $responseBody['ref_id'] ?? null,
    //                 'price' => $responseBody['price'] ?? null,
    //                 'Account_id' => $user->account_id,
    //             ]);
    //             // Call additional processing if needed
    //             $helper = new Accounting();
    //             $helper->InTranseferBallance($resdata->id);
    //             // Return JSON response for a successful operation
    //             // $user_deposit->withdraw($amountWithComm,$metadata);
    //             $price=$responseBody['price'];
    //             $metadata = [
    //                 'operation' => $responseBody['resultDesc'],
    //                 'description' => '   تسديد رصيد سبأفون    #  ' .
    //                     'من حساب العميل' . '    ' . $user->mobile,
    //                 "pre_ballance" => 'الرصيد السابق#'   . '    ' . $user->balance,
    //                 "current_balance" => 'الرصيد الحالي #' . '    ' .($user->balance-$price),
    //                 "user_deposit" =>  'صاحب الحركة' . ' # ' .  '  ' .  $user->name,
    //                 "user_withdraw" =>  ' المستلم' . ' # ' .  '  ' .  $reqs->mobile,
    //                 'price' => $price,
    //             ];
    //             $user->withdraw($price, $metadata);
    //             // $user->withdraw($responseBody['price']);
    //             return response()->json([
    //                 'success' => true,
    //                 'message' => $responseBody['resultDesc'],
    //                 'data' => $responseBody,
    //             ], 200);
    //         } else {
    //             // If the response indicates a failure, return the failure message
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => $responseBody['resultDesc'] ?? 'Operation failed',
    //             ], $statusCode);
    //         }
    //     } else {
    //         return response()->json(['message' => 'رصيد المحفظه غير كافي'], 400);
    //     }
    // }

    public function bookTrip(Request $request)
    {
        $usid = auth('api')->user();
        $request->validate([
            // 'trip_id' => 'required|exists:trips,id',
            // 'guests' => 'required|integer|min:1',
            'departure_location'=>'required',
            'destination_location'=>'required',
            'transportation_type'=>'required',
            'price'=>'required',

        ]);
        $trip = Trip::findOrFail($request->trip_id);

        if ($trip->available_seats < $request->guests) {
            return response()->json([
                'message' => 'Not enough seats available'
            ], 400);
        }
        DB::beginTransaction();
        try {
            $booking = Booking::create([
                'user_id' => auth()->id(),
                'bookable_type' => Trip::class,
                'bookable_id' => $trip->id,
                'guests' => $request->guests,
                'total_price' => $trip->price * $request->guests,
                'status' => 'pending',
                'payment_status' => 'pending',
            ]);

            $trip->decrement('available_seats', $request->guests);

            DB::commit();

            return response()->json([
                'booking' => $booking->load('bookable')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Booking failed'
            ], 500);
        }
    }

    public function bookRoom(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after:today',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
        ]);

        $room = Room::findOrFail($request->room_id);

        // Check room availability
        $existingBookings = Booking::where('bookable_type', Room::class)
            ->where('bookable_id', $room->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('check_in', [$request->check_in, $request->check_out])
                    ->orWhereBetween('check_out', [$request->check_in, $request->check_out]);
            })
            ->count();

        if ($existingBookings >= $room->quantity) {
            return response()->json([
                'message' => 'Room not available for selected dates'
            ], 400);
        }

        $nights = now()->parse($request->check_in)->diffInDays(now()->parse($request->check_out));
        $totalPrice = $room->price_per_night * $nights;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'bookable_type' => Room::class,
            'bookable_id' => $room->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guests' => $request->guests,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        return response()->json([
            'booking' => $booking->load('bookable')
        ]);
    }

    public function getBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('bookable')
            ->latest()
            ->paginate(15);

        return response()->json(['bookings' => $bookings]);
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:confirmed,cancelled'
        ]);

        if ($booking->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $booking->update(['status' => $request->status]);

        return response()->json(['booking' => $booking]);
    }
}
