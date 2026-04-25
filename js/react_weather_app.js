const { useState, useEffect } = React;

const WeatherDisplay = () => {
    const [weatherData, setWeatherData] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        fetch('api/get_weather.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                // The API returns separate arrays for each data type.
                // We need to restructure it into an array of objects for easier rendering.
                const restructuredData = data.date.map((date, index) => ({
                    date: date,
                    maxTemp: data.maxTemp[index],
                    minTemp: data.minTemp[index],
                    dryBulb: data.dryBulb[index],
                    wetBulb: data.wetBulb[index],
                    rain: data.rain[index],
                    windSpeed: data.windSpeed[index],
                    windDirection: data.windDirection[index],
                    depression: data.depression[index],
                }));
                setWeatherData(restructuredData);
                setLoading(false);
            })
            .catch(error => {
                setError(error.message);
                setLoading(false);
            });
    }, []); // Empty dependency array means this effect runs once on mount

    if (loading) {
        return <div class="d-flex justify-content-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>;
    }

    if (error) {
        return <div className="alert alert-danger">Error: {error}</div>;
    }

    return (
        <div>
            <h1 className="mb-4">Weather Data</h1>
            <p>Displaying weather data for the last 7 days from <code>api/get_weather.php</code>.</p>
            <div className="table-responsive">
                <table className="table table-striped table-hover">
                    <thead className="table-dark">
                        <tr>
                            <th>Date</th>
                            <th>Max Temp (°C)</th>
                            <th>Min Temp (°C)</th>
                            <th>Dry Bulb (°C)</th>
                            <th>Wet Bulb (°C)</th>
                            <th>Rainfall (mm)</th>
                            <th>Wind Speed (km/h)</th>
                            <th>Wind Direction</th>
                            <th>Depression</th>
                        </tr>
                    </thead>
                    <tbody>
                        {weatherData.map((day, index) => (
                            <tr key={index}>
                                <td>{day.date}</td>
                                <td>{day.maxTemp}</td>
                                <td>{day.minTemp}</td>
                                <td>{day.dryBulb}</td>
                                <td>{day.wetBulb}</td>
                                <td>{day.rain}</td>
                                <td>{day.windSpeed}</td>
                                <td>{day.windDirection}</td>
                                <td>{day.depression.toFixed(2)}</td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
};

const container = document.getElementById('root');
const root = ReactDOM.createRoot(container);
root.render(<WeatherDisplay />);