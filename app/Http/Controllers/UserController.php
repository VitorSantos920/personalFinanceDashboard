<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request)
    {  
        $itemsPerPage = $request->query('itemsPerPage', 10);

        return response()->json(User::simplePaginate($itemsPerPage));
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        $createdUser = User::create($validated);

        return response()->json($createdUser, 201);
    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->noContent(404);
        }

        $user->delete();

        return response()->json(['status' => true, 'message' => 'User deleted successfully', 'data' => $user], 200);
    }
}
