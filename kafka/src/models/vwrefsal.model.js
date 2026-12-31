const knex = require("../util/db");
const logger = require("../util/logger");

exports.getSpptListIndexedByKey = async (conditions) => {
  const result = {};
  try {
    const { kd_dati2, kd_kecamatan, kd_kelurahan, thn_pajak, tarif } =
      conditions;
    const queryDetail = `select NOP as "nop",
                            THN_PAJAK_SPPT as "thn_pajak_sppt",
                            NM_WP_SPPT as "nm_wp_sppt",
                            JLN_WP_SPPT as "jln_wp_sppt",
                            BLOK_KAV_NO_WP_SPPT as "blok_kav_no_wp_sppt",
                            RW_WP_SPPT as "rw_wp_sppt",
                            RT_WP_SPPT as "rt_wp_sppt",
                            KELURAHAN_WP_SPPT as "kelurahan_wp_sppt",
                            KOTA_WP_SPPT as "kota_wp_sppt",
                            KD_POS_WP_SPPT as "kd_pos_wp_sppt",
                            JALAN_OP as "jalan_op",
                            NAMA_KEL as "nama_kel",
                            NAMA_KEC as "nama_kec",
                            NAMA_DATI2 as "nama_dati2",
                            NAMA_PROPINSI as "nama_propinsi",
                            TOTAL_LUAS_BANG as "total_luas_bang",
                            TOTAL_LUAS_BUMI as "total_luas_bumi",
                            TOTAL_LUAS_BANG_BERSAMA as "total_luas_bang_bersama",
                            TOTAL_LUAS_BUMI_BERSAMA as "total_luas_bumi_bersama",
                            KELAS_BUMI as "kelas_bumi",
                            KELAS_BANG as "kelas_bang",
                            KELAS_BUMI_BERSAMA as "kelas_bumi_bersama",
                            KELAS_BANG_BERSAMA as "kelas_bang_bersama",
                            NJOP_BUMI_M2 as "njop_bumi_m2",
                            NJOP_BANG_M2 as "njop_bang_m2",
                            NJOP_BUMI_BERSAMA_M2 as "njop_bumi_bersama_m2",
                            NJOP_BANG_BERSAMA_M2 as "njop_bang_bersama_m2",
                            NJOP_BUMI_TOTAL as "njop_bumi_total",
                            NJOP_BANG_TOTAL as "njop_bang_total",
                            NJOP_BUMI_BERSAMA_TOTAL as "njop_bumi_bersama_total",
                            NJOP_BANG_BERSAMA_TOTAL as "njop_bang_bersama_total",
                            NJOP_SPPT as "njop_sppt",
                            NJOPTKP_SPPT as "njoptkp_sppt",
                            PBB_TERHUTANG_SPPT as "pbb_terhutang_sppt",
                            FAKTOR_PENGURANG_SPPT as "faktor_pengurang_sppt",
                            PBB_YG_HARUS_DIBAYAR_SPPT as "pbb_yg_harus_dibayar_sppt",
                            TARIF as "tarif",
                            TGL_JATUH_TEMPO_SPPT as "tgl_jatuh_tempo_sppt",
                            TGL_TERBIT_SPPT as "tgl_terbit_sppt",
                            NAMA_KEPALA as "nama_kepala",
                            NIP_KEPALA as "nip_kepala",
                            NM_TP as "nm_tp",
                            JABATAN as "jabatan",
                            TERBILANG as "terbilang",
                            UNIT as "unit"
                          from VW_REF_SAL_SPPT_PBB where KD_DATI2 = ?
                            and KD_KECAMATAN = ?
                            and KD_KELURAHAN = ?
                            and THN_PAJAK_SPPT = ?
                            and TARIF = ?`;

    const condition = [kd_dati2, kd_kecamatan, kd_kelurahan, thn_pajak, tarif];

    var detailsppt = await knex.raw(queryDetail, condition);

    var listNOP = detailsppt.map((sppt) => {
      result[sppt.nop] = {};
      result[sppt.nop].detail = sppt;
      return sppt.nop;
    });

    var listTagihan = await knex
      .select(
        knex.raw(
          `(KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP) AS "nop", THN_PAJAK_SPPT as "thn_pajak_sppt",
            PBB_YG_HARUS_DIBAYAR_SPPT as "pbb_yg_harus_dibayar_sppt", TGL_LAST_BAYAR as "tgl_last_bayar", CASE WHEN PBB_YG_HARUS_DIBAYAR_SPPT = 0 THEN 'LUNAS' WHEN PIUTANG_POKOK <= 0 THEN 'LUNAS' ELSE 'BELUM LUNAS' END AS "status_pembayaran"`
        )
      )
      .from("SYNONYM_V_BIG_BOOK_SPPT")
      .orderBy("THN_PAJAK_SPPT", "DESC")
      .where(function () {
        this.where("STATUS_PEMBAYARAN_SPPT", "<>", 2),
        this.where("PIUTANG_POKOK", ">", 0);
      })
      .andWhere(function () {
        if (listNOP.length < 1000) {
          this.whereIn(
            knex.raw(
              "(KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP)"
            ),
            listNOP
          );
          return;
        }

        var temparray;
        var chunk = 1000;
        for (var i = 0, j = listNOP.length; i < j; i += chunk) {
          temparray = listNOP.slice(i, i + chunk);

          this.orWhereIn(
            knex.raw(
              "(KD_PROPINSI || KD_DATI2 || KD_KECAMATAN || KD_KELURAHAN || KD_BLOK || NO_URUT || KD_JNS_OP)"
            ),
            temparray
          );
        }
      });

    listTagihan.forEach((tagihan) => {
      if (!result[tagihan.nop].hasOwnProperty("tagihan"))
        result[tagihan.nop].tagihan = [];
      result[tagihan.nop].tagihan.push(tagihan);
    });

    listTagihan = null;
    detailsppt = null;
    listNOP = null;
  } catch (error) {
    logger.error("create cache" + error);
  }

  return result;
};
