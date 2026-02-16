<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Basin;
use Illuminate\Http\Request;

class BasinController extends Controller
{
    public function index(Request $request)
    {
        $showDeleted = (int)$request->query('show_deleted', 0);

        $qb = Basin::query();

        if (!$showDeleted) {
            $qb->where('is_deleted', 0);
        }

        return response()->json(
            $qb->orderBy('basin_name')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['is_deleted'] = 0;

        $row = Basin::create($data);

        return response()->json($row);
    }

    public function update(Request $request, $id)
    {
        $row = Basin::findOrFail($id);

        $data = $this->validated($request);

        $row->fill($data)->save();

        return response()->json($row);
    }

    public function destroy($id)
    {
        $row = Basin::findOrFail($id);

        $row->is_deleted = 1;
        $row->save();

        return response()->json(['ok' => true]);
    }

    public function restore($id)
    {
        $row = Basin::findOrFail($id);

        $row->is_deleted = 0;
        $row->save();

        return response()->json(['ok' => true]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'basin_name' => ['nullable', 'string', 'max:30'],
            'basin_state' => ['nullable', 'string', 'max:2'],
        ]);
    }
}
