<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

use App\Models\Food;

use App\Models\Reservation;

use App\Models\Chef;

use App\Models\Order;

use App\Models\Weekly;

use App\Models\Table;

use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function user()
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = user::all();
            return view("admin.user", compact("data"));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function deleteuser($id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = user::find($id);
            $data->delete();
            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function search_user(Request $request)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $search = $request->search_user;
            $data = user::where('name', 'Like', '%' . $search . '%')
                ->orWhere('email', 'Like', '%' . $search . '%')
                ->get();

            return view('admin.user', compact('data'));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }



    public function deletemenu($id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = food::find($id);
            $data->delete();
            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function updatemenu($id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = food::find($id);
            return view("admin.updatemenu", compact("data"));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = food::find($id);

            $image = $request->image;

            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $request->image->move('foodimage', $imagename);

            $data->image = $imagename;

            $data->title = $request->title;

            $data->price = $request->price;

            $data->description = $request->description;

            $data->save();

            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function foodmenu()
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = food::all();
            return view("admin.foodmenu", compact("data"));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function upload(Request $request)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {

            $data = new food;

            $image = $request->image;

            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $request->image->move('foodimage', $imagename);

            $data->image = $imagename;

            $data->title = $request->title;

            $data->price = $request->price;

            $data->description = $request->description;

            $data->save();

            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function viewreservation()
    {

        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = reservation::all();
            return view("admin.adminreservation", compact("data"));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function deletereservation($id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = reservation::find($id);
            $data->delete();
            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function search_reservation(Request $request)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $search = $request->search_reservation;
            $data = reservation::where('name', 'Like', '%' . $search . '%')
                ->orWhere('email', 'Like', '%' . $search . '%')
                ->get();

            return view('admin.adminreservation', compact('data'));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function viewchef()
    {
        $data = chef::all();
        return view("admin.adminchef", compact("data"));
    }

    public function uploadchef(Request $request)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {

            $data = new chef;

            $image = $request->image;

            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $request->image->move('chefimage', $imagename);

            $data->image = $imagename;

            $data->name = $request->name;

            $data->specialty = $request->specialty;

            $data->save();

            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function deletechef($id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = chef::find($id);
            $data->delete();
            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function updatechef($id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = chef::find($id);
            return view("admin.updatechef", compact("data"));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function updatechefs(Request $request, $id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = chef::find($id);

            $image = $request->image;

            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $request->image->move('chefimage', $imagename);

            $data->image = $imagename;

            $data->name = $request->name;

            $data->specialty = $request->specialty;

            $data->save();

            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function orders()
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = order::all();
            return view('admin.orders', compact('data'));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function deleteorder($id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = order::find($id);
            $data->delete();
            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function weeklyoffer()
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = weekly::all();
            return view('admin.adminweekly', compact('data'));
        } else {
            $data3 = weekly::all();
            return view('weeklyoffer', compact('data3'));
        }
    }

    public function uploadweekly(Request $request)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = new weekly;

            $image = $request->image;

            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $request->image->move('weeklyimage', $imagename);

            $data->image = $imagename;

            $data->foodname = $request->foodname;

            $data->price = $request->price;

            $data->description = $request->description;

            $data->time = $request->time;

            $data->save();

            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function search(Request $request)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $search = $request->search;
            $data = order::where('name', 'Like', '%' . $search . '%')
                ->orWhere('foodname', 'Like', '%' . $search . '%')
                ->orWhere('phone', 'Like', '%' . $search . '%')
                ->get();
            return view('admin.orders', compact('data'));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function viewtable()
    {

        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = table::all();
            return view("admin.admintable", compact("data"));
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function uploadtable(Request $request)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {

            $data = new table;

            $data->table_name = $request->name;

            // otomatis set "available" ke 1 saat admin menambahkan
            $data->is_available = 1; // 1 = available, 0 = not available

            $data->save();

            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }

    public function deletetable($id)
    {
        if (Auth::check() && Auth::user()->usertype == '1') {
            $data = table::find($id);
            $data->delete();
            return redirect()->back();
        } else {
            return redirect('/home')->with('error', 'Unauthorized access');
        }
    }
}
