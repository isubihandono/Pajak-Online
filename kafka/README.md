#DEVELOPMENT

go to folder laravel

- docker-compose up -d

#PRODUCTION

set configuration
src/config/global.json

- RETRIES = how many retries before failed
- PARTITIONS = kafka partition to run simultanious process message (A guideline for setting partitionsConsumedConcurrently would be that it should not be larger than the number of partitions consumed. Depending on whether or not your workload is CPU bound, it may also not benefit you to set it to a higher number than the number of logical CPU cores. A recommendation is to start with a low number and measure if increasing leads to higher throughput.)
- AXIOS_TIMEOUT = timeout for request to finish
- PHP_COMMAND_TIMEOUT = timeout for php script to finish

set environment

- KAFKA_BROKERLIST=kafka:29092
- KAFKA_BROKERVERSION=2.7.0
- KAFKA_WORKER_PER_SERVER=5
- WORKER*MESSAGE_PERIOD = '*/1 \_ \* \* \*'
- MEMORY_KILL_THRESHOLD = 100

clear laravel config env

- php artisan config:clear

create topic

- ttereadmassal
- generatesppt
- emailsppt

make sure node-oracledb is working
https://oracle.github.io/node-oracledb/doc/api.html

install pm2

sudo npm i -g pm2

#TESTING

npm run test

#SCRIPT

- npm run resend-email {year: optional} Resend email sppt

#TODO

- handle rebalancing properly (setting kafka sessionTimeout to stop rebalancing)
- refactor ttemassal topic, break to more topic to handle kafka commit - ACID/transaction (ttemassal is larger than expected, if kelurahan has large sppt data, and ttemassal is break, the data will not recover)

#MULTIPLE BROKER IN DOCKER

set laravel env variable

- KAFKA_BROKERLIST=broker1_ip:broker1_port,broker2_ip:broker2_port

set docker-compose environment variable

- KAFKA_BROKER_ID: 98 // Kafka Broker Identifier
- KAFKA_ZOOKEEPER_CONNECT: zookeeper_ip:2181
- KAFKA_ADVERTISED_HOST_NAME: host_ip
