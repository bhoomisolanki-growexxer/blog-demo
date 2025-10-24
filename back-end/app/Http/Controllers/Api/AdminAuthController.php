<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Traits\ApiResponser;

/**
 * @OA\PathItem()
 * @OA\Tag(name="Admin Auth", description="Admin authentication endpoints")
 */
class AdminAuthController extends Controller
{
    use ApiResponser;

    /**
     * @OA\Post(
     *   path="/api/admin/register",
     *   tags={"Admin Auth"},
     *   summary="Register a new admin",
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"name","email","password"},
     *       @OA\Property(property="name", type="string"),
     *       @OA\Property(property="email", type="string", format="email"),
     *       @OA\Property(property="password", type="string", format="password")
     *     )
     *   ),
     *   @OA\Response(response=201, description="Successful registration"),
     *   @OA\Response(response=400, description="Bad request")
     * )
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $admin = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => 1,
        ]);

        $token = $admin->createToken('admin-token')->plainTextToken;
        
        return $this->success(['admin' => $admin, 'token' => $token], 'Users retrieved successfully.');
    }

    /**
     * @OA\Post(
     *   path="/api/admin/login",
     *   tags={"Admin Auth"},
     *   summary="Login an admin",
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"email","password"},
     *       @OA\Property(property="email", type="string", format="email"),
     *       @OA\Property(property="password", type="string")
     *     )
     *   ),
     *   @OA\Response(response=200, description="Successful login"),
     *   @OA\Response(response=401, description="Invalid credentials")
     * )
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = User::where('email', $request->email)
                    ->where('is_admin', 1)
                    ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $admin->createToken('admin_token')->plainTextToken;

        return $this->success(['admin' => $admin, 'token' => $token], 'Users retrieved successfully.');
    }

    /**
     * @OA\Post(
     *   path="/api/admin/logout",
     *   tags={"Admin Auth"},
     *   summary="Logout an admin",
     *   security={{"sanctum":{}}},
     *   @OA\Response(response=200, description="Successful logout")
     * )
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}