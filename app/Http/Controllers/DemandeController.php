<?php
namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\Demande;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        $demandes = Demande::with('employee')->orderBy('created_at', 'desc')->get();
        return view('demandes.list_demande', compact('demandes'));
    }
    
    public function search(Request $request)
    {
        $demandes=collect();
       $query = $request->input('query');
        $users = User::where('name', 'like', "%{$query}%")->pluck('id');
        $demandes = Demande::whereIn('user_id', $users)->with('employee')->paginate(10);
    
        return view('demandes.search', compact('demandes'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('demandes.add_demande');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge(['user_id' => Auth::user()->id]);

        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'statut' => 'string',
            'raison' => 'nullable|string',
            'date_approbation' => 'nullable|date',
            'remplacant' => 'nullable|string',
            'pieces_jointes' => 'nullable|string',
        ]);

        Demande::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Demande created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($demande)
    {   
        $Demande=Demande::findOrFail($demande);
        return view('demandes.details', compact('demande'));
    }


    public function edit($demande)
    {
        return view('demandes.edit', compact('demande'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$demande)
    {
         
        $Demande =Demande::findOrFail($demande);
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'statut' => 'string',
            'raison' => 'nullable|string',
            'date_approbation' => 'nullable|date',
            'remplacant' => 'nullable|string',
            'pieces_jointes' => 'nullable|string',
        ]);

        $Demande->update($request->all());

        return redirect()->route('dashboard')->with('success', 'Demande updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($demande)
    {   $Demande =Demande::findOrFail($demande);
        $Demande->delete();
        return redirect()->route('demande.index')->with('success', 'Demande deleted successfully.');
    }
    public function accept($demande)
    {
        $demande = Demande::findOrFail($demande);
        $id=$demande->user_id;
        $user=User::findOrFail($id);
        $demande->statut = 'Acceptée';
        $days=Carbon::parse($demande->date_fin)->diffInDays(Carbon::parse($demande->date_debut));
        $user->solde-=$days;
        $demande->date_approbation=Carbon::now();
        $user->save();
        $demande->save();
    
        return redirect()->back()->with('success', 'Demande accepted successfully.');
    }
    
    public function reject($demande)
    {
        $demande = Demande::findOrFail($demande);
        $demande->statut = 'Refusée';
        $demande->save();
    
        return redirect()->back()->with('success', 'Demande rejected successfully.');
    }
}
