<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class accountController extends Controller
{
  public function addaccount(Request $request)
{
    // ✅ Validation
    $request->validate([
        'name'        => 'required|string|max:255',
        'cnic'        => 'required|string|max:20',
        'accountNo'   => 'required|string|max:30',
        'accountType' => 'required|string|max:50',
        'city'        => 'required|string|max:100',
        'address'     => 'required|string|max:255',
        'email'       => 'required|email|unique:accounts,email',
        'password'    => 'required|string|min:6',
        'balance'     => 'required|numeric',
        'source'      => 'nullable|string|max:255',
        'number'      => 'required|string|max:20',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // ✅ Gestion de l'image (optionnelle)
    $fileNameToStore = null;
    if ($request->hasFile('image')) {
        $fileNameWithExt = $request->file('image')->getClientOriginalName();
        $fileName = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
        $ext = $request->file('image')->getClientOriginalExtension();
        $fileNameToStore = $fileName . '_' . time() . '.' . $ext;

        $path = $request->file('image')->storeAs('public/slider_images', $fileNameToStore);
    }

    // ✅ Création du compte
    $account = new Account();
    $account->name        = $request->name;
    $account->cnic        = $request->cnic;
    $account->accountNo   = $request->accountNo;
    $account->accountType = $request->accountType;
    $account->city        = $request->city;
    $account->address     = $request->address;
    $account->email       = $request->email;
    $account->password    = bcrypt($request->password); // ⚠️ Sécurise le mot de passe
    $account->balance     = $request->balance;
    $account->source      = $request->source;
    $account->number      = $request->number;
    $account->image       = $fileNameToStore;

    $account->save();

     return back()->with('status', 'Votre compte a été créé avec succès ✅');
  
}

public function accounts() {
    $accounts = Account::get();
    return view('client.maaccounts')->with('accounts', $accounts);
}
public function accountsmindex () {
    $accounts =Account::get();
    return view('client.mindex')->with('accounts', $accounts);
}
public function destroy($id){
    $account = Account::findOrFail($id);
    Storage::delete("public/slider_images/$account->image");
    $account->delete();
    return redirect('/maaccounts')->with('status', 'Account deleted successfully!');
}

public function editaccount($id){
    $account = Account::findOrFail($id);
     return view('client.editaccount', compact('account'));
    
}

public function updateaccount($id, Request $request){
    $account = Account::find($id);

    $account->name        = $request->name;
    $account->cnic        = $request->cnic;
    $account->accountNo   = $request->accountNo;
    $account->accountType = $request->accountType;
    $account->city        = $request->city;
    $account->address     = $request->address;
    $account->email       = $request->email;
    $account->password    = bcrypt($request->password); // ⚠️ Sécurise le mot de passe
    $account->balance     = $request->balance;
    $account->source      = $request->source;
    $account->number      = $request->number;
   
    if($request->file('image')){
        $this->validate($request,[
            'image' => 'image|nullable'
        ]);
        $fileNameWithExt = $request->file('image')->getClientOriginalName();
        $fileName = pathinfo($fileNameWithExt, PATHINFO_FILENAME);
        $ext = $request->file('image')->getClientOriginalExtension();
        $fileNameToStore = $fileName."_".time().".".$ext;
        Storage::delete("public/slider_images/$account->image");
        $path = $request->file('image')->storeAs("public/slider_images",$fileNameToStore);
        $account->image = $fileNameToStore;
        $account->update();

        return back()->with('status', 'votre account a été editer avec succés ');
    }
}

}
