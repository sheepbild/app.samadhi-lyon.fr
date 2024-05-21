<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function family()
    {
        $route = 'dashboard.family';
        session()->put('current_route', $route);
        return view($route);
    }

    public function history()
    {
        $route = 'dashboard.history';
        session()->put('current_route', $route);
        return view($route);
    }

    public function account()
    {
        $route = 'dashboard.account';
        session()->put('current_route', $route);
        return view($route);
    }

    public function account_update()
    {
        if($user = auth()->user()) {
            $attributes = request()->validate([
                'photo' => [
                    'nullable',
                    'file',
                    'mimes:jpg,jpeg,gif,png',
                ],
                'description' => [
                    'string',
                    'required'
                ],
                'first_name' => [
                    'string',
                    'required'
                ],
                'last_name' => [
                    'string',
                    'required'
                ],
                'tel' => [
                    'string',
                    'required'
                ],
                'email' => [
                    'string',
                    'required'
                ],
                'website' => [
                    'string',
                    'required'
                ],
                'birth_date' => [
                    'string',
                    'nullable'
                ],
                'sexe' => [
                    'string',
                    'required'
                ],
                'street' => [
                    'string',
                    'required'
                ],
                'zip_code' => [
                    'string',
                    'required'
                ],
                'city' => [
                    'string',
                    'required'
                ],
                'country' => [
                    'string',
                    'required'
                ],
                'group' => [
                    'string',
                    'required'
                ]
            ]);

            dd(request()->all());

            if(request()->photo) {
                $fichier = time() .'_'. request()->photo->getClientOriginalName();
                $chemin = request()->file('photo')->storeAs('', $fichier, 'public');

                $user->update([
                    'avatar_url' => $fichier
                ]);
            }

            $user->update([
                'description' => $attributes['description'],
                'first_name' => $attributes['first_name'],
                'last_name' => $attributes['last_name'],
                'tel' => $attributes['tel'],
                'email' => $attributes['email'],
                'website' => $attributes['website'],
                'birth_date' => $attributes['birth_date'],
                'sexe' => $attributes['sexe'],
                'street' => $attributes['street'],
                'zip_code' => $attributes['zip_code'],
                'city' => $attributes['city'],
                'country' => $attributes['country'],
                'group' => $attributes['group'],
            ]);

            DB::table('etablissements')->where('mission_id', $mission->id)->delete();
            if(!is_null($etablissements = request()->input('etablissements'))) {
                foreach($etablissements as $etablissement) {
                    DB::table('etablissements')->insert([
                        'title' => $etablissement,
                        'mission_id' => $mission->id
                    ]);
                }
            }

            DB::table('gestionnaire_mission')->where('mission_id', $mission->id)->delete();
            if(!is_null($gestionnaires = request()->input('gestionnaires'))) {
                foreach($gestionnaires as $gestionnaire) {
                    DB::table('gestionnaire_mission')->insert([
                        'gestionnaire_id' => $gestionnaire,
                        'mission_id' => $mission->id
                    ]);
                }
            }

            DB::table('freelance_mission')->where('mission_id', $mission->id)->delete();
            if(!is_null($freelances = request()->input('freelances'))) {
                foreach($freelances as $freelance) {
                    DB::table('freelance_mission')->insert([
                        'freelance_id' => $freelance,
                        'mission_id' => $mission->id
                    ]);
                }
            }

            DB::table('consultant_mission')->where('mission_id', $mission->id)->delete();
            if(!is_null($consultants = request()->input('consultants'))) {
                foreach($consultants as $consultant) {
                    DB::table('consultant_mission')->insert([
                        'consultant_id' => $consultant,
                        'mission_id' => $mission->id
                    ]);
                }
            }

            activity()
                ->causedBy(\Auth::user())
                ->withProperties(['utilisateur'=> auth()->user()->name, 'mission M-' => $attributes['numero']])
                ->log("Utilisateur ". auth()->user()->name ." - Mise à jour de la mission ". $attributes['numero']);

            return redirect('/missions/'. $mission->id)->with([
                'success' => 'Mission mise à jour avec succès'
            ]);
        } else {
            return redirect()->back()->with([
                'error' => 'Accès non autorisé'
            ]);
        }
    }

    public function orders()
    {
        $route = 'dashboard.orders';
        session()->put('current_route', $route);
        return view($route);
    }
}
