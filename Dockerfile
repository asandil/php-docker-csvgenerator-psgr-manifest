FROM php:8.0-cli

WORKDIR /usr/src/app

COPY src/generate_csv.php .

CMD [ "php", "./generate_csv.php" ]