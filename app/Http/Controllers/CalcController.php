<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalcController extends Controller
{
    public function Calculate(Request $request)
    {
        $request->validate([
            'num1' => "required|integer",
            'num2' => "required|integer",
            'op' => "required"
        ]);

        $num1 = $request->num1;
        $num2 = $request->num2;
        if ($request->op == 'plus') {
            $result = $num1 + $num2;
            return redirect('/')->with('result', $result)->withInput();
        } else if ($request->op == 'minus') {
            $result = $num1 - $num2;
            return redirect('/')->with('result', $result)->withInput();
        } else if ($request->op == 'into') {
            $result = $num1 * $num2;
            return redirect('/')->with('result', $result)->withInput();
        } else if ($request->op == 'divide') {
            $result = $num1 / $num2;
            return redirect('/')->with('result', $result)->withInput();
        }
    }
}
