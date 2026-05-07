FROM phpdockerio/php:8.4-fpm
WORKDIR "/application"

# ติดตั้งสิ่งที่จำเป็นสำหรับการลง Node.js
RUN apt-get update && apt-get install -y gnupg2 ca-certificates lsb-release apt-transport-https curl

# เพิ่ม Repository ของ Node.js (ตัวอย่างเวอร์ชัน 20.x)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

RUN apt-get update && apt-get -y install php8.4-pgsql

RUN apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /usr/share/doc/*