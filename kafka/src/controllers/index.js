const { performance } = require("perf_hooks");
const { CompressionTypes } = require("kafkajs");
const cetakModel = require("../models/dcetaksppt.model");
const cetakSatuanModel = require("../models/scetaksppt.model");
const cetakSatuanLogModel = require("../models/scetakspptlog.model");
const gagalCetakModel = require("../models/dgagalcetaksppt.model");
const { getSpptListIndexedByKey } = require("../models/vwrefsal.model");
const knex = require("../util/db");
const encrypter = require("../util/encrypter");
const { esign } = require("../util/esign");
const hcp = require("../util/hcp");
const {
  getEspptFilepath,
  generateEspptFilename,
  generateQrLink,
  generatePerformanceLog,
  deleteFile,
  generateHcpFilePath,
} = require("../util/helper");
const { producer } = require("../util/kafka");
const sppt = require("../util/sppt");
const logger = require("../util/logger");
const { APP_ENV } = process.env;
const retry = require("../util/retry");
const { error } = require("winston");

exports.ttemassal = async (filters, { heartbeat }) => {
  try {
    // Producing
    await producer.connect();

    logger.info({
      messages: "consume ttemassal",
      filters,
    });
    for (let i = 0; i < filters.length; i++) {
      const {
        tarif,
        kd_dati2,
        kd_kecamatan,
        kd_kelurahan,
        unit_id, //kantor_id
        thn_pajak = 2020,
        versi_cetakan,
        retry = 0,
      } = filters[i];

      var listsppt;
      var cacheItem = {};
      if (retry == 1) {
        const query = `select *from REGISTRASI.D_GAGAL_CETAK_ESPPT where
                  UNIT_ID = ?
                  and KD_KELURAHAN = ?
                  and THN_PAJAK = ?
                  and VERSI_CETAKAN = ?
                  and TARIF = ?`;

        const condition = [
          unit_id,
          kd_kelurahan,
          thn_pajak,
          versi_cetakan,
          tarif,
        ];

        listsppt = await knex.raw(query, condition);

        const deletequery = `delete from REGISTRASI.D_GAGAL_CETAK_ESPPT where
                  UNIT_ID = ?
                  and KD_KELURAHAN = ?
                  and THN_PAJAK = ?
                  and VERSI_CETAKAN = ?
                  and TARIF = ?`;

        await knex.raw(deletequery, condition);
      } else {
        const query = `select *from PBB.SPPT@DBLINK_PBBMONITOR where KD_DATI2 = ?
              and KD_KECAMATAN = ?
              and KD_KELURAHAN = ?
              and THN_PAJAK_SPPT = ?
              and TARIF = ?
              and STATUS_PEMBAYARAN_SPPT != '2'`;

        const condition = [
          kd_dati2,
          kd_kecamatan,
          kd_kelurahan,
          thn_pajak,
          tarif,
        ];

        listsppt = await knex.raw(query, condition);

        cacheItem = await getSpptListIndexedByKey({
          kd_dati2,
          kd_kecamatan,
          kd_kelurahan,
          thn_pajak,
          tarif,
        });
      }

      await heartbeat();

      var messages = [];
      for (let j = 0; j < listsppt.length; j++) {
        const { NOP } = listsppt[j];
        const nop = NOP.toString().trim();
        const key = generateEspptFilename(
          {
            nop: nop,
            thn_pajak,
            versi_cetakan,
          },
          false
        );

        messages.push({
          topic: "generatesppt",
          messages: [
            {
              key,
              value: JSON.stringify({
                ...filters[i],
                ...(cacheItem[nop] || {}),
                thn_pajak: thn_pajak,
                nop: nop,
              }),
            },
          ],
        });
      }

      var topicMessages;
      var chunk = 1000;
      for (var index = 0, j = messages.length; index < j; index += chunk) {
        topicMessages = messages.slice(index, index + chunk);

        await producer.sendBatch({
          compression: CompressionTypes.GZIP,
          topicMessages,
        });

        await heartbeat();

        topicMessages = null;
      }

      // //to make it garbage collected
      messages = null;
      listsppt = null;
      cacheItem = null;

      logger.info(
        `success tte massal ${kd_dati2}_${kd_kecamatan}_${kd_kelurahan}_${unit_id}_${thn_pajak}`
      );
    }
  } catch (error) {
    logger.error("tte massal error " + error);
  }
};

