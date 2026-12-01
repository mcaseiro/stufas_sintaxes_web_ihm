# Historical WEB inventory — STF-00-A2-A

Accepted source commit `5cad717cb9a34180d125785db1fc9a5826e81811`; 2932 tracked legacy paths. Read-only source inspection; no dependency resolution, build or application execution. Hashes below bind inspected inputs, not license clearance.

## Composer and front-end declarations

`legacy/composer.json` — `249f96d308fdce30aa9294424b1445f0077e3d05c7af563bd797461146a2d7c4`

| Scope | Package | Constraint |
|---|---|---|
| require | barryvdh/laravel-ide-helper | ^2.6 |
| require | clue/socket-raw | ^1.4 |
| require | fideloper/proxy | ^4.0 |
| require | jeremykenedy/laravel-roles | ^1.6 |
| require | laravel/framework | 5.8.* |
| require | laravel/tinker | ^1.0 |
| require | php | ^8.1.3 |
| require-dev | beyondcode/laravel-dump-server | ^1.0 |
| require-dev | filp/whoops | ^2.0 |
| require-dev | fzaninotto/faker | ^1.4 |
| require-dev | mockery/mockery | ^1.0 |
| require-dev | nunomaduro/collision | ^2.0 |
| require-dev | phpunit/phpunit | ^7.5 |

`legacy/package.json` — `cc7fcbe2bed9d519072b3fe3cfa375484c8fb779150aae0185a0fdb292c2ca13`

| Scope | Package | Constraint |
|---|---|---|
| devDependencies | axios | ^0.18 |
| devDependencies | bootstrap | ^4.0.0 |
| devDependencies | cross-env | ^5.1 |
| devDependencies | jquery | ^3.2 |
| devDependencies | laravel-mix | ^4.0.7 |
| devDependencies | lodash | ^4.17.5 |
| devDependencies | popper.js | ^1.12 |
| devDependencies | resolve-url-loader | ^2.3.1 |
| devDependencies | sass | ^1.15.2 |
| devDependencies | sass-loader | ^7.1.0 |
| devDependencies | vue | ^2.5.17 |

Composer lock SHA256 `485f81632a0a90b5b21b69ac30980ded6d42ad1ed60c5abe7c0159f9d51ae42d`; 60 runtime and 33 dev package entries. No npm lock verified here. Laravel 5.8 and Mix/Vue2 historical only. Excluded configuration/seeder files prevent assuming runnable install. No composer/npm install or migration. GitHub warning: 63 vulnerabilities including 5 critical; actual advisory IDs not supplied.

## Historical schema declarations

41 migration PHP sources; regex extraction of literal Schema::create names, not an executed schema or full SQL inventory. Historical migrations immutable; future schema authority is SQL runner only.

| File | Literal create tables |
|---|---|
| `2014_10_12_000000_create_users_table.php` | `users` |
| `2014_10_12_100000_create_password_resets_table.php` | `password_resets` |
| `2016_01_15_105324_create_roles_table.php` | `roles` |
| `2016_01_15_114412_create_role_user_table.php` | `role_user` |
| `2016_01_26_115212_create_permissions_table.php` | `permissions` |
| `2016_01_26_115523_create_permission_role_table.php` | `permission_role` |
| `2016_02_09_132439_create_permission_user_table.php` | `permission_user` |
| `2019_04_13_000001_create_vger_table.php` | `vger_data` |
| `2019_04_13_000002_create_vger_support_table.php` | `vger_support` |
| `2019_04_13_000005_create_vger_types_table.php` | `vger_types` |
| `2019_04_13_000080_vger_4_b_c_protocol__type.php` | `vger_4bcprotocol_types` |
| `2019_04_13_000081_vger_4_b_c_protocol.php` | `vger_4bcprotocol` |
| `2019_04_13_000100_create_vger_modules_type_table.php` | `vger_modules_type` |
| `2019_04_13_000101_create_vger_modules_table.php` | `vger_modules` |
| `2019_04_13_000103_create_vger_sensors_table.php` | `vger_sensors` |
| `2019_04_13_000104_create_vger_actuators_table.php` | `vger_actuators` |
| `2019_04_13_000106_create_vger_modules_sensors_table.php` | `vger_modules_sensors` |
| `2019_04_13_000107_create_vger_modules_actuators_table.php` | `vger_modules_actuators` |
| `2019_04_13_000110_create_vger_sampling_table.php` | `vger_sampling` |
| `2019_04_13_000111_create_vger_sampling_sensors_table.php` | `vger_sampling_sensors` |
| `2019_04_13_000112_create_vger_sampling_actuators_table.php` | `vger_sampling_actuators` |
| `2019_04_13_000117_create_vger_reports_daily_table.php` | `vger_reports_daily` |
| `2019_04_13_000118_create_vger_reports_weekly_table.php` | `vger_reports_weekly` |
| `2019_04_13_000119_create_vger_reports_monthly_table.php` | `vger_reports_monthly` |
| `2019_04_13_000120_create_vger_reports_daily_sampling_table.php` | `vger_reports_daily_sampling` |
| `2019_04_13_000121_create_vger_reports_weekly_daily_table.php` | `vger_reports_weekly_daily` |
| `2019_04_13_000122_create_vger_reports_monthly_weekly_table.php` | `vger_reports_monthly_weekly` |
| `2019_04_13_000200_create_vger_commands_type_table.php` | `vger_commands_type` |
| `2019_04_13_000201_create_vger_commands_table.php` | `vger_commands` |
| `2019_04_13_000202_create_vger_commands_args_table.php` | `vger_commands_args` |
| `2019_04_13_000210_create_vger_commands_queue_table.php` | `vger_commands_queue` |
| `2019_04_13_000211_create_vger_commands_args_queue_table.php` | `vger_commands_args_queue` |
| `2019_04_13_000220_create_vger_messages_queue_table.php` | `vger_messages_queue` |
| `2019_05_01_000001_create_vger_alerts_table.php` | `vger_alerts` |
| `2019_05_12_000001_create_vger_rules_table.php` | `vger_rules` |
| `2019_05_12_000002_create_vger_rules_fired_table.php` | `vger_rules_fired` |
| `2019_05_12_000003_create_vger_rules_actuators_events_table.php` | `vger_rules_actuator_events` |
| `2019_05_12_000005_create_vger_log_table.php` | `vger_log` |
| `2019_05_12_000006_create_vger_errors_table.php` | `vger_errors` |
| `2019_05_12_000007_create_vger_config_table.php` | `vger_config` |
| `2019_05_12_000014_create_vger_events_actuators_table.php` | `vger_events_actuators` |

