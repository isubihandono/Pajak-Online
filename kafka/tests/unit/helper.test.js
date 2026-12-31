const fs = require("fs");
const {
  hcpAuthorization,
  getEspptFilepath,
  generateEspptFilename,
  generateQrLink,
  generatePerformanceLog,
  createBackup,
  deleteBackupFile,
  deleteFile,
  generateHcpFilePath,
  handleEsignErrorMessage,
} = require("../../src/util/helper");
const { performance } = require("perf_hooks");
const axios = require('axios');
const { PAJAKONLINEFILES } = process.env;

test("helper hcp auth", () => {
  expect(hcpAuthorization("renbang", "test_password")).toBe(
    "HCP cmVuYmFuZw==:5f4dcc3b5aa765d61d8327deb882cf99"
  );
});

test("helper get esppt filepath", () => {
  expect(getEspptFilepath("")).toBe(PAJAKONLINEFILES + "/esppt");
});

test("get esppt file name", () => {
  expect(
    generateEspptFilename({
      nop: "23123123123",
      thn_pajak: "2020",
      versi_cetakan: "5",
    })
  ).toBe(`ESPPT_23123123123_2020_5.pdf`);

  expect(
    generateEspptFilename({
      nop: "23123123123         ",
      thn_pajak: "2020    ",
      versi_cetakan: "5   ",
    })
  ).toBe(`ESPPT_23123123123_2020_5.pdf`);
  expect(
    generateEspptFilename({
      nop: "23123123123         ",
      thn_pajak: 2020,
      versi_cetakan: 5,
    })
  ).toBe(`ESPPT_23123123123_2020_5.pdf`);

  expect(
    generateEspptFilename(
      {
        nop: "23123123123         ",
        thn_pajak: 2020,
        versi_cetakan: 5,
      },
      false
    )
  ).toBe(`ESPPT_23123123123_2020_5`);
});

test("generate perfomance log", async () => {
  const sleep = (ms) => {
    return new Promise((resolve) => {
      setTimeout(resolve, ms);
    });
  };

  performance.mark("esppt-start");
  await sleep(500);
  performance.mark("esppt-generatepdf-start");
  await sleep(500);
  performance.mark("esppt-generatepdf-end");
  performance.mark("esppt-esign-start");
  await sleep(500);
  performance.mark("esppt-esign-end");
  performance.mark("esppt-hcp-start");
  await sleep(500);
  performance.mark("esppt-hcp-end");
  performance.mark("esppt-end");

  expect(generatePerformanceLog()).toEqual(expect.stringContaining("esppt"));

  expect(generatePerformanceLog()).not.toEqual(
    expect.stringContaining("esppta")
  );

  performance.mark("esppt-start");
  await sleep(500);
  performance.mark("esppt-generatepdf-start");
  await sleep(500);
  performance.mark("esppt-generatepdf-end");
  performance.mark("esppt-esign-start");
  await sleep(500);
  performance.mark("esppt-esign-end");
  performance.mark("esppt-hcp-start");
  await sleep(500);
  performance.mark("esppt-hcp-end");
  performance.mark("esppt-end");

  expect(generatePerformanceLog()).toEqual(expect.stringContaining("esppt"));

  expect(generatePerformanceLog()).not.toEqual(
    expect.stringContaining("esppta")
  );
});

test("generate backup", async () => {
  const filepath = __dirname + "/" + "helper.test.js";
  const statusBackup = await createBackup(filepath);
  expect(statusBackup).toBe(true);
  const statusDelete = await deleteBackupFile(filepath, false);
  expect(statusDelete).toBe(true);
});

test("test delete file", async () => {
  const filepath = __dirname + "/" + "helper.test.js";
  const statusBackup = await createBackup(filepath);
  expect(statusBackup).toBe(true);
  const statusDelete = await deleteFile(filepath + ".bak");
  expect(statusDelete).toBe(true);
});

test("Generate hcp file path", () => {
  expect(
    generateHcpFilePath({
      nop: "23123123123         ",
      thn_pajak: "2020    ",
      versi_cetakan: "5   ",
    })
  ).toBe(`2020/ESPPT_23123123123_2020_5.pdf`);

  expect(
    generateHcpFilePath({
      nop: "23123123123         ",
      thn_pajak: "2019    ",
      versi_cetakan: "1   ",
    })
  ).toBe(`2019/ESPPT_23123123123_2019_1.pdf`);
});

test("Esign Error message", async () => {
  try {
    throw new Error(404);
  } catch (error) {
    expect(handleEsignErrorMessage(error)).toBe("error gagal esign");
  }
  try {
    await axios.get('https://httpbin.org/status/404');
  } catch (e) {
    expect(handleEsignErrorMessage(e)).toEqual("error gagal esign");
  }
  try {
    await axios.get('https://httpbin.org/status/400');
  } catch (e) {
    expect(handleEsignErrorMessage(e)).toEqual("error 400 - salah nik atau passphrase");
  }
  try {
    const success = await axios.get('https://httpbin.org/status/200');
    expect(success).toBe(true)
  } catch (e) {
  }
  try {
    await axios.get('https://httpbin.org/status/500');
  } catch (e) {
    expect(handleEsignErrorMessage(e)).toEqual("error 500 - esign error");
  }

})
