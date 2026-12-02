FROM wazaa20/web-practica:v1
COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html
