<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Demande;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;

class HomeController extends Controller
{
    public function redirect()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        switch ($user->usertype) {
            case '0':
                return $this->handleRegularUser($user);
            case '1':
                return $this->handleAdminUser();

            default:
                return redirect()->route('dashboard')->with('success', 'Imported successfully.');;
        }
    }

    protected function handleRegularUser($user)
    {
        $demandes = Demande::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        return view('user.home', compact('demandes'));
    }

    protected function handleAdminUser()
    {
       /* $Demandes = Demande::all();
        $users = User::count();
        $demandes = Demande::count();
        $vacances = Demande::where('raison', 'Vacances')->count();
        $maladies = Demande::where('raison', 'Maladie')->count();
        $obligations = Demande::where('raison', 'Obligations familiales')->count();
        $autres= $demandes - $vacances- $maladies- $obligations;
        $derDemandes = Demande::orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        return view('admin.home', compact('Demandes', 'users', 'demandes', 'vacances', 'maladies', 'obligations', 'autres', 'derDemandes'));*/
        // return view('admin.home'); // Replace with your admin dashboard view
        return redirect()->route('demande.index'); // Redirect to the admin dashboard route
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        Excel::import(new UsersImport, $request->file('file'));

        return redirect('/')->with('success', 'File Imported Successfully!');
    }
    public function importer(){
        return view('import');
    }
}
