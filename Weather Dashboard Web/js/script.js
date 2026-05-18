$(document).ready(function () {
    $('#searchBtn').click(function () {
        var city = $('#cityInput').val().trim();
        if (city) {
            fetchWeather(city);
        }
    });

    $('#cityInput').keyup(function (event) {
        if (event.keyCode === 13) {
            var city = $(this).val().trim();
            if (city) {
                fetchWeather(city);
            }
        }
    });

    $('#currentLocationBtn').click(function () {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                var lat = position.coords.latitude;
                var lon = position.coords.longitude;
                fetchWeatherByCoords(lat, lon);
            }, function (error) {
                showError('Unable to retrieve your location.');
            });
        } else {
            showError('Geolocation is not supported by this browser.');
        }
    });

    function fetchWeather(city) {
        showLoading();
        $.get('weather.php?city=' + encodeURIComponent(city), function (data) {
            hideLoading();
            try {
                var weather = JSON.parse(data);
                if (weather.cod == 200) {
                    displayWeather(weather);
                    fetchForecast(city);
                } else {
                    showError(weather.message || 'City not found. Please try again.');
                }
            } catch (e) {
                showError('Error fetching weather data.');
            }
        }).fail(function () {
            hideLoading();
            showError('API request failed. Please check your connection.');
        });
    }

    function fetchWeatherByCoords(lat, lon) {
        showLoading();
        $.get('weather.php?lat=' + lat + '&lon=' + lon, function (data) {
            hideLoading();
            try {
                var weather = JSON.parse(data);
                if (weather.cod == 200) {
                    displayWeather(weather);
                    fetchForecastByCoords(lat, lon);
                } else {
                    showError(weather.message || 'Unable to fetch weather for your location.');
                }
            } catch (e) {
                showError('Error fetching weather data.');
            }
        }).fail(function () {
            hideLoading();
            showError('API request failed. Please check your connection.');
        });
    }

    function fetchForecast(city) {
        $.get('forecast.php?city=' + encodeURIComponent(city), function (data) {
            try {
                var forecast = JSON.parse(data);
                if (forecast.cod == '200') {
                    displayForecast(forecast);
                }
            } catch (e) {
                // Ignore forecast errors
            }
        });
    }

    function fetchForecastByCoords(lat, lon) {
        $.get('forecast.php?lat=' + lat + '&lon=' + lon, function (data) {
            try {
                var forecast = JSON.parse(data);
                if (forecast.cod == '200') {
                    displayForecast(forecast);
                }
            } catch (e) {
                // Ignore forecast errors
            }
        });
    }

    function displayWeather(weather) {
        $('#cityName').text(weather.name + ', ' + weather.sys.country);
        $('#temperature').html('<strong>' + Math.round(weather.main.temp) + '°C</strong>');
        $('#condition').text(weather.weather[0].description);
        $('#weatherIcon').attr('src', 'https://openweathermap.org/img/wn/' + weather.weather[0].icon + '@2x.png');
        $('#humidity').text(weather.main.humidity);
        $('#windSpeed').text(weather.wind.speed);
        $('#feelsLike').text(Math.round(weather.main.feels_like));
        $('#dateTime').text(new Date().toLocaleString());
        $('#weatherDisplay').show();
        $('#error').hide();
    }

    function displayForecast(forecast) {
        var container = $('#forecastContainer');
        container.empty();
        for (var i = 0; i < forecast.list.length; i += 8) { // Every 8th item is next day
            var day = forecast.list[i];
            var date = new Date(day.dt * 1000);
            var dayName = date.toLocaleDateString('en-US', { weekday: 'short' });
            var temp = Math.round(day.main.temp);
            var icon = day.weather[0].icon;
            var html = '<div class="col-md-2"><div class="card"><div class="card-body"><h6>' + dayName + '</h6><img src="https://openweathermap.org/img/wn/' + icon + '.png" alt=""><p>' + temp + '°C</p></div></div></div>';
            container.append(html);
        }
        $('#forecastDisplay').show();
    }

    function showLoading() {
        $('#loading').show();
        $('#weatherDisplay').hide();
        $('#forecastDisplay').hide();
        $('#error').hide();
    }

    function hideLoading() {
        $('#loading').hide();
    }

    function showError(message) {
        $('#error').text(message).show();
        $('#weatherDisplay').hide();
        $('#forecastDisplay').hide();
    }
});