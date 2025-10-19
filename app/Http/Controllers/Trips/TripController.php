<?php

namespace App\Http\Controllers\Trips;

use App\Helpers\Accounting;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Trips\Citys;
use App\Models\Trips\TripBooking;
use App\Models\Trips\TripPassenger;
use App\Models\Trips\newTrip;
use App\Models\wallet\Customer_mlti_wallet;
use App\Models\wallet\CustomerWallet;
use App\Models\wallet\Wallet_transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Expr\Cast\Double;

class TripController extends Controller
{

    public function getTrips()
    {
        $query = newTrip::query()
            ->with(['entity', 'departureCity', 'destinationCity'])
            ->get();
        return response(['data' => $query]);
    }

    public function search2(Request $request)
    {
        $request->validate([
            'departure_city_id' => 'required|exists:citiys,id',
            'destination_city_id' => 'required|exists:citiys,id',
            'date' => 'required|date',
            'transportation_type' => 'nullable|in:bus,car'
        ]);
        $query = newTrip::query()
            ->with(['company', 'departureCity', 'destinationCity'])
            ->where('departure_city_id', $request->departure_city_id)
            ->where('destination_city_id', $request->destination_city_id)
            ->whereDate('departure_time', $request->date)
            // ->where('available_seats', '>', 0)
            ->where('is_active', true);

        if ($request->transportation_type) {
            $query->where('transportation_type', $request->transportation_type);
        }
        $trips = $query->get();
        return response()->json(['trips' => $trips]);
    }

