<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CustomerDetail;
use App\Models\User;
use domain\Facades\UserFacade\CustomerFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CustomerAuthController extends Controller
{
    public function ajaxLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found.'], 404);
        }

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            
            $this->mergeCart($user->id);

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'user' => [
                    'first_name' => $user->customerDetail->first_name ?? $user->name,
                    'role' => $user->role
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Invalid credentials.'], 401);
    }

    public function ajaxRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'f_name' => 'required|string|max:255',
            'l_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            // 'phone' => 'required|unique:customer_details,phone_number',
            'password' => 'required|string|min:8|confirmed',
            // 'dial_code' => 'required',
            // 'address' => 'required',
            // 'city' => 'required',
            // 'state' => 'required',
            // 'postal_code' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $data = $request->all();
        $data['first_name'] = $request->f_name;
        $data['last_name'] = $request->l_name;
        // $data['phone_number'] = $request->phone;
        $data['inventory_id'] = 2; // Default for customers

        $user = CustomerFacade::storeCustomer($data);

        if ($user) {
            Auth::login($user);
            $this->mergeCart($user->id);

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'user' => [
                    'first_name' => $user->customerDetail->first_name,
                    'role' => $user->role
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Registration failed.'], 500);
    }

    private function mergeCart($userId)
    {
        if (session()->has('temp_id')) {
            $tempId = session('temp_id');
            Cart::where('temp_id', $tempId)
                ->whereNull('user_id')
                ->update(['user_id' => $userId]);
        }
    }
}
