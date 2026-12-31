const { APP_ENV, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD } = process.env;
// const knex = require("knex")(
//   APP_ENV === "local"
//     ? {
//         client: "sqlite3",
//         connection: {
//           filename: "./db.sqlite",
//         },
//       }
//     : {
//         client: "oracledb",
//         connection: {
//           host: DB_HOST,
//           user: DB_USERNAME,
//           password: DB_PASSWORD,
//           database: DB_DATABASE,
//         },
//         fetchAsString: ["number", "clob"],
//       }
// );
const knex = require("knex")({
  client: "oracledb",
  connection: {
    host: DB_HOST,
    user: DB_USERNAME,
    password: DB_PASSWORD,
    database: DB_DATABASE,
  },
  fetchAsString: ["number", "clob"],
});

module.exports = knex;
