<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Klasifikasi;
use App\Models\PanduanPenggunaan;
use App\Models\User;
use App\Models\Profil;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */ public function index(): View
    {
        return view('dashboard.index');
    }
}
