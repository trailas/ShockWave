# ShockWave

ShockWave is a disaster help and prevention web app built during **PoliHack V16**. The project focuses on emergency awareness, disaster reporting, resource coordination, and operational dashboards for authorities and responders.

## Repository Name

Recommended GitHub repository name:

```text
shockwave-disaster-response-platform
```

Short GitHub description:

```text
PoliHack V16 web app for disaster prevention, emergency reporting, response coordination, and resource management.
```

## Live Demo

Project demo / presentation page:

https://sebisunt.eu/polihack/ShockWave/shockwave-landing.php

## Overview

The app was created as a hackathon prototype for improving how communities and authorities react before, during, and after disasters. It combines a public-facing landing page with dashboard-style modules for reporting incidents, tracking disaster areas, coordinating emergency dispatch, and managing resources.

## Main Features

- disaster landing page and public presentation flow
- user authentication and registration
- disaster map with location-based events
- emergency dispatch dashboard
- authority dashboard with response metrics
- resource management module
- articles and prevention information
- insurance and risk analytics prototype
- disaster rooms / coordination pages

## Tech Stack

- PHP
- MySQL / MariaDB
- JavaScript
- HTML / CSS / SCSS
- Bootstrap-based admin UI
- Mapbox maps
- HERE traffic incidents API integration

## Project Structure

```text
.
+-- ShockWave/                 # Main PHP application pages
|   +-- shockwave-landing.php  # Public landing/demo page
|   +-- auth_login.php         # Login page
|   +-- auth_register.php      # Registration page
|   +-- map_disasters.php      # Disaster map
|   +-- app_emergency_dispatch.php
|   +-- app_resource_management.php
|   +-- app_autority_dashboard.php
|   +-- db_connect.php         # Database connection via environment variables
+-- assets/                    # Images, CSS, and frontend assets
+-- js/                        # Shared JavaScript
+-- libs/                      # Frontend libraries
+-- scss/                      # Stylesheets source
+-- dist/                      # Built frontend assets
+-- fonts/                     # Font assets
+-- tasks/                     # Build scripts from the template stack
+-- README.md
+-- .gitignore
```

## Configuration

Sensitive values are intentionally not stored in the repository. Configure them as environment variables on your local machine or hosting provider:

```text
DB_HOST=localhost
DB_USER=your_database_user
DB_PASSWORD=your_database_password
DB_NAME=your_database_name
MAPBOX_ACCESS_TOKEN=your_mapbox_access_token
HERE_TRAFFIC_API_KEY=your_here_api_key
```

The app reads database credentials in `ShockWave/db_connect.php`. Map-related pages read the Mapbox and HERE keys from environment variables before rendering JavaScript.

## Running Locally

1. Place the project in a PHP server directory, for example XAMPP `htdocs`.
2. Create a MySQL database for the app.
3. Configure the environment variables listed above.
4. Open the landing page in the browser:

```text
http://localhost/Disaster_Web_App-main/ShockWave/shockwave-landing.php
```

Depending on your local folder name, the URL may be slightly different.

## Hackathon Context

This project was built for **PoliHack V16** as a fast prototype of a disaster prevention and response platform. The goal was to demonstrate how a single web system could support both citizens and authorities through reporting, mapping, dispatching, and resource visibility.

## Security Note

Real API keys, database credentials, logs, and local environment files should not be committed to GitHub. The repository is prepared so those values can be configured outside the codebase.

## Future Improvements

- add a database schema export for easier setup
- improve role-based access control
- add form validation and stronger error handling
- add automated tests for core PHP endpoints
- improve mobile responsiveness for field use
- add deployment documentation