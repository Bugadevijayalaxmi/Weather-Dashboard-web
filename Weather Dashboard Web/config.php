<?php
// Set your OpenWeatherMap API key here or use the environment variable OPENWEATHER_API_KEY.
$apiKey = getenv('OPENWEATHER_API_KEY') ?: 'YOUR_API_KEY_HERE';
if ($apiKey === 'YOUR_API_KEY_HERE') {
    $apiKey = false;
}
