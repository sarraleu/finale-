<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;


class ClientController extends Controller
{
    public function index()
    {
        // نفترض أن عندك حقل 'role' في clients: 'admin' أو 'client'
        $client = auth()->guard('sanctum')->user(); // إذا تستخدم Sanctum مع clients

        if ($client->role === 'admin') {
            return Client::with(['wilaya', 'secteurActivite'])->get(); // admin يشوف الجميع
        }

        return Client::with(['wilaya', 'secteurActivite'])
                     ->where('id', $client->id)
                     ->get(); // client يشوف فقط بياناته
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:clients,code',
            'raison' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8',
            'adresse' => 'nullable|string|max:255',
            'tel' => 'required|string|max:50',
            'fax' => 'nullable|string|max:50',
            'rc' => 'required|string|max:100',
            'nif' => 'required|string|max:100',
            'nis' => 'required|string|max:100',
            'art' => 'required|string|max:100',
            'wilaya_id' => 'required|exists:wilayas,id',
            'secteur_activite_id' => 'required|exists:secteur_activites,id',
        ], [
            'code.required' => 'كود الزبون إجباري',
            'code.unique' => 'كود الزبون موجود مسبقًا',
            'raison.required' => 'الاسم التجاري (raison sociale) إجباري',
            'email.required' => 'البريد الإلكتروني إجباري',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'tel.required' => 'رقم الهاتف إجباري',
            'rc.required' => 'رقم السجل التجاري (RC) إجباري',
            'nif.required' => 'رقم التعريف الجبائي (NIF) إجباري',
            'nis.required' => 'رقم الإحصاء (NIS) إجباري',
            'art.required' => 'رقم البطاقة الجبائية (ART) إجباري',
            'wilaya_id.required' => 'الولاية إجبارية',
            'wilaya_id.exists' => 'الولاية المختارة غير موجودة',
            'secteur_activite_id.required' => 'قطاع النشاط إجباري',
            'secteur_activite_id.exists' => 'قطاع النشاط المختار غير موجود',
        ]);
 $validated['password'] = Hash::make($validated['password']);
        return Client::create($validated);
    }

    public function show(Client $client)
    {
        return $client->load(['wilaya','secteurActivite']);
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:clients,code,' . $client->id,
            'raison' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'adresse' => 'nullable|string|max:255',
            'tel' => 'required|string|max:50',
            'fax' => 'nullable|string|max:50',
            'rc' => 'required|string|max:100',
            'nif' => 'required|string|max:100',
            'nis' => 'required|string|max:100',
            'art' => 'required|string|max:100',
            'wilaya_id' => 'required|exists:wilayas,id',
            'secteur_activite_id' => 'required|exists:secteur_activites,id',
         'bloque'              => 'nullable|boolean', // ✅ إضافة
            'valide'              => 'nullable|boolean',// ✅ إضافة
       
            ], [
            'code.required' => 'كود الزبون إجباري',
            'code.unique' => 'كود الزبون موجود مسبقًا',
            'raison.required' => 'الاسم التجاري (raison sociale) إجباري',
            'email.required' => 'البريد الإلكتروني إجباري',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'tel.required' => 'رقم الهاتف إجباري',
            'rc.required' => 'رقم السجل التجاري (RC) إجباري',
            'nif.required' => 'رقم التعريف الجبائي (NIF) إجباري',
            'nis.required' => 'رقم الإحصاء (NIS) إجباري',
            'art.required' => 'رقم البطاقة الجبائية (ART) إجباري',
            'wilaya_id.required' => 'الولاية إجبارية',
            'wilaya_id.exists' => 'الولاية المختارة غير موجودة',
            'secteur_activite_id.required' => 'قطاع النشاط إجباري',
            'secteur_activite_id.exists' => 'قطاع النشاط المختار غير موجود',
        ]);

        $client->update($validated);
        return $client;
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return response()->noContent();
    }

    public function showMe()
    {
        $client = auth()->guard('sanctum')->user();
        return $client->load(['wilaya','secteurActivite']);
    }
}
