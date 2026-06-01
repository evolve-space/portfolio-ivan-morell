<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index() {
        $logs = Log::latest()->paginate(10);
        return view('logs.index', compact('logs'));
    }

    public function store($contenido, $where) {
        Log::create([
            'contenido' => $contenido,
            'where' => $where
        ]);
    }

    public function destroy(Log $log) {
        $log->delete();
        return redirect()->route('logs.index');
    }
}
