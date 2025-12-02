<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\User;

use Illuminate\Support\Facades\DB;

use App\Models\Food;

use App\Models\Chef;

use App\Models\Cart;

use App\Models\Order;

use App\Models\Weekly;

use App\Models\Reservation;

use App\Models\Table;

use App\Models\ReservationMenu;

class HomeController extends Controller
{
    public function index()
    {
        $data = food::all();
        $data2 = chef::all();
        $data3 = weekly::all();
        $data4 = table::where('is_available', 1)->get();

        $user_id = Auth::id();
        $count = cart::where('user_id', $user_id)->count();

        return view('home', compact("data", "data2", "data3", "data4", "count", "user_id"));
    }

    public function redirects()
    {
        $data = food::all();
        $data2 = chef::all();
        $data3 = weekly::all();
        $data4 = table::where('is_available', 1)->get();

        $usertype = Auth::user()->usertype;

        if ($usertype == "1") {
            return view('admin.adminhome');
        } else {

            $user_id = Auth::id();

            $count = cart::where('user_id', $user_id)->count();

            return view('home', compact("data", "data2", "data3", "data4", 'count', "user_id"));
        }
    }

    public function addcart(Request $request, $id)
    {
        if (Auth::id()) {

            $user_id = Auth::id();

            $food_id = $id;

            $quantity = $request->quantity;

            $cart = new cart;

            $cart->user_id = $user_id;

            $cart->food_id = $food_id;

            $cart->quantity = $quantity;

            $cart->save();

            return redirect()->back();
        } else {
            return redirect('/login');
        }
    }

    public function showcart(Request $request, $id)
    {


        if (Auth::id() == $id) {
            $user_id = Auth::id();

            $count = cart::where('user_id', $user_id)->count();

            $data = cart::where('user_id', $id)
                ->join('food', "carts.food_id", '=', 'food.id')
                ->select('carts.id as cart_id', 'carts.quantity as quantity', 'food.title', 'food.price', 'food.image')
                ->get();


            return view('showcart', compact("count", "data"));
        } else {
            return redirect('/');
        }
    }

    public function deletecart($id)
    {

        $data = cart::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function orderconfirm(Request $request)
    {
        foreach ($request->foodname as $key => $foodname) {
            $data = new order;

            // No need to use request again since you already mention that above
            $data->foodname = $foodname;
            $data->price = $request->price[$key];
            $data->quantity = $request->quantity[$key];
            $data->name = $request->name;
            $data->phone = $request->phone;
            $data->address = $request->address;

            $data->save();
        }

        return redirect()->back();
    }

    public function reservation(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Unauthorized access');
        }

        // Simpan semua data ke SESSION dulu
        $reservationData = [
            'user_id' => $id,
            'phone' => $request->phone,
            'guest' => $request->guest,
            'date' => $request->date,
            'time' => $request->time,
            'table_id' => $request->table_id,
            'message' => $request->message,
            'menus' => $request->menus,            // <-- ikut disimpan
            'quantities' => $request->quantities,  // <-- ikut disimpan
        ];

        session(['reservation' => $reservationData]);

        return redirect('/payment');
    }

    public function paymentPage()
    {
        $reservation = session('reservation');

        if (!$reservation) {
            return redirect('/')->with('error', 'Session expired');
        }

        $menus = [];
        $grandTotal = 0; // <-- total semua menu

        foreach ($reservation['menus'] as $index => $food_id) {
            $food = Food::find($food_id);

            if ($food) {
                $subtotal = $food->price * $reservation['quantities'][$index];

                $menus[] = [
                    'name' => $food->title,
                    'price' => $food->price,
                    'image' => $food->image,
                    'quantity' => $reservation['quantities'][$index],
                    'total' => $subtotal,
                ];

                $grandTotal += $subtotal; // <-- tambahkan ke total besar
            }
        }

        return view('payment', [
            'reservation' => $reservation,
            'menus' => $menus,
            'grandTotal' => $grandTotal, // <-- kirim ke blade
        ]);
    }


    public function paymentCheckout()
    {
        $data = session('reservation');
        if (!$data) {
            return redirect('/')->with('error', 'No reservation data found.');
        }

        // 1. Buat reservasi
        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'phone' => $data['phone'],
            'guest' => $data['guest'],
            'date' => $data['date'],
            'time' => $data['time'],
            'message' => $data['message'],
            'table_id' => $data['table_id'],
        ]);

        // 2. Simpan makanan
        foreach ($data['menus'] as $i => $foodId) {
            ReservationMenu::create([
                'reservation_id' => $reservation->id,
                'food_id' => $foodId,
                'quantity' => $data['quantities'][$i]
            ]);
        }

        // 3. Update table jadi not available
        Table::where('id', $data['table_id'])->update(['is_available' => 0]);

        // 4. Hapus session
        session()->forget('reservation');

        return redirect('/')->with('success', 'Reservation completed!');
    }




    public function showreservation(Request $request, $id)
    {
        if (Auth::id() == $id) {
            $user_id = Auth::id();


            $data = Reservation::with(['user', 'foods.food', 'table'])
                ->where('user_id', $user_id)
                ->get();


            return view('showreservation', compact("data", "user_id"));
        } else {
            return redirect('/');
        }
    }
}
