<?php
Flight::route('GET /api',fn()=>Flight::json(['message'=>'NutriTrack API','google_client_id'=>Flight::get('google')]));
Flight::route('POST /api/auth/register',fn()=>Flight::json(Flight::get('auth')->register(body()),201));
Flight::route('POST /api/auth/login',fn()=>Flight::json(Flight::get('auth')->login(body())));
Flight::route('POST /api/auth/google',fn()=>Flight::json(Flight::get('auth')->google(body())));
