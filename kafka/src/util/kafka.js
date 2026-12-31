const { Kafka, logLevel } = require("kafkajs");
const { KAFKA_BROKERLIST } = process.env;
const logger = require("./logger");

const toWinstonLogLevel = (level) => {
  switch (level) {
    case logLevel.ERROR:
    case logLevel.NOTHING:
      return "error";
    case logLevel.WARN:
      return "warn";
    case logLevel.INFO:
      return "info";
    case logLevel.DEBUG:
      return "debug";
  }
};

const WinstonLogCreator = (logLevel) => {
  return ({ level, log }) => {
    const { message, ...extra } = log;
    logger.log({
      level: toWinstonLogLevel(level),
      message,
      extra,
    });
  };
};

const kafka = new Kafka({
  clientId: "pajak-online",
  brokers: KAFKA_BROKERLIST.split(","),
  retry: {
    retries: 3,
    restartOnFailure: async () => true,
  },
  // logLevel: logLevel.ERROR,
  logCreator: WinstonLogCreator,
});
const producer = kafka.producer();
const consumer = kafka.consumer({
  groupId: "pajak-online",
  // TODO: handle rebalancing properly
  // bypass rebalancing to make sure consumer session never expire
  sessionTimeout: 250000,
  /** Manual Rebalancing Config
  rebalanceTimeout: 5000,
  sessionTimeout: 7000,
  heartbeatInterval: 1000,
  maxWaitTimeInMs: 100,
  */
});

module.exports = {
  producer,
  consumer,
};
