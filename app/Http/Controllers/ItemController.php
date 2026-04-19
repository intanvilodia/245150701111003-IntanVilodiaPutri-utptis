<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $path = storage_path('app/data/items.json');
        $items = json_decode(file_get_contents($path), true);

        return response()->json($items);
    }

    public function show($id)
    {
        $path = storage_path('app/data/items.json');
        $items = json_decode(file_get_contents($path), true);

        foreach ($items as $item) {
            if ($item['id'] == $id) {
                return response()->json($item);
            }
        }

        return response()->json([
            "message" => "Item dengan ID $id tidak ditemukan"
        ], 404);
    }

    public function store(Request $request)
    {
        $path = storage_path('app/data/items.json');
        $items = json_decode(file_get_contents($path), true);

        if (!$request->nama || !$request->harga) {
            return response()->json([
                "message" => "Nama dan harga wajib diisi"
            ], 400);
        }

        $newId = count($items) > 0 ? max(array_column($items, 'id')) + 1 : 1;

        $newItem = [
            "id" => $newId,
            "nama" => $request->nama,
            "harga" => $request->harga
        ];

        $items[] = $newItem;

        file_put_contents($path, json_encode($items, JSON_PRETTY_PRINT));

        return response()->json([
            "message" => "Item berhasil ditambahkan",
            "data" => $newItem
        ], 201);
    }

    public function update(Request $request, $id)
{
    $path = storage_path('app/data/items.json');
    $items = json_decode(file_get_contents($path), true);

    if (!$request->nama || !$request->harga) {
        return response()->json([
            "message" => "Nama dan harga wajib diisi"
        ], 400);
    }

    foreach ($items as $index => $item) {
        if ($item['id'] == $id) {

            $items[$index]['nama'] = $request->nama;
            $items[$index]['harga'] = $request->harga;

            file_put_contents($path, json_encode($items, JSON_PRETTY_PRINT));

            return response()->json([
                "message" => "Item berhasil diupdate",
                "data" => $items[$index]
            ]);
        }
    }

    return response()->json([
        "message" => "Item dengan ID $id tidak ditemukan"
        ], 404);
    }

    public function patch(Request $request, $id)
{
    $path = storage_path('app/data/items.json');
    $items = json_decode(file_get_contents($path), true);

    foreach ($items as $index => $item) {
        if ($item['id'] == $id) {

            // Update hanya field yang dikirim
            if ($request->has('nama')) {
                $items[$index]['nama'] = $request->nama;
            }

            if ($request->has('harga')) {
                $items[$index]['harga'] = $request->harga;
            }

            file_put_contents($path, json_encode($items, JSON_PRETTY_PRINT));

            return response()->json([
                "message" => "Item berhasil diupdate sebagian",
                "data" => $items[$index]
            ]);
        }
    }

    return response()->json([
        "message" => "Item dengan ID $id tidak ditemukan"
        ], 404);
    }

    public function destroy($id)
{
    $path = storage_path('app/data/items.json');
    $items = json_decode(file_get_contents($path), true);

    foreach ($items as $index => $item) {
        if ($item['id'] == $id) {

            // Hapus item
            array_splice($items, $index, 1);

            file_put_contents($path, json_encode($items, JSON_PRETTY_PRINT));

            return response()->json([
                "message" => "Item berhasil dihapus"
            ]);
        }
    }

    return response()->json([
        "message" => "Item dengan ID $id tidak ditemukan"
        ], 404);
    }
}