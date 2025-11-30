This project is a user management API that includes user registration, JWT login, role management, and user update and deletion.

The API is testable using Postman.

Requirment :
    1. PHP +8
    2. composer
    3. laravel 10.xx
    4. mysql name with auth-app
    5. JWT library

to install jwt in the project , you should run this :
    composer require tymon/jwt-auth
then :
    php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"
and generate JWT Key:
    php artisan jwt:secret

then run this :
    php artisan migrate
    php artisan serve



now we are ready to check the endpoints in Postman:
    1. Register:   Post 
        http://127.0.0.1:8000/api/register
        in Body (JSON) put :
            {
            "name": "amr",
            "email": "amr@gmail.com",
            "password": "Password123",
            "password_confirmation": "Password123",
            "role": "user" 
            }

        you should see this response :
            {
            "data": {
                "id": 1,
                "name": "amr",
                "email": "amr@gmail.com",
                "role": "user",
                "created_at": "2025-11-29T16:01:46.000000Z",
                "updated_at": "2025-11-29T16:01:46.000000Z"
                }
            }

    2.Login:    Post
        http://127.0.0.1:8000/api/login
        in Body (JSON) put :
        {
        "email": "amr@gmail.com",
        "password": "Password123"
        }
        you should see this response :
    {
        "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYXBpL2xvZ2luIiwiaWF0IjoxNzY0NDMyMTI4LCJleHAiOjE3NjQ0MzU3MjgsIm5iZiI6MTc2NDQzMjEyOCwianRpIjoiUkNyTTNmeVo0NzdCOFRxZyIsInN1YiI6IjEiLCJwcnYiOiIyM2JkNWM4OTQ5ZjYwMGFkYjM5ZTcwMWM0MDA4NzJkYjdhNTk3NmY3In0.yv3COd1s_ZMs0gbGgzNmiztspaoEmYeUz1Wx1XYogb8",
        "user": {
            "id": 1,
            "name": "amr",
            "email": "amr@gmail.com",
            "role": "user",
            "created_at": "2025-11-29T16:01:46.000000Z",
            "updated_at": "2025-11-29T16:01:46.000000Z"
        }
    }

    3.Logout:   Post
        http://127.0.0.1:8000/api/logout
        in authorization change Auth type to Bearer Token and put the token you have after login.
        you should see this : 
        {
         "message": "Logged out successfully"
        }   

    4.UserList: Get
        http://127.0.0.1:8000/api/users
        in authorization change Auth type to Bearer Token and put the token you have after login.
        you should see this response :
        {
        "data": [
            {
                "id": 2,
                "name": "amrallahham",
                "email": "amrallahham@gmail.com",
                "role": "admin",
                "created_at": "2025-11-29T17:10:53.000000Z",
                "updated_at": "2025-11-29T17:10:53.000000Z"
            },
            {
                "id": 1,
                "name": "amr",
                "email": "amr@gmail.com",
                "role": "user",
                "created_at": "2025-11-29T17:10:33.000000Z",
                "updated_at": "2025-11-29T17:11:38.000000Z"
            }
        ]
    }

    5. UserInfo: Get
        http://127.0.0.1:8000/api/users/1
        in authorization change Auth type to Bearer Token and put the token you have after login.
        you should see this response :
        {
            "data": [
                {
                    "id": 1,
                    "name": "amr",
                    "email": "amr@gmail.com",
                    "role": "user",
                    "created_at": "2025-11-29T16:01:46.000000Z",
                    "updated_at": "2025-11-29T16:01:46.000000Z"
                }
            ]
        }

    6. UserUpdate : PUT
        http://127.0.0.1:8000/api/users/1
        in Body (JSON) put :
        {
        "name": "amr",
        "email": "amr@gmail.com",
        "password": "Password123",
        "password_confirmation": "Password123",
        "role":"admin"
        }
        in authorization change Auth type to Bearer Token and put the token you have after login.
        you should see this response :
        {
            "data": {
                "id": 1,
                "name": "amr",
                "email": "amr@gmail.com",
                "role": "admin",
                "created_at": "2025-11-29T17:10:33.000000Z",
                "updated_at": "2025-11-29T17:11:38.000000Z"
            }
        }

    7.DeleteUser:   Delete
        http://127.0.0.1:8000/api/users/1
        in authorization change Auth type to Bearer Token and put the << admin >> token you have after login.
        you have to register another user but make the role admin .
        you should see this response :
        {
            "message": "User deleted successfully"
        }

and that's it . Thank you 