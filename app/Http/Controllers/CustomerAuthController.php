<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    public function showRegister()
    {
        if (session('customer_id')) {
            return redirect()->route('account.orders');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:customers,phone',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required' => 'اكتب اسمك',
            'phone.required' => 'اكتب رقم الموبايل',
            'phone.unique' => 'الرقم ده مسجل قبل كده، جرب تدخل من صفحة الدخول',
            'password.required' => 'اكتب كلمة مرور',
            'password.min' => 'كلمة المرور لازم تكون ٦ حروف على الأقل',
            'password.confirmed' => 'كلمتا المرور مش زي بعض',
        ]);

        $customer = Customer::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
        ]);

        $request->session()->regenerate();
        $request->session()->put('customer_id', $customer->id);

        // ربط أي طلبات قديمة بنفس رقم الموبايل بالحساب
        Order::where('phone', $customer->phone)->whereNull('customer_id')
            ->update(['customer_id' => $customer->id]);

        return redirect()->intended(route('account.orders'))->with('success', 'اتعمل حسابك، أهلًا بيك في مُينو كاندل');
    }

    public function showLogin()
    {
        if (session('customer_id')) {
            return redirect()->route('account.orders');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:20',
            'password' => 'required|string',
        ], [
            'phone.required' => 'اكتب رقم الموبايل',
            'password.required' => 'اكتب كلمة المرور',
        ]);

        $customer = Customer::where('phone', $data['phone'])->first();

        if (! $customer || ! Hash::check($data['password'], $customer->password)) {
            return back()->withInput($request->only('phone'))
                ->with('error', 'رقم الموبايل أو كلمة المرور غلط');
        }

        $request->session()->regenerate();
        $request->session()->put('customer_id', $customer->id);

        Order::where('phone', $customer->phone)->whereNull('customer_id')
            ->update(['customer_id' => $customer->id]);

        return redirect()->intended(route('account.orders'))->with('success', 'أهلًا بيك تاني يا ' . $customer->name);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('customer_id');

        return redirect()->route('home')->with('success', 'سجلت الخروج');
    }
}
