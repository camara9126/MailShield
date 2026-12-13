<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class TesterController extends Controller
{
    public function toggleStatus(User $user)
    {
        if ($user->role !== 'client') {
            abort(404);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()
            ->back()
            ->with('success', 'Le statut du testeur a été modifié.');
    }
}
