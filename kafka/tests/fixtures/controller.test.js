const { generatesppt } = require("../../src/controllers/index");
const cetakSatuanModel = require("../../src/models/scetaksppt.model");

jest.setTimeout(30000);

test("generate sppt", async (done) => {
  const dataSppt = {
    nop: "317103100101014470",
    thn_pajak: 2020,
    versi_cetakan: 4,
    nik: "30122019",
    passphrase: "#1234qwer*",
    unit_id: 32,
    kd_kelurahan: 42,
    tarif: ".2",
  };

  await generatesppt(dataSppt);

  expect(save).toBe(1);

  done();
});

test("generate sppt satuan", async (done) => {
  const dataSppt = {
    id: 3,
    nop: "0803202100007062",
    thn_pajak: 2020,
    versi_cetakan: 1,
    nik: "30122019",
    passphrase: "#1234qwer*",
    tarif: ".5",
  };

  await cetakSatuanModel.insert(dataSppt);

  dataSppt.isCetakSatuan = 1;

  await generatesppt(dataSppt);

  const result = await cetakSatuanModel.where();

  await cetakSatuanModel.delete();

  expect(save).toBe(result);

  done();
});
