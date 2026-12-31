const hcp = require("../../src/util/hcp");

const {
  getEspptFilepath,
  generateEspptFilename,
  generateHcpFilePath,
} = require("../../src/util/helper");
const sppt = require("../../src/util/sppt");

jest.setTimeout(30000);

test("HCP Upload", async () => {
  const nop = 317103100101014470;
  const tahun = 2020;
  const cetakan = 5;
  await sppt.generatepdf(nop, tahun, cetakan);

  const fileName = generateEspptFilename({
    nop,
    thn_pajak: tahun,
    versi_cetakan: cetakan,
  });

  const isSuccessUpload = await hcp.upload(
    generateHcpFilePath({
      nop,
      thn_pajak: tahun,
      versi_cetakan: cetakan,
    }),
    getEspptFilepath(fileName)
  );

  expect(isSuccessUpload).toBe(true);
});

test("HCP Delete", async () => {
  const nop = 317103100101014470;
  const tahun = 2020;
  const cetakan = 5;
  await sppt.generatepdf(nop, tahun, cetakan);

  const fileName = generateHcpFilePath({
    nop,
    thn_pajak: tahun,
    versi_cetakan: cetakan,
  });

  const isSuccessDelete = await hcp.delete(fileName);

  expect(isSuccessDelete).toBe(true);
});
