const cetakModel = require("../../src/models/dcetaksppt.model");

test("save detail", async () => {
  const unit_id = 31;
  const thn_pajak = 20;
  const kd_kelurahan = 30;
  const tarif = ".3";
  const versi_cetakan = 3;
  const nop = "3123123123123";
  const file_name = "test";
  await cetakModel.insert({
    UNIT_ID: unit_id,
    THN_PAJAK: thn_pajak,
    KD_KELURAHAN: kd_kelurahan,
    TARIF: tarif,
    VERSI_CETAKAN: versi_cetakan,
    NOP: nop,
    FILE_NAME: file_name,
    // file_name,
  });
});
