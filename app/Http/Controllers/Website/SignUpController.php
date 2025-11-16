<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Mail\CustomerActivation;
use App\Models\Customer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use function React\Async\async;
use React\EventLoop\Loop;

class SignUpController extends Controller
{
    public function index(): View
    {
        return view('signup');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|max:255|unique:customers,phone',
            'password' => 'required|string|max:255|min:8',
        ],[
            'name.required' => 'Nama Harus Diisi',
            'email.required' => 'Email Harus Diisi',
            'phone.required' => 'Nomor Harus Diisi',
            'password.required' => 'Password Harus Diisi',
            'email.unique' => 'Email Telah Digunakan',
            'phone.unique' => 'Nomor Sudah Terdaftar'
        ]);

        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'is_active' => Customer::DEACTIVE,
        ]);

        Loop::addTimer(1, async(function () use ($customer) {
            Mail::to($customer->email)->send(new CustomerActivation($customer));
        }));

        return redirect()->route('customer.login')
            ->with('message', ['type' => 'success', 'message' => 'Email aktivasi telah terkirim, silakan periksa email Anda']);
    }

    public function active(Customer $customer): RedirectResponse
    {
        if ($customer->email_varified_at != null) {
            return redirect()->route('customer.login');
        }

        $customer->update([
            'is_active' => Customer::ACTIVE,
            'email_varified_at' => now(),
        ]);

        return redirect()->route('customer.login')
            ->with('message', ['type' => 'success', 'message' => 'Akun Anda sudah aktif, silakan login']);
    }
}
