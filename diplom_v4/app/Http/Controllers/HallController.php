<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HallController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:halls,name',
            'rows' => 'required|integer|min:1|max:20',
            'seats_per_row' => 'required|integer|min:1|max:20',
        ]);

        // Преобразование имени
        $validated['name'] = ucfirst(mb_strtolower($validated['name']));

        // Использование транзакции для целостности
        $hall = DB::transaction(function () use ($validated) {
            $hall = Hall::create($validated);

            // Создаем места
            for ($row = 1; $row <= $hall->rows; $row++) {
                for ($seat = 1; $seat <= $hall->seats_per_row; $seat++) {
                    $hall->seats()->create([
                        'row_number' => $row,
                        'seat_number' => $seat,
                        'type' => 'standart',
                    ]);
                }
            }

            // Создаем цену
            $hall->price()->create([
                'standart_price' => 350,
                'vip_price' => 450,
            ]);
            return $hall;
        });

        return response()->json($hall);
    }

    public function update(Request $request, Hall $hall)
    {
        $validated = $request->validate([
            'rows' => 'required|integer|min:1|max:20',
            'seats_per_row' => 'required|integer|min:1|max:20',
            'seats' => 'required|array',
        ]);
        // Обновляем параметры зала
        $hall->update([
            'rows' => $validated['rows'],
            'seats_per_row' => $validated['seats_per_row'],
        ]);

        // Обновляем места, удаляя старые
        $hall->seats()->delete();
        $hall->seats()->createMany($validated['seats']);

        return response()->json($hall->load('seats'));
    }

    public function destroy(Hall $hall)
    {
        // Можно добавить транзакцию, если есть связанные модели
        $hall->delete();

        return response()->json(['success' => true]);
    }
}