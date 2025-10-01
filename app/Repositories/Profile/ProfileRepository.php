<?php

namespace App\Repositories\Profile;

use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileRepository implements ProfileRepositoryInterface
{
    public function profileUser()
    {
        $user = auth()->user()->load(['client']);

        // dd($user);

        return view('pages.user.profile', compact('user'));
    }

    public function updatePassword($request, $data, $id)
    {
        $user = User::where('id', $id)->firstOrFail();

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        // Auth::login($user, !!$user->getRememberToken());

        Auth::logout();

        return redirect()->route('login')->with('sukses','Password changed, Please login again');
        // return redirect()->route('logout');
    }

    public function avatarUpdate($request, $data)
    {
        $user = Auth::user();

         // Get the old image
         if($request->photo_url) {
            Storage::disk('public')->delete($request->oldImage);
            $thumbs = $request->file('photo_url')->store('assets/profile-user','public');
        } elseif($user->photo_url) {
            $thumbs = $user->photo_url;
        } else {
            $thumbs = null;
        }

        $input = array_merge($data, $request->except('roles','permissions'), [
            'photo_url' => $thumbs
        ]);

        DB::transaction(function() use ($request, $input, $user) {
            // Updata User
            $user->fill($input);

            $user->save();

        });

        return redirect()->back()->with('sukses','Avatar Berhasil Diupdate');
    }
}

?>
