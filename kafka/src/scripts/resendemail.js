require("../../dotenv/config")();

const knex = require("../util/db");
const { emailsppt } = require("../controllers/index");
const logger = require("../util/logger");

(async function () {
  logger.info("-- start resend email script --");

  const year = process.argv.slice(2)[0] || new Date().getFullYear();

  const query = `
  SELECT NOP, MAX(VERSI_CETAKAN) as cetakan FROM D_CETAK_ESPPT dce WHERE NOP IN
  (SELECT DISTINCT NOP FROM TBL_REGISTER_ESPPT tre WHERE THN_PAJAK = ? AND STATUS <> 'gagal'
  MINUS
  SELECT DISTINCT NOP FROM TBL_REGISTER_ESPPT tre WHERE THN_PAJAK = ? AND STATUS <> 'gagal'
  )
  AND NOT exists (SELECT * FROM TBL_EXCLUDE_NOP_ESPPT a where a.nop = dce.nop)
  group by NOP`;

  const condition = [year - 1, year];

  const listsppt = await knex.raw(query, condition);

  listsppt.forEach(async ({ NOP, CETAKAN }) => {
    const dataSppt = {
      nop: NOP,
      versi_cetakan: CETAKAN,
      thn_pajak: year,
    };

    logger.info(`-- send email ${NOP} --`);

    await emailsppt(dataSppt);
  });

  logger.info("-- finish resend email script --");
})();