## Routes and registry source inputs

- `legacy/app/Vger4BCP.php` — `aea5ff8c12a98b908b4f0f7f2bb8b9dd651a8529904ebbe002707efa1d214db3`
- `legacy/app/Vger4BCPType.php` — `23b466947cb466808969195baba673e28db8c5a549d78a7e5011805b81000d85`
- `legacy/app/Vger4BCPmap.php` — `27bbc17245abfd79fb6ac7c886f8754bb904323aa8861550099b20cae97f42f1`
- `legacy/database/seeds/Vger4BCPTableSeeder.php` — `d2a9289f17bad44904db219531109bed9ec01515bb8c22226f6003767560589e`
- `legacy/database/seeds/Vger4BCPTypeTableSeeder.php` — `4cf14fbbdf3b1e34261c175adca8f967724d202bae91efdbaa60cd4efc445cbf`
- `legacy/routes/api.php` — `33c2d493c5bdc04ef26275ff5ddc22880448d5e1a917e8eeb4c94c83bfc7bced`
- `legacy/routes/channels.php` — `4f7c75b93fbd68b669e1f2ae2369ea12b7b14e0ee953bb713033d0749132a9fa`
- `legacy/routes/console.php` — `1d1151416d3225afffaafb324e193309f5149ff4e894f14784c77a69701f760d`
- `legacy/routes/web.php` — `1c92e4bc84bb498baf84adb7c8cbd13c4f8212f7209934930fe4c7a8a68616e5`

Route names and full column constraints to be mapped at reviewed STF-05-DB; no new DB tables or grants applied. API, auth, queue and audit ownership recorded in integration contract.

## Literal route inventory

Static regex extraction only; route groups/prefixes/middleware, resource expansion and dynamically assembled routes are not resolved. No route was contacted.

| Source | Method | Literal path |
|---|---|---|
| `api.php` | POST | `storeSampling` |
| `api.php` | POST | `storeRuleEvent` |
| `api.php` | GET | `testSockets` |
| `api.php` | GET | `getSampling/{id}` |
| `api.php` | GET | `getLastSensorEvent/{sensor_uuid}` |
| `api.php` | GET | `getModuleId/{module_name}` |
| `api.php` | GET | `getActiveModules` |
| `api.php` | GET | `getSensorId/{sensor_uuid}` |
| `api.php` | GET | `getSensorByUUID/{sensor_uuid}` |
| `api.php` | GET | `getActuatorByUUID/{actuator_uuid}` |
| `api.php` | GET | `getMockModuleSampling/{module_name}` |
| `web.php` | ANY | `/logout` |
| `web.php` | GET | `login` |
| `web.php` | GET | `/login` |
| `web.php` | GET | `/` |
| `web.php` | POST | `/alerts/mark-as-readed/{id}` |
| `web.php` | GET | `humidity_temperature` |
| `web.php` | GET | `actuators` |
| `web.php` | GET | `resources` |
| `web.php` | GET | `client_data` |
| `web.php` | GET | `roles` |
| `web.php` | GET | `permissions` |
| `web.php` | GET | `create` |
| `web.php` | GET | `modules_type` |
| `web.php` | GET | `modules_type_list` |
| `web.php` | GET | `modules_type_form` |
| `web.php` | POST | `modules_type_save` |
| `web.php` | GET | `modules` |
| `web.php` | GET | `sensors` |
| `web.php` | GET | `actuators` |
| `web.php` | GET | `rules` |
| `web.php` | GET | `sampling` |
| `web.php` | GET | `types` |
| `web.php` | GET | `config` |
| `web.php` | GET | `audit` |
| `web.php` | GET | `support` |
| `web.php` | GET | `errors` |
| `web.php` | GET | `messagesQueue` |
| `web.php` | GET | `commandsQueue` |
| `web.php` | GET | `commands` |
| `web.php` | GET | `commands_types` |
| `web.php` | GET | `list_commands_types` |
| `web.php` | GET | `form_commands_types` |
| `web.php` | POST | `form_commands_types` |
| `web.php` | GET | `commands_args` |
| `web.php` | GET | `realtime` |
| `web.php` | GET | `dns` |
| `web.php` | GET | `crontab` |
| `web.php` | GET | `disk_usage` |
| `web.php` | GET | `log_rest_api` |
| `web.php` | GET | `log_web_app` |
| `web.php` | GET | `log_serial_comm` |
| `web.php` | GET | `log_rotate` |
