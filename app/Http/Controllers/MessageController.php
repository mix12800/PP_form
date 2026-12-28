<?php

namespace App\Http\Controllers;

use App\Models\message;
use App\Http\Requests\StoremessageRequest;
use App\Http\Requests\UpdatemessageRequest;

class MessageController extends Controller
{

    public function submit(StoremessageRequest $request)
    {
        // Создание заявки
        $message = new message();
        $message->name = $request->name;
        $message->phone = $request->phone;
        $message->email = $request->email;
        $text = 'Ваша заявка успешно отправлена';

        // Проверка поля success
        if ($request->success == 'SUCCESS') {
            $message->discount = '20%';
            $text = 'Ваша заявка успешно отправлена и скидка 20% ваша!';
        } else if ($request->success != '') {
            // Ответ если промокод неверный
            return response()->json(['success' => false, 'message' => 'Не верный промокод'], 422);
        }
        $message->save();
        return response()->json(['success' => true, 'message' => $text]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoremessageRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(message $message)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(message $message)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatemessageRequest $request, message $message)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(message $message)
    {
        //
    }
}
