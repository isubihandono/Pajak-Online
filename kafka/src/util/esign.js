const axios = require("axios");
const FormData = require("form-data");
const {
  API_TTE_BSRE,
  API_TTE_BSRE_USERNAME,
  API_TTE_BSRE_PASSWORD,
} = process.env;
const { AXIOS_TIMEOUT } = require("../config/global.json");
const { handleEsignErrorMessage } = require("./helper");
const fs = require("fs");
const logger = require("./logger");

const writeSignedDocument = (filepath, response) => {
  const writer = fs.createWriteStream(filepath);
  return new Promise((resolve, reject) => {
    response.data.pipe(writer);
    let error = null;
    writer.on("error", (err) => {
      error = err;
      writer.close();
      reject(err);
    });
    writer.on("close", () => {
      if (!error) {
        resolve(true);
      }
    });
  });
};

exports.esign = async (filepath, penanda, option) => {
  const { nik, passphrase } = penanda;
  const { qrLink } = option;

  const data = new FormData();

  data.append("file", fs.createReadStream(filepath));
  data.append("nik", nik);
  data.append("passphrase", passphrase);
  data.append("tampilan", "visible");
  data.append("image", "false");
  data.append("linkQR", qrLink);
  data.append("page", 1);
  data.append("width", "0");
  data.append("height", "100");
  data.append("xAxis", "795");
  data.append("yAxis", "25");
  data.append("reason", "");
  data.append("text", "");

  const config = {
    method: "post",
    url: `${API_TTE_BSRE}/api/sign/pdf`,
    headers: {
      ...data.getHeaders(),
    },
    responseType: "stream",
    timeout: AXIOS_TIMEOUT,
    auth: {
      username: API_TTE_BSRE_USERNAME,
      password: API_TTE_BSRE_PASSWORD,
    },
    data: data,
  };

  let result = {
    status: false,
    message: "",
  };

  try {
    const response = await axios(config);
    result.status = await writeSignedDocument(filepath, response);
  } catch (error) {
    logger.error(`esign upload ${error}`);
    result.message = handleEsignErrorMessage(error);
  }

  return result;
};

exports.cekUser = async (nik) => {
  var config = {
    method: "get",
    timeout: AXIOS_TIMEOUT,
    url: `${API_TTE_BSRE}/api/user/status/${nik}`,
    auth: {
      username: API_TTE_BSRE_USERNAME,
      password: API_TTE_BSRE_PASSWORD,
    },
  };

  let result = false;

  try {
    const response = await axios(config);

    if (response.data && response.data.status_code == 1111) {
      result = true;
    }
  } catch (error) {
    logger.error(`esign cek user ${error}`);
  }

  return result;
};
