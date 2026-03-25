<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use App\Events\ChatMessageSent;
use App\Mail\PasswordResetCode;
use App\Models\User;
use App\Models\PasswordReset;

/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

Route::post('/register', function (Request $request) {

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:4',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    $user->assignRole('user');

    return response()->json([
        'message' => 'Usuario creado',
        'user' => $user->load('roles')
    ]);
});


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::post('/login', function (Request $request) {

    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['Credenciales incorrectas'],
        ]);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $user
    ]);
});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    if ($request->user() && $request->user()->currentAccessToken()) {
        $request->user()->currentAccessToken()->delete();
    }

    return response()->json([
        'status' => 'logged_out'
    ]);
})->middleware('auth:sanctum');


/*
|--------------------------------------------------------------------------
| PASSWORD RECOVERY
|--------------------------------------------------------------------------
*/

Route::post('/forgot-password', function (Request $request) {
    $request->validate([
        'email' => 'required|email|exists:users,email',
    ]);

    $user = User::where('email', $request->email)->first();

    $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    PasswordReset::create([
        'user_id' => $user->id,
        'code' => $code,
        'expires_at' => now()->addMinutes(10),
    ]);

    Mail::to($user->email)->send(new PasswordResetCode($code, $user->name));

    return response()->json([
        'message' => 'Código enviado al correo',
    ]);
});

Route::post('/verify-code', function (Request $request) {
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'code' => 'required|string|size:6',
    ]);

    $user = User::where('email', $request->email)->first();

    $reset = PasswordReset::where('user_id', $user->id)
        ->where('code', $request->code)
        ->latest()
        ->first();

    if (!$reset || !$reset->isValid()) {
        return response()->json([
            'message' => 'Código inválido o expirado',
        ], 401);
    }

    return response()->json([
        'message' => 'Código verificado',
        'reset_token' => base64_encode($reset->id),
    ]);
});

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'reset_token' => 'required|string',
        'password' => 'required|min:4',
    ]);

    try {
        $resetId = base64_decode($request->reset_token);
    } catch (\Exception $e) {
        return response()->json(['message' => 'Token inválido'], 401);
    }

    $user = User::where('email', $request->email)->first();

    $reset = PasswordReset::find($resetId);

    if (!$reset || $reset->user_id !== $user->id || !$reset->isValid()) {
        return response()->json(['message' => 'Token expirado'], 401);
    }

    $user->update(['password' => Hash::make($request->password)]);
    $reset->update(['used' => true]);

    return response()->json([
        'message' => 'Contraseña actualizada',
    ]);
});


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth:sanctum',
    'check.session',
    'ensure.user',
    'rate.limit',
])->group(function () {

    Route::get('/me', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
            'roles' => $request->user()->getRoleNames(),
            'authenticated_at' => now(),
        ]);
    });

    Route::post('/chat/send', function (Request $request) {
        $request->validate([
            'message' => 'required|string',
            'from' => 'required|string',
        ]);

        event(new ChatMessageSent(
            $request->message,
            $request->from
        ));

        return response()->json([
            'status' => 'ok',
            'timestamp' => now(),
        ]);
    });

    // ADMIN-only routes
    Route::middleware('check.role:admin')->group(function () {

        Route::post('/admin/assign-role', function (Request $request) {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'role' => 'required|string|in:user,admin',
            ]);

            $user = User::findOrFail($request->user_id);
            $user->syncRoles([$request->role]);

            return response()->json([
                'message' => 'Role asignado',
                'user' => $user->load('roles')
            ]);
        });

        Route::get('/admin/users', function (Request $request) {
            $users = User::with('roles')
                ->paginate(15);

            return response()->json($users);
        });

        Route::delete('/admin/users/{id}', function (Request $request, $id) {
            $user = User::findOrFail($id);

            if ($user->id === $request->user()->id) {
                return response()->json([
                    'message' => 'No puedes eliminar tu propio usuario'
                ], 422);
            }

            $user->delete();

            return response()->json([
                'message' => 'Usuario eliminado'
            ]);
        });
    });
});
