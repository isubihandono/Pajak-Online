const crypto = require("crypto");
const path = require("path");
const fs = require("fs");
const { promisify } = require("util");
const lcrypt = require("./encrypter");
const { performance, PerformanceObserver } = require("perf_hooks");
const { PAJAKONLINEFILES, PAJAKONLINEURL } = process.env;
const logger = require("./logger");

exports.hcpAuthorization = (username, password) => {
  const encyptedusername = Buffer.from(username).toString("base64");

  var encryptedpassword = crypto
    .createHash("md5")
    .update(password)
    .digest("hex");

  return `HCP ${encyptedusername}:${encryptedpassword}`;
};

exports.getEspptFilepath = (fileName) => {
  return path.join(PAJAKONLINEFILES, "esppt", fileName);
};

exports.generateQrLink = (dataSppt) => {
  return (
    PAJAKONLINEURL + "/esppt/download_information/" + lcrypt.encode(dataSppt)
  );
};

exports.generateEspptFilename = (
  { nop, thn_pajak, versi_cetakan },
  extension = true
) => {
  return `ESPPT_${nop
    .toString()
    .trim()}_${thn_pajak.toString().trim()}_${versi_cetakan.toString().trim()}${extension ? ".pdf" : ""
    }`;
};

exports.generatePerformanceLog = () => {
  const listItem = ["esppt", "esppt-generatepdf", "esppt-esign", "esppt-hcp"];

  const log = [];
  const obs = new PerformanceObserver((list) => {
    const entry = list.getEntries()[0];
    log.push(`${entry.name}: ${entry.duration} ms`);
  });
  obs.observe({ entryTypes: ["measure"], buffered: false });
  listItem.forEach((item) => {
    performance.measure(item, item + "-start", item + "-end");
  });

  return log.join("|");
};

const copyFileAsync = promisify(fs.copyFile);
const readFileAsync = promisify(fs.readFile);
const deleteFileAsync = promisify(fs.unlink);
const renameFileAsync = promisify(fs.rename);
const backupFilename = (filename) => `${filename}.bak`;

exports.createBackup = async (filepath) => {
  let result = false;
  try {
    if (await readFileAsync(filepath)) {
      await copyFileAsync(filepath, backupFilename(filepath));
    }

    result = true;
  } catch (error) {
    logger.error(`generate backup ${error}`);
  }

  return result;
};

exports.deleteBackupFile = async (filepath, status) => {
  let result = false;
  const backupName = backupFilename(filepath);
  try {
    if (await readFileAsync(backupName)) {
      if (status) await deleteFileAsync(backupName);
      else {
        await renameFileAsync(backupName, filepath);
      }
    }

    result = true;
  } catch (error) {
    logger.error(`delete backup ${error}`);
  }

  return result;
};

exports.deleteFile = async (filepath) => {
  let result = false;
  try {
    if (await readFileAsync(filepath)) {
      await deleteFileAsync(filepath);
    }

    result = true;
  } catch (error) {
    logger.error(`delete file ${error}`);
  }

  return result;
};

exports.generateHcpFilePath = ({ nop, thn_pajak, versi_cetakan }) => {
  return `${thn_pajak.toString().trim()}/${module.exports.generateEspptFilename(
    {
      nop: nop,
      thn_pajak,
      versi_cetakan,
    }
  )}`;
};

exports.handleEsignErrorMessage = (error) => {
  if (error.response && error.response.hasOwnProperty("status")) {
    if (error.response.status == 400) {
      return "error 400 - salah nik atau passphrase";
    } else if (error.response.status == 500) {
      return "error 500 - esign error";
    }
  }

  return "error gagal esign";
}