const resetEsppt = async (dataSppt, { heartbeat }) => {
  const { nop, thn_pajak = "", versi_cetakan = "" } = dataSppt;

  try {
    const berhasilHapus = await hcp.delete(
      generateHcpFilePath({
        nop,
        thn_pajak,
        versi_cetakan,
      })
    );

    logger.info(berhasilHapus);

    const dataDelete = [nop, thn_pajak, versi_cetakan];

    const deleteCetakan = `delete from REGISTRASI.D_CETAK_ESPPT where
                  NOP = ?
                  and THN_PAJAK = ?
                  and VERSI_CETAKAN = ?`;

    await knex.raw(deleteCetakan, dataDelete);

    const deleteGagalCetakan = `delete from REGISTRASI.D_GAGAL_CETAK_ESPPT where
                  NOP = ?
                  and THN_PAJAK = ?
                  and VERSI_CETAKAN = ?`;

    await knex.raw(deleteGagalCetakan, dataDelete);
  } catch (error) {
    logger.error({ messages: "gagal reset generate esppt " + error });
  }

  return 1;
};

exports.generatesppt = async (dataSppt, { heartbeat }) => {
  logger.info({
    messages: "consume generatesppt",
    dataSppt,
  });

  performance.mark("esppt-start");

  const {
    id = "",
    nop,
    thn_pajak = "",
    nik = "",
    unit_id,
    kd_kelurahan,
    tarif = "",
    versi_cetakan = "",
    passphrase = "",
    detail,
    tagihan,
    isCetakSatuan = 0,
  } = dataSppt;

  try {
    if (isCetakSatuan == 1) {
      logger.info({
        messages: "consume generatespptsatuan",
      });

      await resetEsppt(dataSppt, { heartbeat });
    }

    const query = `SELECT count(*) as jumlah FROM (
                      SELECT count(*) AS jumlah FROM REGISTRASI.D_GAGAL_CETAK_ESPPT WHERE NOP = ? AND THN_PAJAK = ? AND VERSI_CETAKAN  = ?
                      UNION
                      SELECT count(*)  AS jumlah FROM REGISTRASI.D_CETAK_ESPPT  WHERE NOP = ? AND THN_PAJAK = ? AND VERSI_CETAKAN  = ?
                      ) where jumlah > 0`;

    const condition = [
      nop,
      thn_pajak,
      versi_cetakan,
      nop,
      thn_pajak,
      versi_cetakan,
    ];

    const jumlahSudahDiproses = await knex.raw(query, condition);

    if (jumlahSudahDiproses[0].JUMLAH > 0) {
      throw new Error("Message Sudah diproses");
    }

    const isSuccessAfterRetry = await retry(async () => {
      await producer.connect();

      var isSuccessEsign = false,
        isSuccessUploadHCP = false,
        fileName,
        filepath;

      let errorStr = "";

      performance.mark("esppt-generatepdf-start");

      var isSuccessGenerateSppt = await sppt.generatepdf(
        nop,
        thn_pajak,
        versi_cetakan,
        detail,
        tagihan
      );

      if (isSuccessGenerateSppt == 0) {
        errorStr = "gagal generate pdf";
      }else if(isSuccessGenerateSppt == 2){
        errorStr = "gagal generate qris";
      }

     isSuccessGenerateSppt = isSuccessGenerateSppt == 1 ? true : false;


      performance.mark("esppt-generatepdf-end");

      if (isSuccessGenerateSppt) {
        performance.mark("esppt-esign-start");
        fileName = generateEspptFilename({
          nop,
          thn_pajak,
          versi_cetakan,
        });
        const qrLink = generateQrLink({
          nop,
          thn_pajak,
          versi_cetakan,
        });
        filepath = getEspptFilepath(fileName);

        const { status: statusEsign, message: errorEsign } = await esign(
          filepath,
          {
            nik,
            passphrase: encrypter.decode(passphrase, false),
          },
          {
            qrLink,
          }
        );

        isSuccessEsign = statusEsign;

        if (!isSuccessEsign) {
          errorStr = errorEsign;
        }

        performance.mark("esppt-esign-end");
      }

      if (isSuccessGenerateSppt && isSuccessEsign) {
        performance.mark("esppt-hcp-start");
        isSuccessUploadHCP = await hcp.upload(
          generateHcpFilePath({
            nop,
            thn_pajak,
            versi_cetakan,
          }),
          filepath
        );

        if (!isSuccessUploadHCP) {
          errorStr = "gagal upload HCP";
        }

        performance.mark("esppt-hcp-end");
      }

      if (filepath) await deleteFile(filepath);

      await heartbeat();

      if (isSuccessGenerateSppt && isSuccessEsign && isSuccessUploadHCP) {
        performance.mark("esppt-end");

        if (isCetakSatuan == 1 && id != "") {
          await knex("S_CETAK_ESPPT").where("ID", id).update({
            STATUS: 1,
          });
        }

        await cetakModel.insert({
          UNIT_ID: unit_id,
          THN_PAJAK: thn_pajak,
          KD_KELURAHAN: kd_kelurahan,
          TARIF: tarif,
          VERSI_CETAKAN: versi_cetakan,
          NOP: nop,
          FILE_NAME: fileName,
          STATUS: generatePerformanceLog(),
        });

        if (isCetakSatuan == 1) {
          await cetakSatuanLogModel.insert({
            NIP: 'tes',
            NOP: nop,
            FILE_NAME: fileName,
            KETERANGAN: '',
          });
        }

        await producer.send({
          topic: "emailsppt",
          messages: [
            {
              key: fileName,
              value: JSON.stringify({
                thn_pajak,
                nop,
                versi_cetakan,
              }),
            },
          ],
        });
      }

      const res = isSuccessGenerateSppt && isSuccessEsign && isSuccessUploadHCP;

      logger.info(
        `[generate pdf] ${isSuccessGenerateSppt} [esign] ${isSuccessEsign} [upload hcp] ${isSuccessUploadHCP}`
      );

      return { result: res, error: errorStr };
    });

    if (!isSuccessAfterRetry.result) {
      logger.info(`gagal esppt ${isSuccessAfterRetry.error}`);
      await gagalCetakModel.insert({
        UNIT_ID: unit_id,
        THN_PAJAK: thn_pajak,
        KD_KELURAHAN: kd_kelurahan,
        TARIF: tarif,
        VERSI_CETAKAN: versi_cetakan,
        NOP: nop,
        REASON: isSuccessAfterRetry.error,
      });

      if (isCetakSatuan == 1) {
        await knex("S_CETAK_ESPPT").where("ID", id).update({
          STATUS: 2,
        });
      }
    }
  } catch (error) {
      if (isCetakSatuan == 1) {
        var ins_ggl = await gagalCetakModel.insert({
            UNIT_ID: unit_id,
            THN_PAJAK: thn_pajak,
            KD_KELURAHAN: kd_kelurahan,
            TARIF: tarif,
            VERSI_CETAKAN: versi_cetakan,
            NOP: nop,
            REASON: error.toString().substring(0, 1000),
          });
        if (ins_ggl) {
            await knex("S_CETAK_ESPPT").where("ID", id).update({
                STATUS: 2,
              });
        }
      }
    logger.error({ messages: "gagal generate esppt " + error });
  }
};

exports.emailsppt = async (dataSppt) => {
  const { nop, thn_pajak, versi_cetakan } = dataSppt;

  logger.info({
    messages: "consume emailsppt",
    dataSppt,
  });

  try {
    await sppt.email(nop, thn_pajak, versi_cetakan);
  } catch (error) {
    logger.error({ messages: "gagal kirim email " + error });
  }
};
