const retry = require("async-retry");
const logger = require("./logger");
const { RETRIES } = require("../config/global.json");
module.exports = async (cb) => {
  return await retry(
    async (bail, num) => {
      // if anything throws, we retry
      const result = await cb();
      if (result === false && num <= RETRIES) {
        throw new error("retry");
      }

      return result;
    },
    {
      retries: RETRIES,
    }
  );
};
