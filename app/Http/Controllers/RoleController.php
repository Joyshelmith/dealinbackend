<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function createRole(Request $request)
    {
        $this->authorize('create', Role::class);

        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name',
        ]);

        $role = new Role();
        $role->name = $validated['name'];
        try {
            $role->save();
            return response()->json(['message' => 'Role Saved Successfully.'], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'error'   => 'Failed to Save a Role.',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }

    public function readAllRoles()
    {
        try {
            $roles = Role::all();
            return response()->json($roles);
        } catch (\Exception $exception) {
            return response()->json([
                'error'   => 'Failed to fetch Roles.',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }

    public function readRole($id)
    {
        try {
            $role = Role::findOrFail($id);
            return response()->json($role);
        } catch (\Exception $exception) {
            return response()->json([
                'error'   => 'Failed to fetch the Role.',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }

    public function updateRole(Request $request, $id)
    {
        $this->authorize('update', Role::class);

        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name,' . $id,
        ]);

        $role = Role::findOrFail($id);
        $role->name = $validated['name'];
        try {
            $role->save();
            return response()->json(['message' => 'Role Updated Successfully.'], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'error'   => 'Failed to Update the Role.',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }

    public function deleteRole($id)
    {
        $this->authorize('delete', Role::class);

        try {
            $role = Role::findOrFail($id);
            $role->delete();
            return response('Role Deleted Successfully');
        } catch (\Exception $exception) {
            return response()->json([
                'error'   => 'Failed to Delete the Role.',
                'message' => $exception->getMessage(),
            ], 500);
        }
    }
}
