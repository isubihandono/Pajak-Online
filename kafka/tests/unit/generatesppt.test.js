const sppt = require("../../src/util/sppt");

jest.setTimeout(30000);

test("generate sppt pdf gagal", async (done) => {
  const nop = "317302000200400070";
  const tahun = "2019";
  const cetakan = "1";
  const data = await sppt.generatepdf(nop, tahun, cetakan);

  expect(data).toBe(false);

  done();
});

test("generate sppt pdf success", async (done) => {
  const nop = "317403000200500110";
  const tahun = "2022";
  const cetakan = "1";
  const data = await sppt.generatepdf(nop, tahun, cetakan);

  expect(data).toBe(true);

  done();
});

test("generate sppt pdf success tanpa db", async (done) => {
  const nop = "317302000200400070";
  const detail = {
    nop: "317302000200400070",
    thn_pajak_sppt: "2020",
    nm_wp_sppt: "MARIATNE HARJONO",
    jln_wp_sppt: "JL PRAMBANAN",
    blok_kav_no_wp_sppt: "8",
    rw_wp_sppt: "02",
    rt_wp_sppt: "009",
    kelurahan_wp_sppt: "PEGANGSAAN",
    kota_wp_sppt: "JAKARTA PUSAT",
    kd_pos_wp_sppt: null,
    jalan_op: "JL PRAMBANAN BLOK/KAV/NO/OP: 8 RT: 009 RW: 02",
    nama_kel: "PEGANGSAAN",
    nama_kec: "MENTENG",
    nama_dati2: "JAKARTA PUSAT",
    nama_propinsi: "DKI JAKARTA",
    total_luas_bang: "600",
    total_luas_bumi: "1221",
    total_luas_bang_bersama: null,
    total_luas_bumi_bersama: null,
    kelas_bumi: "108",
    kelas_bang: "039",
    kelas_bumi_bersama: null,
    kelas_bang_bersama: null,
    njop_bumi_m2: "17523000",
    njop_bang_m2: "2200000",
    njop_bumi_bersama_m2: "0",
    njop_bang_bersama_m2: "0",
    njop_bumi_total: "21395583000",
    njop_bang_total: "1320000000",
    njop_bumi_bersama_total: null,
    njop_bang_bersama_total: null,
    njop_sppt: "22715583000",
    njoptkp_sppt: "15000000",
    pbb_terhutang_sppt: "68101749",
    faktor_pengurang_sppt: "0",
    pbb_yg_harus_dibayar_sppt: "68101749",
    tarif: ".3",
    tgl_jatuh_tempo_sppt: "2020-09-30 00:00:00",
    tgl_terbit_sppt: "2020-04-16 00:00:00",
    nama_kepala: "H. Erwin Arsyad",
    nip_kepala: "196709031995031001",
    nm_tp:
      "BANK DKI,BRI,BRI SYARIAH,BCA,MANDIRI,BNI,BTN,MAYBANK,CIMB NIAGA,MNC,BJB,DANAMON,BUKOPIN,PT.POS,INDOMARET,ALFAMART,TOKOPEDIA",
    jabatan: "Plt. KEPALA",
    unit: "UNIT PELAYANAN PEMUNGUTAN PAJAK DAERAH WILAYAH MENTENG",
    status_pembayaran_sppt: "BELUM LUNAS",
    kd_propinsi: "31",
    kd_dati2: "73",
    kd_kecamatan: "020",
    kd_kelurahan: "002",
    terbilang: "Nol Rupiah",
  };

  const tagihan = [
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2020",
      pbb_yg_harus_dibayar_sppt: "68101749",
      tgl_last_bayar: null,
      status_pembayaran: "BELUM LUNAS",
    },
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2019",
      pbb_yg_harus_dibayar_sppt: "55544985",
      tgl_last_bayar: null,
      status_pembayaran: "BELUM LUNAS",
    },
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2018",
      pbb_yg_harus_dibayar_sppt: "27772492",
      tgl_last_bayar: "2018-05-23 00:00:00",
      status_pembayaran: "LUNAS",
    },
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2017",
      pbb_yg_harus_dibayar_sppt: "24710225",
      tgl_last_bayar: "2017-07-06 00:00:00",
      status_pembayaran: "LUNAS",
    },
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2016",
      pbb_yg_harus_dibayar_sppt: "22662608",
      tgl_last_bayar: "2016-08-09 00:00:00",
      status_pembayaran: "LUNAS",
    },
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2015",
      pbb_yg_harus_dibayar_sppt: "22662608",
      tgl_last_bayar: "2015-08-18 00:00:00",
      status_pembayaran: "LUNAS",
    },
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2014",
      pbb_yg_harus_dibayar_sppt: "10387767",
      tgl_last_bayar: "2014-08-13 00:00:00",
      status_pembayaran: "LUNAS",
    },
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2013",
      pbb_yg_harus_dibayar_sppt: "4229347",
      tgl_last_bayar: "2014-04-28 00:00:00",
      status_pembayaran: "LUNAS",
    },
    {
      nop: "317302000200400070",
      thn_pajak_sppt: "2012",
      pbb_yg_harus_dibayar_sppt: "4236847",
      tgl_last_bayar: "2012-05-15 00:00:00",
      status_pembayaran: "LUNAS",
    },
  ];

  const tahun = "2018";
  const cetakan = "1";
  const data = await sppt.generatepdf(nop, tahun, cetakan, detail, tagihan);

  expect(data).toBe(true);

  done();
});
