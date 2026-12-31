const execa = require("execa");
const logger = require("./logger");
const { PHP_COMMAND_TIMEOUT } = require("./../config/global.json");

exports.email = async (nop, tahun, cetakan) => {
  let result = false;
  try {
    const { stdout, stderr } = await execa.command(
      `php ./../laravel/artisan esppt:email ${nop} ${tahun} ${cetakan}`,
      {
        timeout: PHP_COMMAND_TIMEOUT,
      }
    );

    if (stdout == 1) {
      result = true;
    } else {
      throw new Error(stdout);
    }
  } catch (error) {
    logger.error(`Gagal email sppt ${nop} ${tahun} ${cetakan}, ${error}`);
  }

  return result;
};

exports.generatepdf = async (nop, tahun, cetakan, detail, tagihan) => {
  let result = 0;
  try {
    let detailTagihan = "";
    if (detail && tagihan) {
      const detailEncrypted = Buffer.from(JSON.stringify(detail)).toString(
        "base64"
      );
      const tagihanEncrypted = Buffer.from(JSON.stringify(tagihan)).toString(
        "base64"
      );

      detailTagihan = ` ${detailEncrypted} ${tagihanEncrypted}`;
    }

    const { stdout, stderr } = await execa.command(
      `php ./../laravel/artisan esppt:generate ${nop} ${tahun} ${cetakan} ${detailTagihan}`,
      {
        timeout: PHP_COMMAND_TIMEOUT,
      }
    );

    if (stdout != 0) {
      result = stdout;
    } else {
      throw new Error(stdout);
    }
  } catch (error) {
    logger.error(`Gagal generate sppt ${nop} ${tahun} ${cetakan}, ${error}`);
  }

  return result;
};
