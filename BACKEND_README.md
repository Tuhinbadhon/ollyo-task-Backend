# Device Sandbox Simulator - Backend API

Laravel backend API for the Device Sandbox Simulator application.

## Features

-   RESTful API for managing devices (Light and Fan)
-   Preset management for saving and loading device configurations
-   CORS enabled for frontend integration
-   JSON-based data storage for flexible device settings

## Database Schema

### Devices Table

-   `id` - Primary key
-   `type` - Device type (light/fan)
-   `name` - Device name
-   `settings` - JSON field storing device-specific settings
-   `timestamps` - Created and updated timestamps

### Presets Table

-   `id` - Primary key
-   `name` - Preset name
-   `devices` - JSON array of device configurations
-   `timestamps` - Created and updated timestamps

## API Endpoints

### Devices

| Method    | Endpoint            | Description           |
| --------- | ------------------- | --------------------- |
| GET       | `/api/devices`      | Get all devices       |
| POST      | `/api/devices`      | Create a new device   |
| GET       | `/api/devices/{id}` | Get a specific device |
| PUT/PATCH | `/api/devices/{id}` | Update a device       |
| DELETE    | `/api/devices/{id}` | Delete a device       |

#### Device Request Body Example (POST/PUT):

```json
{
    "type": "light",
    "name": "Living Room Light",
    "settings": {
        "power": true,
        "brightness": 75,
        "colorTemperature": "warm"
    }
}
```

### Presets

| Method    | Endpoint            | Description           |
| --------- | ------------------- | --------------------- |
| GET       | `/api/presets`      | Get all presets       |
| POST      | `/api/presets`      | Create a new preset   |
| GET       | `/api/presets/{id}` | Get a specific preset |
| PUT/PATCH | `/api/presets/{id}` | Update a preset       |
| DELETE    | `/api/presets/{id}` | Delete a preset       |

#### Preset Request Body Example (POST/PUT):

```json
{
    "name": "Evening Mode",
    "devices": [
        {
            "type": "light",
            "name": "Living Room Light",
            "settings": {
                "power": true,
                "brightness": 50,
                "colorTemperature": "warm"
            }
        },
        {
            "type": "fan",
            "name": "Ceiling Fan",
            "settings": {
                "power": true,
                "speed": 30
            }
        }
    ]
}
```

## Setup Instructions

### Prerequisites

-   PHP 8.1 or higher
-   Composer
-   MySQL 5.7 or higher

### Installation Steps

1. **Install Dependencies**

    ```bash
    composer install
    ```

2. **Environment Configuration**

    - Copy `.env.example` to `.env`:
        ```bash
        cp .env.example .env
        ```
    - Configure your database settings in `.env`:
        ```
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=device_simulator
        DB_USERNAME=your_username
        DB_PASSWORD=your_password
        ```

3. **Generate Application Key**

    ```bash
    php artisan key:generate
    ```

4. **Create Database**
   Create a MySQL database named `device_simulator` (or your chosen name)

5. **Run Migrations**

    ```bash
    php artisan migrate
    ```

6. **Start Development Server**
    ```bash
    php artisan serve
    ```
    The API will be available at `http://localhost:8000`

## CORS Configuration

CORS is enabled for all origins by default in development. For production, update `config/cors.php`:

```php
'allowed_origins' => [env('FRONTEND_URL', 'http://localhost:3000')],
```

## API Response Format

All API responses follow this structure:

**Success Response:**

```json
{
  "success": true,
  "message": "Operation successful",
  "data": { ... }
}
```

**Error Response:**

```json
{
    "success": false,
    "message": "Error description"
}
```

## Validation Rules

### Device Validation

-   `type`: required, string, must be "light" or "fan"
-   `name`: required, string, max 255 characters
-   `settings`: required, must be a valid JSON object

### Preset Validation

-   `name`: required, string, max 255 characters
-   `devices`: required, array of device objects
-   `devices.*.type`: required, string, must be "light" or "fan"
-   `devices.*.name`: required, string
-   `devices.*.settings`: required, must be a valid JSON object

## Testing the API

You can test the API using tools like Postman, Insomnia, or curl:

```bash
# Get all devices
curl http://localhost:8000/api/devices

# Create a new device
curl -X POST http://localhost:8000/api/devices \
  -H "Content-Type: application/json" \
  -d '{
    "type": "light",
    "name": "Bedroom Light",
    "settings": {
      "power": true,
      "brightness": 80,
      "colorTemperature": "cool"
    }
  }'

# Get all presets
curl http://localhost:8000/api/presets

# Create a new preset
curl -X POST http://localhost:8000/api/presets \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Morning Mode",
    "devices": [
      {
        "type": "light",
        "name": "Living Room Light",
        "settings": {"power": true, "brightness": 100, "colorTemperature": "cool"}
      }
    ]
  }'
```

## Frontend Integration

The backend is ready to integrate with your React frontend. Make sure to:

1. Set the API base URL in your frontend (e.g., `http://localhost:8000/api`)
2. Use appropriate HTTP methods for CRUD operations
3. Handle JSON responses with the success/error format

Example axios configuration:

```javascript
const api = axios.create({
    baseURL: "http://localhost:8000/api",
    headers: {
        "Content-Type": "application/json",
    },
});
```

## Project Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── DeviceController.php
│       └── PresetController.php
└── Models/
    ├── Device.php
    └── Preset.php
config/
└── cors.php
database/
└── migrations/
    ├── 2024_11_16_000001_create_devices_table.php
    └── 2024_11_16_000002_create_presets_table.php
routes/
└── api.php
```

## License

This project is developed as part of a full-stack developer task.
