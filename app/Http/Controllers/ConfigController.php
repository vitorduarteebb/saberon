<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ConfigController extends Controller
{
    public function getAparencia()
    {
        $row = DB::table('app_settings')->where('key','aparencia')->first();
        $value = $row ? json_decode($row->value, true) : null;
        return response()->json(['success'=>true,'data'=>$value]);
    }

    public function saveAparencia(Request $request)
    {
        $data = $request->validate([
            'tema' => 'required|in:escuro,claro',
            'cor_primaria' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'cor_secundaria' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'cor_destaque' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'nome_empresa' => 'nullable|string|max:255',
            'slogan' => 'nullable|string|max:255',
        ]);

        DB::table('app_settings')->updateOrInsert(
            ['key' => 'aparencia'],
            ['value' => json_encode($data), 'updated_at' => now(), 'created_at' => now()]
        );

        return response()->json(['success'=>true]);
    }

    public function uploadLogo(Request $request)
    {
        $request->validate(['logo' => 'required|image|mimes:png,jpg,jpeg,svg|max:2048']);
        $path = $request->file('logo')->store('uploads/branding', 'public');

        $row = DB::table('app_settings')->where('key','aparencia')->first();
        $value = $row ? json_decode($row->value, true) : [];
        $value['logo_url'] = '/storage/' . $path;
        DB::table('app_settings')->updateOrInsert(
            ['key' => 'aparencia'],
            ['value' => json_encode($value), 'updated_at' => now(), 'created_at' => now()]
        );

        return response()->json(['success'=>true,'url'=>'/storage/'.$path]);
    }

    public function removeLogo()
    {
        $row = DB::table('app_settings')->where('key','aparencia')->first();
        if ($row) {
            $value = json_decode($row->value, true) ?: [];
            if (!empty($value['logo_url'])) {
                $file = public_path($value['logo_url']);
                if (file_exists($file)) { @unlink($file); }
                unset($value['logo_url']);
                DB::table('app_settings')->where('key','aparencia')->update(['value'=>json_encode($value),'updated_at'=>now()]);
            }
        }
        return response()->json(['success'=>true]);
    }
}


