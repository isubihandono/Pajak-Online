const { getSpptListIndexedByKey } = require("../../src/models/vwrefsal.model");
const logger = require("../../src/util/logger");

jest.setTimeout(90000);

test("get cache sppt bulk less than 1000", async (done) => {
  const cache = await getSpptListIndexedByKey({
    kd_dati2: "71",
    kd_kecamatan: "020",
    kd_kelurahan: "003",
    thn_pajak: "2019",
    tarif: ".01",
  });

  expect(Object.keys(cache).length).toBe(609);
  logger.info(cache);
  done();
});

test("get cache sppt bulk more than 1000 list", async (done) => {
  const cache = await getSpptListIndexedByKey({
    kd_dati2: "73",
    kd_kecamatan: "020",
    kd_kelurahan: "002",
    thn_pajak: "2019",
    tarif: ".1",
  });

  expect(Object.keys(cache).length).toBe(2617);

  logger.info(cache);
  done();
});
