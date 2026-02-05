# PHP CRUD API

#### This project was created for studying purposes. The tools used are Docker, MySQL, PHP-FPM and Next.js. 

_Used tools and container information (name + used port):_

- MySQL: `mysql-php-crud-api` (port: 3306 - not exposed)
- Nginx: `nginx-php-crud-api` (port: 8080)
- Next.js: `frontend-php-crud-api` (port: 3000)
- PHP-FPM: `php-crud-api`
<br><br/>
<hr>

### First steps:

- You <strong>must</strong> define the credentials in the `.env.example` file and rename it to `.env` before building the containers.
<br></br>
- Build the project:
```bash
docker compose build
```

### Start project

- Run:

```bash
docker compose up
```

- To stop, press CTRL + C.
    - Alternatively, you can run `docker stop $(docker ps -aq)` to stop all containers.
<br></br>
<hr>

### Using the API
<sub>Once the containers are up and running:</sub>

- _Next.js_ frontend: http://localhost:3000
  
- API endpoints: http://localhost:8080/api.php
    - Avaiable endpoints (`/api.php`):
      - `GET` (no body required) --> List all the names registered.
      - `GET` (body: `{ "id": "[number]"}` ) --> Search specific user by ID.
      - `POST` (body: `{ "name": "Example", "phone_number": "123" }`) --> Register a user into the system.
      - `PUT` (body: `{ "id": "[number], "name": "Example", "phone_number": "123"}`) --> Edits user name or phone number. At least one of the fields is required. <sub>ID is mandatory.</sub>
      - `DELETE` (body: `{ "id": "[number]" }`) --> Deletes user from the system.
<br></br>
    - API status endpoint (`/api.php?status`)
      - No body required. 

<br></br>
<hr>

### Recommended API client for testing the API:

- [Bruno - Open-source API client](https://www.usebruno.com)