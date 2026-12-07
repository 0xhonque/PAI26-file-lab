FROM php:8-cli

WORKDIR /app
COPY public /app/public
COPY private /app/private
COPY flag.txt /flag.txt

WORKDIR /app/public
EXPOSE 1000
CMD ["php", "-S", "0.0.0.0:1000"]