    public function book(Request $request)
    {
        $request->validate([
            'trip_id' => 'required|exists:ntrips,id',
            'departure_city_id' => 'required|exists:citiys,id',
            'destination_city_id' => 'required|exists:citiys,id',
            'transportation_type' => 'nullable|in:bus,vip',
            // 'date' => 'required|date',
            // 'passengers' => 'required|array|min:1',
            // 'passengers.*.name' => 'required|string',
            // 'passengers.*.passport_number' => 'required|string',
            // 'passengers.*.phone_number' => 'nullable|string',
            // 'passengers.*.is_primary' => 'required|boolean'
        ]);
        $trip = newTrip::findOrFail($request->trip_id);
        return response()->json([
            'data' => $trip,
            'message' => 'Not enough seats available'
        ], 400);
        // if ($trip->available_seats < count($request->passengers)) {
        //     return response()->json([
        //         'message' => 'Not enough seats available'
        //     ], 400);
        // }
        DB::beginTransaction();
        try {
            $primaryPassenger = collect($request->passengers)
                ->firstWhere('is_primary', true);
            $booking = TripBooking::create([
                'trip_id' => $trip->id,
                'user_id' => auth()->id(),
                'passenger_name' => $primaryPassenger['name'],
                'passport_number' => $primaryPassenger['passport_number'],
                'phone_number' => $primaryPassenger['phone_number'] ?? null,
                'total_price' => $trip->price * count($request->passengers),
                'currency' => $trip->currency,
                'entity_id' => $trip->entity_id
            ]);

            foreach ($request->passengers as $passenger) {
                TripPassenger::create([
                    'trip_booking_id' => $booking->id,
                    'name' => $passenger['name'],
                    'passport_number' => $passenger['passport_number'],
                    'phone_number' => $passenger['phone_number'] ?? null,
                    'is_primary' => $passenger['is_primary']
                ]);
            }
            $trip->decrement('available_seats', count($request->passengers));
            DB::commit();
            return response()->json([
                'booking' => $booking->load(['trip', 'passengers'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Booking failed'
            ], 500);
        }
    }

    public function getEntity()
    {
        $var = Auth::user()->entity->id;
        return response()->json([
            'message' => $var
        ], 400);
    }

    public function testwallet(Request $request)
    {
        // DB::beginTransaction();
        $request->validate([

            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string',

        ]);
        // try {
        DB::beginTransaction();

        // Get user's wallet
        $usid = auth('api')->user();
        $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
            ->whereHas('currency', function ($query) use ($request) {
                $query->where('currency_code', $request->currency);
            })
            ->with('currency')
            ->firstOrFail();



        // Check if wallet has sufficient balance
        if ($wallet->balance < $request->amount) {
            return response()->json([
                'message' => 'رصيد المحفظة غير كافي'
            ], 400);
        }
        $previousBalance = $wallet->balance;
        $wallet->balance -= $request->amount;
        $wallet->save();
        $transaction = Wallet_transaction::create([
            'payable_type' => Customer_mlti_wallet::class,
            'payable_id' => $wallet->user_id,
            'wallet_id' => $wallet->id,
            'uuid' => (string) Str::uuid(),
            'type' => 'withdraw',
            'amount' => $request->amount,
            'confirmed' => true,
            'meta' => [
                'trip_id' => $wallet->id,
                'currency' => $request->currency,
                'previous_balance' => $previousBalance,
                'new_balance' => $wallet->balance,
                // 'description' => "Payment for trip {$trip->id}",
                'description' => "Payment for trip {$wallet->id}",
            ],
            'entitie_id' => auth()->user()->entity_id,
        ]);

        // Update wallet balance
        $wallet->balance -= $request->amount;
        $wallet->save();
        // Update wallet balance
        // $wallet->withdraw($request->amount);
        // $wallet->depos($request->amount);

        DB::commit();

        return response()->json([
            'message' => 'تم معالجة الدفع بنجاح',
            'transaction' => $transaction
        ]);

        // }
        //  catch (\Exception $e) {
        //     DB::rollBack();
        //     return response()->json([
        //         'message' => 'فشلت عملية الدفع'
        //     ], 500);
        // }
    }

    public function processWalletPayment(Request $request)
    {
        $request->validate([
            'trip_id' => 'required|exists:ntrips,id',
            'departure_city_id' => 'required|exists:citiys,id',
            'destination_city_id' => 'required|exists:citiys,id',
            'transportation_type' => 'nullable|in:bus,vip',
            'date' => 'required|date',
            'name' => 'required|string',
            'passport_number' => 'required|string',
            'phone_number' => 'nullable|string',
            'pass_photo' => 'required|string', // Base64 encoded image
            'birth_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string',
        ]);
        // ['bus', 'car','vip']
        try {
            DB::beginTransaction();
            // Get user's wallet
            $wallet = Customer_mlti_wallet::where('user_id', auth()->id())
                ->whereHas('currency', function ($query) use ($request) {
                    $query->where('currency_code', $request->currency);
                })
                ->with('currency')
                ->first();
            if (!$wallet) {
                return response()->json(['message' => 'لايوجد مع العميل محفظة للدفع  '], 404);
            }

            // Check if wallet has sufficient balance
            if ($wallet->balance < $request->amount) {
                return response()->json([
                    'message' => 'رصيد المحفظة غير كافي'
                ], 400);
            }

            // Get trip details
            $trip = newTrip::findOrFail($request->trip_id);
            $passPhoto = null;
            if ($request->pass_photo) {
                $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->pass_photo));
                $fileName = 'passport_photos/' . uniqid() . '.jpg';
                Storage::disk('public')->put($fileName, $image);
                $passPhoto = $fileName;
            }

            // Handle transfer photo
            $booking = TripBooking::create([
                'trip_id' => $trip->id,
                'user_id' => auth()->id(),
                'passenger_name' => $request->name,
                'passport_number' => $request->passport_number,
                'phone_number' => $request->phone_number ?? null,
                'total_price' => $trip->price,
                'currency' => $trip->currency,
                'pass_photo' => $passPhoto,
                'birth_date' => $request->birth_date,
                'entity_id' => $trip->entity_id
            ]);

            TripPassenger::create([
                'trip_booking_id' => $booking->id,
                'name' => $request->name,
                'passport_number' => $request->passport_number,
                'phone_number' => $request->phone_number ?? null,
            ]);
            $previousBalance = $wallet->balance;
            $wallet->balance -= $request->amount;
            $wallet->save();

            // Create transaction record
            $transaction = Wallet_transaction::create([
                'payable_type' => Customer_mlti_wallet::class,
                'payable_id' => $wallet->user_id,
                'wallet_id' => $wallet->id,
                'uuid' => (string) Str::uuid(),
                'type' => 'withdraw',
                'amount' => $request->amount,
                'confirmed' => true,
                'meta' => [
                    'passport_number' => $request->passport_number,
                    'customer_mobile' => $request->phone_number ?? null,
                    'birth_date' => $request->birth_date,
                    'user_name' => auth()->user()->name ?? null, // Assuming you can access the user's name
                    'user_mobile' => auth()->user()->mobile ?? null, // Assuming you can access the user's mobile
                    'transaction_type' => 'trip_booking',
                    'transaction_description' => "Payment for trip {$trip->id}",
                    'currency' => $request->currency,
                    'previous_balance' => (float) $previousBalance,
                    'current_balance' =>  (float) $wallet->balance,
                    // Add other trip-specific details here if needed
                ],
            ]);
            // $transfer = CustomerWallet::where('id', $wallet->user_id)->first();
            // Log::info('user name :' . $transfer->mobile .'currencyId ID:' . $request->currency   . 'amount ID:
            // ' . $request->amount );

            // Update wallet balance
            // $helper = new Accounting();
            // $helper->InTranserforWallet_trip($wallet->user_id,
            // $request->amount,$request->currency);
            DB::commit();

            return response()->json([
                'message' => 'تم معالجة الدفع بنجاح',
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'فشلت عملية الدفع'
            ], 500);
        }
    }

