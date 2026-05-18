# Weather Dashboard Web Application

A responsive single-page weather dashboard application built with HTML, CSS, JavaScript, and PHP.

## Features

- Search weather by city name
- Display real-time weather information including temperature, condition, humidity, wind speed, feels like temperature, and current date/time
- Weather icons from OpenWeatherMap
- Current location weather detection
- 5-day weather forecast
- Auto search on Enter key press
- Responsive design using Bootstrap 5
- Error handling and loading states

## Tech Stack

- **Frontend:** HTML, CSS, JavaScript, Bootstrap 5, jQuery
- **Backend:** PHP (Core PHP)
- **API:** OpenWeatherMap API

## Setup Instructions

1. **Clone or Download** the project files to your local machine.

2. **Get an OpenWeatherMap API Key:**
   - Go to [OpenWeatherMap](https://openweathermap.org/api)
   - Sign up for a free account
   - Generate an API key from your dashboard

3. **Configure API Key:**
   - Set the environment variable `OPENWEATHER_API_KEY` to your API key.
   - On Windows, you can set it in Command Prompt: `set OPENWEATHER_API_KEY=your_api_key_here`
   - Or, open `config.php` and replace `YOUR_API_KEY_HERE` with your actual API key.

4. **Run the Application:**
   - You need a PHP server to run this application.
   - If you have PHP installed, navigate to the project directory and run:
     ```
     php -S localhost:8000
     ```
   - Open your browser and go to `http://localhost:8000`
   - Alternatively, use XAMPP, WAMP, or any other local server setup.

## Usage

- Enter a city name in the search box and click "Search" or press Enter.
- Click "Use Current Location" to get weather for your current location (requires location permission).
- View current weather and 5-day forecast.

## File Structure

```
Weather Dashboard Web/
├── index.php          # Main HTML page
├── css/
│   └── style.css      # Custom styles
├── js/
│   └── script.js      # JavaScript functionality
├── weather.php        # PHP script for current weather API
├── forecast.php       # PHP script for forecast API
└── README.md          # This file
```

## API Integration

The application uses OpenWeatherMap API for weather data:
- Current weather: `https://api.openweathermap.org/data/2.5/weather`
- 5-day forecast: `https://api.openweathermap.org/data/2.5/forecast`

## Error Handling

- Invalid city names show an error message
- API failures are handled gracefully
- Loading spinner is shown during API requests

## Mobile Responsiveness

The application is fully responsive and works on all device sizes thanks to Bootstrap 5.

## License

This project is for educational purposes.