const { esign, cekUser } = require("../../src/util/esign");
const sppt = require("../../src/util/sppt");
const {
  generateEspptFilename,
  getEspptFilepath,
  generateQrLink,
} = require("./../../src/util/helper");

jest.setTimeout(30000);

test("Esign files", async () => {
  const nop = "317103100101014470";
  const tahun = 2020;
  const cetakan = 8;
  const isSuccessGenerateEsppt = await sppt.generatepdf(nop, tahun, cetakan);
  expect(isSuccessGenerateEsppt).toBe(true);
  const fileName = generateEspptFilename({
    nop,
    thn_pajak: tahun,
    versi_cetakan: cetakan,
  });

  const qrLink = generateQrLink({
    nop,
    thn_pajak: tahun,
    versi_cetakan: cetakan,
  });

  const { status: isSuccessEsign, message } = await esign(
    getEspptFilepath(fileName),
    {
      nik: "0803202100007062",
      passphrase: "Bsr3mantap",
    },
    {
      qrLink,
    }
  );

  expect(isSuccessEsign).toBe(true);
});

test("user available", async () => {
  const isUserAvailable = await cekUser("0803202100007062");

  expect(isUserAvailable).toBe(true);
});
test("user not available", async () => {
  const isUserAvailable = await cekUser("32760510048400071255123123");

  expect(isUserAvailable).toBe(false);
});