    public function book_user(Request $request)
    {
        $request->validate([
            'trip_id' => 'required|exists:ntrips,id',
            'departure_city_id' => 'required|exists:citiys,id',
            'destination_city_id' => 'required|exists:citiys,id',
            'transportation_type' => 'nullable|in:bus,car',
            'date' => 'required|date',
            'name' => 'required|string',
            'passport_number' => 'required|string',
            'phone_number' => 'nullable|string',
            'pass_photo' => 'required|string', // Base64 encoded image
            'birth_date' => 'required|date',
            'transfer_photo' => 'nullable|string', // Base64 encoded image for transfer payment
        ]);

        $trip = newTrip::findOrFail($request->trip_id);

        DB::beginTransaction();
        try {
            $usid = auth('api')->user();
            $user = CustomerWallet::find($usid->id);

            // Handle passport photo
            $passPhoto = null;
            if ($request->pass_photo) {
                $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->pass_photo));
                $fileName = 'passport_photos/' . uniqid() . '.jpg';
                Storage::disk('public')->put($fileName, $image);
                $passPhoto = $fileName;
            }

            // Handle transfer photo
            $transferPhoto = null;
            if ($request->transfer_photo) {
                $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->transfer_photo));
                $fileName = 'transfer_photos/' . uniqid() . '.jpg';
                Storage::disk('public')->put($fileName, $image);
                $transferPhoto = $fileName;
            }

            $booking = TripBooking::create([
                'trip_id' => $trip->id,
                'user_id' => auth()->id(),
                'passenger_name' => $request->name,
                'passport_number' => $request->passport_number,
                'phone_number' => $request->phone_number ?? null,
                'total_price' => $trip->price,
                'currency' => $trip->currency,
                'pass_photo' => $passPhoto,
                'birth_date' => $request->birth_date,
                'transfer_photo' => $transferPhoto,
                // 'status' => $transferPhoto ? 'confirmed' : 'pending',
                'transfer_date' => $transferPhoto ? now() : null,
                'entity_id' => $trip->entity_id

            ]);

            TripPassenger::create([
                'trip_booking_id' => $booking->id,
                'name' => $request->name,
                'passport_number' => $request->passport_number,
                'phone_number' => $request->phone_number ?? null,
            ]);

            DB::commit();

            return response()->json([
                'booking' => $booking->load(['trip', 'passengers'])
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            // Delete uploaded files if exists
            if (isset($passPhoto) && Storage::disk('public')->exists($passPhoto)) {
                Storage::disk('public')->delete($passPhoto);
            }
            if (isset($transferPhoto) && Storage::disk('public')->exists($transferPhoto)) {
                Storage::disk('public')->delete($transferPhoto);
            }

            return response()->json([
                'message' => 'Booking failed: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function book_user(Request $request)
    // {
    //     $request->validate([
    //         'trip_id' => 'required|exists:ntrips,id',
    //         'departure_city_id' => 'required|exists:citiys,id',
    //         'destination_city_id' => 'required|exists:citiys,id',
    //         'transportation_type' => 'nullable|in:bus,car',
    //         'date' => 'required|date',
    //         'name' => 'required|string',
    //         'passport_number' => 'required|string',
    //         'phone_number' => 'nullable|string',
    //         'pass_photo' => 'required|string', // Base64 encoded image
    //         // 'birth_date' => 'null|date',
    //     ]);

    //     $trip = newTrip::findOrFail($request->trip_id);
    //     DB::beginTransaction();
    //     try {
    //         $usid = auth('api')->user();
    //         $user = CustomerWallet::find($usid->id);

    //         // Handle passport photo
    //         $passPhoto = null;
    //         if ($request->pass_photo) {
    //             // Convert base64 to file and store
    //             $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->pass_photo));
    //             $fileName = 'passport_photos/' . uniqid() . '.jpg';
    //             Storage::disk('public')->put($fileName, $image);
    //             $passPhoto = $fileName;
    //         }
    //         $booking = TripBooking::create([
    //             'trip_id' => $trip->id,
    //             'user_id' => auth()->id(),
    //             'passenger_name' => $request->name,
    //             'passport_number' => $request->passport_number,
    //             'phone_number' => $request->phone_number ?? null,
    //             'total_price' => $trip->price,
    //             'currency' => $trip->currency,
    //             'pass_photo' => $passPhoto,
    //             'birth_date' => $request->birth_date,
    //         ]);

    //         TripPassenger::create([
    //             'trip_booking_id' => $booking->id,
    //             'name' => $request->name,
    //             'passport_number' => $request->passport_number,
    //             'phone_number' => $request->phone_number ?? null,
    //         ]);
    //         DB::commit();
    //         return response()->json([
    //             'booking' => $booking->load(['trip', 'passengers'])
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollback();

    //         // Delete uploaded file if exists
    //         if (isset($passPhoto) && Storage::disk('public')->exists($passPhoto)) {
    //             Storage::disk('public')->delete($passPhoto);
    //         }

    //         return response()->json([
    //             'message' => 'Booking failed: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }
    public function uploadTransferPhoto(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:trip_bookings,id',
            'transfer_photo' => 'required|string', // Base64 encoded image
        ]);

        try {
            $booking = TripBooking::findOrFail($request->booking_id);

            // Handle transfer photo
            $image = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->transfer_photo));
            $fileName = 'transfer_photos/' . uniqid() . '.jpg';
            Storage::disk('public')->put($fileName, $image);

            // Update booking
            $booking->update([
                'transfer_photo' => $fileName,
                'status' => 'confirmed',
                'transfer_date' => now(),
            ]);

            return response()->json([
                'message' => 'Transfer photo uploaded successfully',
                'booking' => $booking
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }


    // public function book_user(Request $request)
    // {
    //     $request->validate([
    //         'trip_id' => 'required|exists:ntrips,id',
    //         'departure_city_id' => 'required|exists:citiys,id',
    //         'destination_city_id' => 'required|exists:citiys,id',
    //         'transportation_type' => 'nullable|in:bus,car',
    //         'date' => 'required|date',
    //         'name' => 'required|string',
    //         'passport_number' => 'required|string',
    //         'phone_number' => 'nullable|string',

    //     ]);
    //     $trip = newTrip::findOrFail($request->trip_id);
    //     DB::beginTransaction();
    //     $usid = auth('api')->user();
    //     $user  = CustomerWallet::find($usid->id);
    //     $booking = TripBooking::create([
    //         'trip_id' => $trip->id,
    //         'user_id' => auth()->id(),
    //         'passenger_name' => $request->name,
    //         'passport_number' => $request->passport_number,
    //         'phone_number' => $request->phone_number ?? null,
    //         'total_price' => $trip->price,
    //         'currency' => $trip->currency
    //     ]);

    //         TripPassenger::create([
    //             'trip_booking_id' => $booking->id,
    //             'name' => $request->name,
    //             'passport_number' => $request->passport_number,
    //             'phone_number' => $request->phone_number ?? null,
    //             // 'is_primary' => $passenger['is_primary']
    //         ]);

    //     DB::commit();
    //     return response()->json([
    //         'booking' => $booking->load(['trip', 'passengers'])
    //     ]);

    // }

    public function getBooking(TripBooking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'booking' => $booking->load(['trip', 'passengers'])
        ]);
    }

    public function index()
    {
        $trips = newTrip::with(['departureCity', 'destinationCity'])
            ->where('is_active', true)
            ->where('departure_time', '>=', now())
            ->orderBy('departure_time')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $trips
        ]);
    }

    public function userid()
    {
        $var = Auth::user()->entity;
        return response()->json([
            'message' => $var
        ], 400);
    }

    public function cities()
    {
        $cities = Citys::where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $cities
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'departure_city_id' => 'required|exists:citiys,id',
            'destination_city_id' => 'required|exists:citiys,id',
            'transportation_type' => 'required',
            'date' => 'nullable|date_format:Y-m-d',
        ]);

        $date = Carbon::parse($request->date);
        // ->with(['company','departureCity', 'destinationCity'])
        $trips = newTrip::with(['company', 'departureCity', 'destinationCity'])
            ->where('departure_city_id', $request->departure_city_id)
            ->where('destination_city_id', $request->destination_city_id)
            ->where('transportation_type', $request->transportation_type)
            ->where('is_active', true)
            ->whereDate('departure_time', $date)
            ->orderBy('departure_time')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $trips
        ]);
    }

    public function show($id)
    {
        $trip = newTrip::with(['departureCity', 'destinationCity'])
            ->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => $trip
        ]);
    }
}
