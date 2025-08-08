# PHP CSV App

This project generates a large CSV passenger manifest from a small seed CSV.

The script reads `src/PassengerManifest_100records_31July.csv` and creates `PassengerManifest_5000.csv`.

## Project structure

```
php-csv-app/
├── src/
│   ├── generate_csv.php
│   └── PassengerManifest_100records_31July.csv
├── Dockerfile
└── README.md
```

## Prerequisites

- PHP 8+ (for running locally) or
- Docker (to run in a container)

## Option 1: Run with PHP locally

From the project root:

```powershell
cd src
php .\generate_csv.php
```

Result: `PassengerManifest_5000.csv` will be written to the `src` directory.

## Option 2: Run with Docker

You can build the image and run the script in a container. Since the script reads the seed CSV from `src/`, mount that folder into the container so the script can access it and the output is saved back to your host.

1. Build the image:

```powershell
docker build -t php-csv-app .
```

2. Run the container with a bind mount of `src/`:

PowerShell (using your absolute path):

```powershell
docker run --rm -v "D:\sites\docker\phpscript\php-csv-app\src:/usr/src/app" php-csv-app
```

Linux/macOS (bash/zsh):

```bash
docker run --rm -v "$(pwd)/src:/usr/src/app" php-csv-app
```

Result: `PassengerManifest_5000.csv` will be created in `src/` on your host.

## Notes

- The script expects the seed file `PassengerManifest_100records_31July.csv` to be in the current working directory. Using the volume mount above makes it available in the container at `/usr/src/app`.
- If you prefer not to use a bind mount, update `Dockerfile` to also copy the seed CSV: `COPY src/PassengerManifest_100records_31July.csv .`.
