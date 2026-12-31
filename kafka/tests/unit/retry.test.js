const retry = require("../../src/util/retry");

jest.setTimeout(30000);

test("Failed", async () => {
  await retry(async () => {
    throw new Error("Aaaaa");
  });
});
