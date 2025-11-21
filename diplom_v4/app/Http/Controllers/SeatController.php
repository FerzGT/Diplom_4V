<?php

namespace App\Http\Controllers;

use App\Http\Requests\SeatRequest;
use App\Models\Hall;
use App\Models\Seat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SeatController extends Controller
{
    /**
     * Получить все места.
     */
    public function index(): JsonResponse
    {
        return response()->json(Seat::all());
    }

    /**
     * Показать конкретное место.
     */
    public function show($id): JsonResponse
    {
        $seat = Seat::findOrFail($id);
        return response()->json($seat);
    }

    /**
     * Создать новое место.
     */
    public function store(SeatRequest $request): JsonResponse
    {
        $seat = Seat::create($request->validated());
        return response()->json($seat, Response::HTTP_CREATED);
    }

    /**
     * Обновить место.
     */
    public function update(SeatRequest $request, Seat $seat): JsonResponse
    {
        $seat->fill($request->validated());
        $seat->save();
        return response()->json($seat);
    }

    /**
     * Удалить место.
     */
    public function destroy(Seat $seat): Response
    {
        $seat->delete();
        return response(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Инициализация всех мест зала.
     * (Переименовал метод из create() в generateSeats() для ясности)
     */
    public function generateSeats(Request $request, $hallId): JsonResponse
    {
        $hall = Hall::findOrFail($hallId);
        $rows = $hall->rows;
        $cols = $hall->cols;

        $totalSeats = $rows * $cols;

        // Создаем места, если их еще нет
        for ($i = 1; $i <= $totalSeats; $i++) {
            Seat::create([
                'hall_id' => $hall->id,
                'number' => $i,
                'type_seat' => 'standart',
            ]);
        }

        return response()->json(['message' => 'Seats generated successfully']);
    }

    /**
     * Обновление мест в зале (замена всех сидений).
     */
    public function updateSeats(Request $request, $hallId)
    {
        $hall = Hall::findOrFail($hallId);
        $newSeats = $request->json()->all();

        // Удаляем старые места
        Seat::where('hall_id', $hall->id)->delete();

        // Создаем новые места
        foreach ($newSeats as $newSeat) {
            // здесь можно добавить проверку свойств $newSeat
            Seat::create($newSeat);
        }

        return response()->json(Seat::where('hall_id', $hall->id)->get());
    }
}
