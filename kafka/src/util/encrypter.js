const APP_KEY = process.env.APP_KEY;

const lcrypt = require("./lcrypt")(APP_KEY);

module.exports = lcrypt;
