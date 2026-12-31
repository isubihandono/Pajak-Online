const encrypter = require("./../../src/util/encrypter");

test("laravel decrypt", () => {
  expect(encrypter.decode(encrypter.encode("password"))).toBe("password");
  expect(encrypter.decode(encrypter.encode("samplea"))).toBe("samplea");
  expect(encrypter.decode(encrypter.encode("zx14+123-12"))).toBe("zx14+123-12");
  expect(encrypter.decode(encrypter.encode("zx14+123-12", false), false)).toBe("zx14+123-12");
  expect(encrypter.decode(encrypter.encode("samplea", false), false)).toBe("samplea");
});

test("laravel decrypt code", () => {
  expect(encrypter.decode('eyJpdiI6ImFRTXVTcFIvemRtVW1wYUtJQ3Y0L3c9PSIsInZhbHVlIjoiTjlTWEFHbDYvb2tmc2x2bzZRRi9NVjAvWmdqMjBodTM5UUZENnJudzcvZ1RDNFRmTm1QSTVjeWxsK3I3VEpicHNoRitYeldpbFlvS05kNWJjV1RueWVDSnJra3g4aHowdEpaMjFLYkxFTnBCVi9QYkMwUC9wZkp1SDhVUjZzdFFZdUVvc3BXaDM1c2ZZaCtTbTVpYVRnPT0iLCJtYWMiOiI1ZjU2NTYyODBjYzhmMjVhMzJiMzNlNWIwYzEwZWYyY2I3OTkxYzIzMzA0NDZhODc4ZDJlZmNhMzQ3YjNlMTU4In0='))
  .toStrictEqual(
    {
      "nop": "317201100302507360",
      "thn_pajak": "2021",
      "versi_cetakan": "1",
    }
  );
  expect(encrypter.decode('eyJpdiI6IjdxYktydE9EeTZEUlRiWEpEQVU5QkE9PSIsInZhbHVlIjoiSmZzRFJ6UWdpNXNra0dlcWxFZlZxVGI2ZDJlVnp4UkRwQ0hTQ0lsWmlTTXNLK1c1YTljQzJwNUNZQnBseUZxMGJRUytEdVd6SVwvMkpaXC8rZlwvRmZcLzNrMG9QOVQwU1BjbGFWak9acGp4dmIxZHBua2JMSDRyY2xLTnJNdVdOY0tcL25wRHZiRzZiQlowUnFIOGgxQkZIa3c9PSIsIm1hYyI6IjkwMDlhODRjMzI2N2M5YTA2NjFmNzg1ZDM4MjE4N2I0ZDY0Y2EzYzU3ZTdkODExOTgxYzAwNWE1MTc1NGMwOGUifQ=='))
  .toStrictEqual(
    {
      "nop": "317201100302507360",
      "thn_pajak": "2021",
      "versi_cetakan": "1",
    }
  );
  expect(encrypter.decode('eyJpdiI6Ild2djVcL1dFTTJFRFFhNDhncFBBa0hnPT0iLCJ2YWx1ZSI6IjNPMjNFditGd2loUEM2VFVlTXlNRFlwWFNseHpkVWVodkNYOERRYWxwWlNNRFFZQ1JiMExKWDJCcGl2UFwvZEJJZDFvNVhkWjgzcVpxNExmMWZqWVRoYmhZaEFyMlQ3UklIano1NHQ4WUhJMFFxa1huSmtXcUdpM05pZjBpbExCV1lmRDNqZHNUK09DVWZrNm5rbDk1SFE9PSIsIm1hYyI6ImZjYzRjNTY2N2JmMjI4NjFjMjE4NzYwZDY4ZDNkZmRmMTRkYTczMmNmZTE3YzRjNDJhOGI1MjYzZGVmYmVjMzIifQ=='))
  .toStrictEqual(
    {
      "nop": "317201100302507360",
      "thn_pajak": "2021",
      "versi_cetakan": "1",
    }
  );
  expect(encrypter.decode('eyJpdiI6IkI2WmtlcmVieTlMQVJnZWUwanVhRmc9PSIsInZhbHVlIjoicXNOa3JuZmZxREtkeGhoQU9rb3NvT2tVemVocWtDVnFuaUg5cEVFcGlSZTZGOElvZVJYbjRSRUhTVENCWDZmUXRiTlZJUFhGd081bkVCMzVLQjJ1NnJHeWJ2RUgwdDZrcm9yWnZwSWxESThFQzBPdUZVbmhXQ1JIbHUvWjhaMjAiLCJtYWMiOiJjYTNhNjhmOGU0MTg2Zjc4MjMzMzljNDk0YWRiYWVkY2RjYTE0MjhmMmNkMjIxODVjMTA3Y2NhNjFhYjU4ZjMyIn0='))
  .toStrictEqual(
    {
      "nop": "23123123123",
      "thn_pajak": "2020",
      "versi_cetakan": "5",
    }
  );
});
