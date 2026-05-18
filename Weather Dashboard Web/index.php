<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1 class="text-center mt-5">Weather Dashboard</h1>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="cityInput" placeholder="Enter city name">
                    <button class="btn btn-primary" id="searchBtn">Search</button>
                </div>
                <button class="btn btn-secondary mb-3" id="currentLocationBtn">Use Current Location</button>
                <div id="weatherDisplay" class="mt-4" style="display: none;">
                    <div class="card">
                        <div class="card-body text-center">
                            <h5 class="card-title" id="cityName"></h5>
                            <img id="weatherIcon" src="" alt="Weather Icon" class="mb-3">
                            <p class="card-text" id="temperature"></p>
                            <p class="card-text" id="condition"></p>
                            <p class="card-text">Humidity: <span id="humidity"></span>%</p>
                            <p class="card-text">Wind Speed: <span id="windSpeed"></span> m/s</p>
                            <p class="card-text">Feels Like: <span id="feelsLike"></span>°C</p>
                            <p class="card-text" id="dateTime"></p>
                        </div>
                    </div>
                </div>
                <div id="forecastDisplay" class="mt-4" style="display: none;">
                    <h3>5-Day Forecast</h3>
                    <div id="forecastContainer" class="row"></div>
                </div>
                <div id="loading" class="text-center mt-4" style="display: none;">
                    <div class="spinner-border" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <div id="error" class="alert alert-danger mt-4" style="display: none;"></div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>