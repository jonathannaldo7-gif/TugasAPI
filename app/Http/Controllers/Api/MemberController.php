<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // GET /api/members
    public function index()
    {
        $members = Member::all();

        return response()->json([
            'message' => 'Data members berhasil diambil',
            'data' => $members
        ], 200);
    }

    // POST /api/members
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:20'
        ]);

        $member = Member::create($validated);

        return response()->json([
            'message' => 'Member berhasil ditambahkan',
            'data' => $member
        ], 201);
    }

    // GET /api/members/{id}
    public function show($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'message' => 'Member tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail member',
            'data' => $member
        ], 200);
    }

    // PUT /api/members/{id}
    public function update(Request $request, $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'message' => 'Member tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $id,
            'phone' => 'required|string|max:20'
        ]);

        $member->update($validated);

        return response()->json([
            'message' => 'Member berhasil diupdate',
            'data' => $member
        ], 200);
    }

    // DELETE /api/members/{id}
    public function destroy($id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json([
                'message' => 'Member tidak ditemukan'
            ], 404);
        }

        $member->delete();

        return response()->json([
            'message' => 'Member berhasil dihapus'
        ], 200);
    }
}
