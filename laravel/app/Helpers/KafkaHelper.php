<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Log;
use Kafka\Consumer;
use Kafka\ConsumerConfig;
use Kafka\ProducerConfig;
use Kafka\Producer;

class KafkaHelper{

    private $_producer;
    private $_consumer;

    /*
     * $config['brokerlist'] mixed
     */
    function __construct($config)
    {
        $this->_config = $config;
    }

    /*
     * $produce callback with return [['topic' , 'value', 'key' ]]
     * $onSuccess callback called on success
     * $onError callback called on error
     */
    function produce(callable $produce, callable $onSuccess = null,  callable $onError = null){

        $this->_producer = ProducerConfig::getInstance();
        $this->_producer->setMetadataRefreshIntervalMs(10000);
        if (isset($this->_config['brokerlist'])){
            $this->_producer->setMetadataBrokerList($this->_config['brokerlist']);
        }

        $this->_producer->setBrokerVersion($this->_config["brokerVersion"]);
        $this->_producer->setRequiredAck(1);
        $this->_producer->setIsAsyn(false);
        $this->_producer->setProduceInterval(500);

        $producer = new Producer($produce);
        if ($onSuccess)
            $producer->success($onSuccess);
        if ($onError)
            $producer->error($onError);
        $producer->send(true);
    }

    /*
     * $produce callback with return [['topic' , 'value', 'key' ]]
     * $onSuccess callback called on success
     * $onError callback called on error
     */
    function consume($topics, callable $consume){
        $this->_consumer = ConsumerConfig::getInstance();
        $this->_consumer->setMetadataRefreshIntervalMs(10000);
        if (isset($this->_config['brokerlist'])){
            $this->_consumer->setMetadataBrokerList($this->_config['brokerlist']);
        }

        $this->_consumer->setGroupId($this->_config["groupId"]);
        $this->_consumer->setBrokerVersion($this->_config["brokerVersion"]);
        $this->_consumer->setTopics($topics);
        $this->_consumer->setOffsetReset('earliest');

        $this->_consumer->setRequiredAck(1);
        $this->_consumer->setIsAsyn(false);
        $this->_consumer->setProduceInterval(500);

        $consumer = new Consumer();
        $consumer->start($consume);
    }
}
