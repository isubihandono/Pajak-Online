const sppt = require("../../src/util/sppt");

jest.setTimeout(30000);

test("generate email pdf berhasil", async (done) => {
  const nop = "317102000303100440";
  const tahun = "2020";
  const cetakan = "1";
  const data = await sppt.email(nop, tahun, cetakan);

  expect(data).toBe(true);

  done();
});

test("generate email pdf gagal", async (done) => {
  const nop = "317102000303100440as";
  const tahun = "2020";
  const cetakan = "1";
  const data = await sppt.email(nop, tahun, cetakan);

  expect(data).toBe(false);

  done();
});
