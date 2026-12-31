const axios = require("axios");
const https = require("https");
const logger = require("./logger");
const fs = require("fs");
const { AXIOS_TIMEOUT } = require("../config/global.json");
const { hcpAuthorization } = require("./helper");
const {
  API_ESPPT_HCP_URL,
  API_ESPPT_HCP_USERNAME,
  API_ESPPT_HCP_PASSWORD,
} = process.env;

exports.upload = async (filename, filepath) => {
  const config = {
    method: "put",
    url: `${API_ESPPT_HCP_URL}/${filename}`,
    headers: {
      // authorization header itu base64 username:MD5 password Mas
      Authorization: hcpAuthorization(
        API_ESPPT_HCP_USERNAME,
        API_ESPPT_HCP_PASSWORD
      ),
      "Content-Type": "application/pdf",
    },
    timeout: AXIOS_TIMEOUT,
    rejectUnauthorized: false,
    data: fs.createReadStream(filepath),
    httpsAgent: new https.Agent({
      rejectUnauthorized: false,
    }),
  };

  let result = false;

  try {
    await axios(config);

    result = true;
  } catch (error) {
    if (error.response) {
      // handle hcp conflict with same name
      if (
        error.response.hasOwnProperty("status") &&
        error.response.status === 409
      ) {
        result = true;
      }
      logger.error(
        "hcp file :" + filename + ", status :" + error.response.status
      );
    } else {
      logger.error("hcp file :" + filename + "," + error);
    }
  }

  return result;
};

exports.delete = async (filename, filepath) => {
  const config = {
    method: "delete",
    url: `${API_ESPPT_HCP_URL}/${filename}`,
    headers: {
      // authorization header itu base64 username:MD5 password Mas
      Authorization: hcpAuthorization(
        API_ESPPT_HCP_USERNAME,
        API_ESPPT_HCP_PASSWORD
      ),
    },
    timeout: AXIOS_TIMEOUT,
    rejectUnauthorized: false,
    httpsAgent: new https.Agent({
      rejectUnauthorized: false,
    }),
  };

  let result = false;

  try {
    await axios(config);

    result = true;
  } catch (error) {
    logger.error(`delete hcp ${error}`);
  }

  return result;
};

exports.get = async (filename, filepath) => {
  const config = {
    method: "get",
    url: `${API_ESPPT_HCP_URL}/${filename}`,
    timeout: AXIOS_TIMEOUT,
    headers: {
      // authorization header itu base64 username:MD5 password Mas
      Authorization: hcpAuthorization(
        API_ESPPT_HCP_USERNAME,
        API_ESPPT_HCP_PASSWORD
      ),
    },
    rejectUnauthorized: false,
    httpsAgent: new https.Agent({
      rejectUnauthorized: false,
    }),
  };

  let result = false;

  try {
    await axios(config);

    result = true;
  } catch (error) {
    logger.error(`get hcp ${error}`);
  }

  return result;
};
