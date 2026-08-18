<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Payments\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with(['user', 'payable'])
            ->when($request->string('status')->value(), fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->cursorPaginate(25);

        return view('admin.payments.index', ['payments' => $payments]);
    }
}
