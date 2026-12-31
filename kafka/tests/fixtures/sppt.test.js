const sppt = require("../../src/util/sppt");
const { esign } = require("../../src/util/esign");
const hcp = require("../../src/util/hcp");
const cetakModel = require("../../src/models/dcetaksppt.model");

const {
  getEspptFilepath,
  generateEspptFilename,
  generateQrLink,
} = require("../../src/util/helper");

jest.setTimeout(30000);

test("generate generate pdf, tte, upload, save", async (done) => {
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

  var isSuccessEsign, isSuccessUploadHCP, fileName, filepath;

  const {
    nop,
    thn_pajak,
    nik,
    unit_id,
    kd_kelurahan,
    tarif,
    versi_cetakan,
    passphrase,
  } = dataSppt;

  const isSuccessGenerateSppt = await sppt.generatepdf(
    nop,
    thn_pajak,
    versi_cetakan
  );

  expect(isSuccessGenerateSppt).toBe(true);

  fileName = generateEspptFilename({
    nop,
    thn_pajak,
    versi_cetakan,
  });
  filepath = getEspptFilepath(fileName);

  expect(fileName).toBe("ESPPT_317103100101014470_2020_4.pdf");

  const qrLink = generateQrLink({
    nop,
    thn_pajak,
    versi_cetakan,
  });

  isSuccessEsign = await esign(
    getEspptFilepath(fileName),
    {
      nik: "30122019",
      passphrase: "#1234qwer*",
    },
    {
      qrLink,
    }
  );

  expect(isSuccessEsign).toBe(true);

  isSuccessUploadHCP = await hcp.upload(fileName, filepath);

  expect(isSuccessUploadHCP).toBe(true);

  const save = await cetakModel.insert({
    UNIT_ID: unit_id,
    THN_PAJAK: thn_pajak,
    KD_KELURAHAN: kd_kelurahan,
    TARIF: tarif,
    VERSI_CETAKAN: versi_cetakan,
    NOP: nop,
    FILE_NAME: fileName,
  });

  expect(save).toBe(1);

  done();
});
