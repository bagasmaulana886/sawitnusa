<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EstateController extends Controller
{
    private const WEIGHTS = [24.2, 22.8, 19.4, 21, 22, 23];

    public function register(Request $request)
    {
        $request->merge(['email' => strtolower($request->input('email', ''))]);
        $data = $request->validate([
            'name' => 'required|string|max:70',
            'email' => 'required|email|max:200|unique:users',
            'password' => 'required|string|min:10|max:72|confirmed',
            'estate' => 'nullable|required_without:invite|string|max:80',
            'invite' => 'nullable|string|max:64',
        ]);
        $user = DB::transaction(function () use ($data) {
            $user = User::create(collect($data)->only(['name','email','password'])->all());
            if (!empty($data['invite'])) {
                $estate = DB::table('estates')->where('invite', $data['invite'])->lockForUpdate()->first();
                if (!$estate) {
                    throw ValidationException::withMessages(['invite' => 'Kode undangan tidak valid.']);
                }
                $user->estate_id = $estate->id;
            } else {
                $user->estate_id = DB::table('estates')->insertGetId([
                    'name' => $data['estate'], 'owner_id' => $user->id, 'invite' => Str::random(24),
                ]);
                foreach (['Periksa kematangan buah', 'Koordinasikan pengangkutan', 'Verifikasi hasil timbang'] as $title) {
                    DB::table('duties')->insert(['estate_id' => $user->estate_id, 'title' => $title]);
                }
            }
            $user->save();
            return $user;
        });
        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $data['email'] = strtolower($data['email']);
        if (!Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function home(Request $request)
    {
        $user = $request->user();
        $estate = DB::table('estates')->find($user->estate_id);
        $members = DB::table('users')->where('estate_id', $estate->id)->pluck('name');
        $rows = DB::table('harvests')->where('estate_id', $estate->id)->orderByDesc('id')->get()
            ->map(function ($row) {
                $row->block = (int) $row->block;
                $row->truck = (int) $row->truck;
                $row->id = (string) $row->id;
                $row->date = substr($row->created_at, 0, 10);
                return $row;
            });
        $tasks = DB::table('duties')->where('estate_id', $estate->id)->orderBy('id')->get();
        return response()->view('estate', compact('user','estate','members','rows','tasks'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function record(Request $request)
    {
        $data = $request->validate([
            'submission' => 'required|uuid',
            'block' => ['required','integer',Rule::in(array_keys(self::WEIGHTS))],
            'truck' => 'required|integer|between:0,2',
            'tph' => 'required|integer|between:1,99',
            'ripe' => 'required|integer|between:1,9999',
            'loose' => 'required|integer|between:0,9999',
            'raw' => 'required|integer|between:0,9999',
        ]);
        $data['kg'] = round($data['ripe'] * self::WEIGHTS[$data['block']]);
        $data['user_id'] = $request->user()->id;
        $data['estate_id'] = $request->user()->estate_id;
        $data['created_at'] = now('Asia/Jakarta')->toDateTimeString();
        DB::table('harvests')->insertOrIgnore($data);
        $id = DB::table('harvests')->where('submission', $data['submission'])
            ->where('user_id', $data['user_id'])->value('id');
        abort_unless($id, 409);
        return redirect('/#ticket/'.$id);
    }

    public function task(Request $request)
    {
        $data = $request->validate(['title' => 'required|string|max:100']);
        DB::table('duties')->insert($data + ['estate_id' => $request->user()->estate_id]);
        return redirect('/#tasks');
    }

    public function toggle(Request $request, int $id)
    {
        $data = $request->validate(['done' => 'required|boolean']);
        $query = DB::table('duties')->where('estate_id', $request->user()->estate_id)->where('id', $id);
        abort_unless($query->exists(), 404);
        $query->update(['done' => (bool) $data['done']]);
        return response()->noContent();
    }

    public function renew(Request $request)
    {
        $user = $request->user();
        abort_unless(DB::table('estates')->where('owner_id', $user->id)->where('id', $user->estate_id)
            ->update(['invite' => Str::random(24)]), 403);
        return redirect('/#profile');
    }
}