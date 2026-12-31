require("../dotenv/config")();

const { consumer } = require("./util/kafka");
const cluster = require("cluster");
const schedule = require("node-schedule");
const {
  KAFKA_WORKER_PER_SERVER = 100,
  WORKER_MESSAGE_PERIOD = "*/1 * * * *",
  MEMORY_KILL_THRESHOLD = 100,
} = process.env;
const { PARTITIONS } = require("./config/global.json");

const errorTypes = ["unhandledRejection", "uncaughtException"];
const signalTraps = ["SIGTERM", "SIGINT", "SIGUSR2"];

const numWorkers = KAFKA_WORKER_PER_SERVER;
const messagePeriod = WORKER_MESSAGE_PERIOD; // default run every minutes
const memoryKillThreshold = MEMORY_KILL_THRESHOLD; // in MB

const { ttemassal, generatesppt, emailsppt } = require("./controllers");

const logger = require("./util/logger");

const run = async () => {
  // Consuming
  await consumer.connect();
  await consumer.subscribe({ topic: "ttereadmassal" });
  await consumer.subscribe({ topic: "generatesppt" });
  await consumer.subscribe({ topic: "emailsppt" });
  consumer.run({
    partitionsConsumedConcurrently: PARTITIONS,
    autoCommit: true,
    eachBatchAutoResolve: false,
    eachBatch: async ({
      batch,
      resolveOffset,
      heartbeat,
      commitOffsetsIfNecessary,
      isRunning,
      isStale,
    }) => {
      for (let message of batch.messages) {
        if (!isRunning() || isStale()) {
          logger.info("running stale");
          break;
        }

        const messageValue = JSON.parse(message.value.toString());
        if (batch.topic === "ttereadmassal") {
          await ttemassal(messageValue, { heartbeat });
        } else if (batch.topic === "generatesppt") {
          await generatesppt(messageValue, { heartbeat });
        } else if (batch.topic === "emailsppt") {
          await emailsppt(messageValue, { heartbeat });
        }

        resolveOffset(message.offset);
        await commitOffsetsIfNecessary(message.offset);
        await heartbeat();
      }
    },
  });

  return consumer;
};

schedule.scheduleJob(messagePeriod, function () {
  if (cluster.isMaster) {
    logger.info("[MASTER] master thread");
  } else {
    const worker = cluster.worker;
    const memusage = process.memoryUsage();
    const memusageMB = memusage.heapTotal / 1024 / 1024;
    logger.info(
      `[SLAVE] slave thread ID: ${worker.id} [RAM USAGE] ${memusageMB} MB`
    );
    if (memusageMB > memoryKillThreshold) {
      worker.kill("restart worker"); // somehow custom signal not received on cluster exit event
    }
  }
});

if (cluster.isMaster) {
  logger.info(`Master ${process.pid} is running`);

  for (let i = 0; i < numWorkers; i++) {
    cluster.fork();
  }

  cluster.on("exit", (worker, code, signal) => {
    logger.info(`Worker ${worker.id} died, code ${code} signal ${signal}`);
    if (code == 0) {
      logger.info("no error, restarting worker");
      cluster.fork();
    }
  });

  errorTypes.map((type) => {
    process.on(type, (e) => {
      try {
        logger.info(`process.on ${type}`);
        logger.error(e);
        cluster.disconnect(() => {
          logger.info("disconnected on error");
          process.exit(0);
        });
      } catch (_) {
        process.exit(1);
      }
    });
  });

  signalTraps.map((type) => {
    process.once(type, () => {
      return new Promise((resolve, reject) => {
        try {
          cluster.disconnect(() => {
            logger.info("disconnected");
            resolve();
          });
        } catch (e) {
          // process.kill(process.pid, type)
          reject(new Error(type));
        }
      });
    });
  });
} else {
  logger.info(`Worker ${process.pid} is running`);
  const consumer = run().catch((e) =>
    logger.error(`[consumer] ${e.message}`, e)
  );

  errorTypes.map((type) => {
    process.on(type, async (e) => {
      try {
        logger.info(`process.on ${type}`);
        logger.error(e);
        await consumer.disconnect();
        process.exit(0);
      } catch (_) {
        process.exit(1);
      }
    });
  });

  signalTraps.map((type) => {
    process.once(type, async () => {
      try {
        await consumer.disconnect();
      } finally {
        process.kill(process.pid, type);
      }
    });
  });
}
