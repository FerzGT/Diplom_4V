<?php

namespace App\Http\Controllers;

use App\Models\Screening;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ScreeningController extends Controller
{
    public function update(Request $request)
{
    $request->validate([
        'hall_ids' => 'required|array',
        'hall_ids.*' => 'required|exists:halls,id',
        'screenings' => 'nullable|array',
        'screenings.*.hall_id' => 'required|exists:halls,id',
        'screenings.*.movie_id' => 'required|exists:movies,id',
        'screenings.*.start_time' => 'required|date_format:H:i',
        'screenings.*.end_time' => 'required|date_format:H:i',
    ]);

    // Удаляем все старые сеансы для указанных залов
    Screening::whereIn('hall_id', $request->hall_ids)->delete();

    // Создаем новые сеансы
    $created = [];
    foreach ($request->screenings ?? [] as $data) {
        // Создаем каждый сеанс, убедившись, что start_time и end_time имеют правильный формат и дату
        $startTime = $data['start_time'];
        $endTime = $data['end_time'];

        $date = Carbon::today()->toDateString(); // 'Y-m-d'

        // Используем Carbon для установки времени
        $startDateTime = Carbon::parse($date)->setTimeFromTimeString($startTime);
        $endDateTime = Carbon::parse($date)->setTimeFromTimeString($endTime);


        $screening = Screening::create([
            'hall_id' => $data['hall_id'],
            'movie_id' => $data['movie_id'],
            'start_time' => $startDateTime,
            'end_time' => $endDateTime,
        ]);
        $created[] = [
            'id' => $screening->id,
            'hall_id' => $screening->hall_id,
            'movie_id' => $screening->movie_id,
            'start_time' => $screening->start_time,
            'end_time' => $screening->end_time,
        ];
    }

    return response()->json($created);
}
    // Инфо зала и цены, остальное загружается через hall.js
    public function showHall(Screening $screening)
    {
        $movie = $screening->movie;
        $hall = $screening->hall;

        return view('client.hall', compact('screening','movie', 'hall'));
    }

public function getScreeningData(Screening $screening)
{
    // Получаем текущее время
    $currentTime = now();

    // Проверяем, прошел ли сеанс
if ($screening->start_time->lt($currentTime)) {
    return response()->json(['error' => 'Сеанс уже прошел'], 403);
}

    $screening->load(['hall.seats', 'tickets']);

    return response()->json([
        'hall' => $screening->hall,
        'booked_seats' => $screening->tickets->pluck('seat_id'),
    ]);
}

}