<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; # для получения данных постов

class APIController extends Controller
{
    public function getPosts(){
        $posts = Post::with(['user'])->paginate(2); # переменная-объект, хранящая данные всех постов вместе с данными о пользователях, paginate - это выгрузка части постов (сколько постов на страницу)
        return response()->json($posts); // ответ с постами в формате json
    }
}
