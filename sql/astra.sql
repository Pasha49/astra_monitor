SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `astra_instance`
-- ----------------------------
DROP TABLE IF EXISTS `astra_instance`;
CREATE TABLE `astra_instance` (
`astra_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`name`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`control_server_addr`  varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`control_server_iface`  varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`control_server_port`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`event_request`  varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`event_request_interval`  int(11) UNSIGNED NOT NULL DEFAULT 30 ,
PRIMARY KEY (`astra_id`)
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=60

;

-- ----------------------------
-- Table structure for `channel`
-- ----------------------------
DROP TABLE IF EXISTS `channel`;
CREATE TABLE `channel` (
`channel_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`astra_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`name`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`name_rus`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`lumi_fr`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`enable`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'true' ,
`event`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'true' ,
`current_input_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`channel_pnr`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`stalker_on`  enum('false','true') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`lumi_on`  enum('false','true') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`stalker_on2`  enum('false','true') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`keys_shar`  enum('false','true') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
PRIMARY KEY (`channel_id`),
FOREIGN KEY (`astra_id`) REFERENCES `astra_instance` (`astra_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
INDEX `channel_astra_fk` (`astra_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=477

;

-- ----------------------------
-- Table structure for `config`
-- ----------------------------
DROP TABLE IF EXISTS `config`;
CREATE TABLE `config` (
`value_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`astra_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`name`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`value`  varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
PRIMARY KEY (`value_id`),
FOREIGN KEY (`astra_id`) REFERENCES `astra_instance` (`astra_id`) ON DELETE CASCADE ON UPDATE CASCADE,
INDEX `config_astra_fk` (`astra_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=1

;

-- ----------------------------
-- Table structure for `dvb_input`
-- ----------------------------
DROP TABLE IF EXISTS `dvb_input`;
CREATE TABLE `dvb_input` (
`dvb_input_id`  int(11) NOT NULL AUTO_INCREMENT ,
`type`  enum('S','S2','T','T2','C','ASI') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'S' ,
`name`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`adapter`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`device`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`mac`  varchar(17) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`budget`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`buffer_size`  int(11) UNSIGNED NOT NULL DEFAULT 2 ,
`modulation`  enum('NONE','QPSK','QAM16','QAM32','QAM64','QAM128','QAM256','AUTO','VSB8','VSB16','PSK8','APSK16','APSK32','DQPSK','QPSK','QAM16','QAM32','QAM64','QAM128','QAM256','AUTO','VSB8','VSB16','PSK8','APSK16','APSK32','DQPSK') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL ,
`fec`  enum('NONE','1/2','2/3','3/4','4/5','5/6','6/7','7/8','8/9','AUTO','3/5','9/10') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL ,
`frequency`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`polarization`  enum('V','H','R','L') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'V' COMMENT 'S/S2' ,
`symbolrate`  int(11) UNSIGNED NOT NULL DEFAULT 27500 COMMENT 'S/S2' ,
`lof1`  int(11) UNSIGNED NOT NULL DEFAULT 10750 COMMENT 'S/S2' ,
`lof2`  int(11) UNSIGNED NOT NULL DEFAULT 10750 COMMENT 'S/S2' ,
`slof`  int(11) UNSIGNED NOT NULL DEFAULT 10750 COMMENT 'S/S2' ,
`lnb_sharing`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' COMMENT 'S/S2' ,
`diseqc`  int(11) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'S/S2' ,
`tone`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' COMMENT 'S/S2' ,
`rolloff`  enum('35','20','25','AUTO') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'S2' ,
`bandwidth`  enum('8mhz','7mhz','6mhz','AUTO') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'T/T2' ,
`guardinterval`  enum('1/32','1/16','1/8','1/4','AUTO') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'T/T2' ,
`transmitmode`  enum('2K','8K','AUTO','4K') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'T/T2' ,
`hierarchy`  enum('NONE','1','2','4','AUTO') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'T/T2' ,
`no_sdt`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`no_eit`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`pass_sdt`  enum('false','true') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`pass_eit`  enum('false','true') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`stream_id`  int(11) UNSIGNED NULL DEFAULT NULL COMMENT 'T2' ,
`last_update`  timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'monitoring' ,
`status`  int(11) NOT NULL DEFAULT 0 COMMENT 'monitoring' ,
`signal`  int(11) NOT NULL DEFAULT 0 COMMENT 'monitoring' ,
`snr`  int(11) NOT NULL DEFAULT 0 COMMENT 'monitoring' ,
`ber`  int(11) NOT NULL DEFAULT 0 COMMENT 'monitoring' ,
`unc`  int(11) NOT NULL DEFAULT 0 COMMENT 'monitoring' ,
`event`  enum('false','true') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'true' ,
PRIMARY KEY (`dvb_input_id`)
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=53

;

-- ----------------------------
-- Table structure for `filter`
-- ----------------------------
DROP TABLE IF EXISTS `filter`;
CREATE TABLE `filter` (
`filter_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`input_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`pid`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
PRIMARY KEY (`filter_id`),
FOREIGN KEY (`input_id`) REFERENCES `input` (`input_id`) ON DELETE CASCADE ON UPDATE CASCADE,
INDEX `filter_input_fk` (`input_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=1

;

-- ----------------------------
-- Table structure for `filter_template`
-- ----------------------------
DROP TABLE IF EXISTS `filter_template`;
CREATE TABLE `filter_template` (
`filter_template_id`  int(11) UNSIGNED NOT NULL ,
`name`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
UNIQUE INDEX `filter_template_id` (`filter_template_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci

;

-- ----------------------------
-- Table structure for `filter_template_data`
-- ----------------------------
DROP TABLE IF EXISTS `filter_template_data`;
CREATE TABLE `filter_template_data` (
`filter_template_data_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`filter_template_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`pid`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
PRIMARY KEY (`filter_template_data_id`),
FOREIGN KEY (`filter_template_id`) REFERENCES `filter_template` (`filter_template_id`) ON DELETE CASCADE ON UPDATE CASCADE,
INDEX `filter_templ_data_fk` (`filter_template_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=1

;

-- ----------------------------
-- Table structure for `input`
-- ----------------------------
DROP TABLE IF EXISTS `input`;
CREATE TABLE `input` (
`input_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`channel_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`priority`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`type`  enum('dvb','udp','file','http') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'dvb' ,
`loop`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`lock`  varchar(500) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`interface`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`address`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`port`  int(11) UNSIGNED NOT NULL DEFAULT 1234 ,
`rtp`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`socket_size`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`renew`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`dvb_input_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`path`  varchar(512) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`buffer_size`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`login`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`password`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`pnr`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`set_pnr`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`biss`  varchar(16) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`cam`  enum('newcamd','biss','hardware') CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL ,
`cas_data`  varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`newcamd_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`onair`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`bitrate`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`scrambled`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`cc_error`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`pes_error`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`last_update`  timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ,
`last_problem`  timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ,
`no_analyze`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`shift`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`filter`  varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL ,
PRIMARY KEY (`input_id`, `cc_error`),
FOREIGN KEY (`channel_id`) REFERENCES `channel` (`channel_id`) ON DELETE CASCADE ON UPDATE CASCADE,
INDEX `channel_newcamd_fk` (`channel_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=504

;

-- ----------------------------
-- Table structure for `map`
-- ----------------------------
DROP TABLE IF EXISTS `map`;
CREATE TABLE `map` (
`map_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`channel_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`input_pid`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`output_pid`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
PRIMARY KEY (`map_id`),
FOREIGN KEY (`channel_id`) REFERENCES `channel` (`channel_id`) ON DELETE CASCADE ON UPDATE CASCADE,
UNIQUE INDEX `channel_output` (`channel_id`, `output_pid`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=4

;

-- ----------------------------
-- Table structure for `map_template`
-- ----------------------------
DROP TABLE IF EXISTS `map_template`;
CREATE TABLE `map_template` (
`map_template_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`name`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
PRIMARY KEY (`map_template_id`)
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=1

;

-- ----------------------------
-- Table structure for `map_template_data`
-- ----------------------------
DROP TABLE IF EXISTS `map_template_data`;
CREATE TABLE `map_template_data` (
`map_template_data_id`  int(11) NOT NULL AUTO_INCREMENT ,
`map_template_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`input_pid`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`output_pid`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
PRIMARY KEY (`map_template_data_id`),
FOREIGN KEY (`map_template_id`) REFERENCES `map_template` (`map_template_id`) ON DELETE CASCADE ON UPDATE CASCADE,
INDEX `map_templ_data_fk` (`map_template_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=1

;

-- ----------------------------
-- Table structure for `mixaudio`
-- ----------------------------
DROP TABLE IF EXISTS `mixaudio`;
CREATE TABLE `mixaudio` (
`mixaudio_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`output_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`pid`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`mode`  varchar(2) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
PRIMARY KEY (`mixaudio_id`),
FOREIGN KEY (`output_id`) REFERENCES `output` (`output_id`) ON DELETE CASCADE ON UPDATE CASCADE,
INDEX `mixaudio_output_fk` (`output_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=1

;

-- ----------------------------
-- Table structure for `mpts`
-- ----------------------------
DROP TABLE IF EXISTS `mpts`;
CREATE TABLE `mpts` (
`mpts_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
PRIMARY KEY (`mpts_id`)
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=1

;

-- ----------------------------
-- Table structure for `newcamd`
-- ----------------------------
DROP TABLE IF EXISTS `newcamd`;
CREATE TABLE `newcamd` (
`newcamd_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`name`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`host`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`port`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`timeout`  int(11) UNSIGNED NOT NULL DEFAULT 10 ,
`user`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`pass`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`key`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '0102030405060708091011121314' ,
`disable_emm`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
PRIMARY KEY (`newcamd_id`)
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=1

;

-- ----------------------------
-- Table structure for `output`
-- ----------------------------
DROP TABLE IF EXISTS `output`;
CREATE TABLE `output` (
`output_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`channel_id`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`type`  enum('udp','file','http') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'udp' ,
`interface`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`address`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`port`  int(11) UNSIGNED NOT NULL DEFAULT 1234 ,
`socket_size`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`buffer_size`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`buffer_fill`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`buffer_prefill`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`ttl`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
`rtp`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`sync`  enum('false','true') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`path`  varchar(512) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`m2ts`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`biss`  varchar(16) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`keep_active`  enum('true','false') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'false' ,
`cbr`  int(11) UNSIGNED NOT NULL DEFAULT 0 ,
PRIMARY KEY (`output_id`),
FOREIGN KEY (`channel_id`) REFERENCES `channel` (`channel_id`) ON DELETE CASCADE ON UPDATE CASCADE,
INDEX `output_channel_fk` (`channel_id`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=471

;

-- ----------------------------
-- Table structure for `users`
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
`user_id`  int(11) UNSIGNED NOT NULL AUTO_INCREMENT ,
`user`  varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
`password`  varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '' ,
PRIMARY KEY (`user_id`),
UNIQUE INDEX `user_password` (`user`, `password`) USING BTREE 
)
ENGINE=InnoDB
DEFAULT CHARACTER SET=utf8 COLLATE=utf8_general_ci
AUTO_INCREMENT=5

;

-- ----------------------------
-- Auto increment value for `astra_instance`
-- ----------------------------
ALTER TABLE `astra_instance` AUTO_INCREMENT=60;

-- ----------------------------
-- Auto increment value for `channel`
-- ----------------------------
ALTER TABLE `channel` AUTO_INCREMENT=477;

-- ----------------------------
-- Auto increment value for `config`
-- ----------------------------
ALTER TABLE `config` AUTO_INCREMENT=1;

-- ----------------------------
-- Auto increment value for `dvb_input`
-- ----------------------------
ALTER TABLE `dvb_input` AUTO_INCREMENT=53;

-- ----------------------------
-- Auto increment value for `filter`
-- ----------------------------
ALTER TABLE `filter` AUTO_INCREMENT=1;

-- ----------------------------
-- Auto increment value for `filter_template_data`
-- ----------------------------
ALTER TABLE `filter_template_data` AUTO_INCREMENT=1;

-- ----------------------------
-- Auto increment value for `input`
-- ----------------------------
ALTER TABLE `input` AUTO_INCREMENT=504;

-- ----------------------------
-- Auto increment value for `map`
-- ----------------------------
ALTER TABLE `map` AUTO_INCREMENT=4;

-- ----------------------------
-- Auto increment value for `map_template`
-- ----------------------------
ALTER TABLE `map_template` AUTO_INCREMENT=1;

-- ----------------------------
-- Auto increment value for `map_template_data`
-- ----------------------------
ALTER TABLE `map_template_data` AUTO_INCREMENT=1;

-- ----------------------------
-- Auto increment value for `mixaudio`
-- ----------------------------
ALTER TABLE `mixaudio` AUTO_INCREMENT=1;

-- ----------------------------
-- Auto increment value for `mpts`
-- ----------------------------
ALTER TABLE `mpts` AUTO_INCREMENT=1;

-- ----------------------------
-- Auto increment value for `newcamd`
-- ----------------------------
ALTER TABLE `newcamd` AUTO_INCREMENT=1;

-- ----------------------------
-- Auto increment value for `output`
-- ----------------------------
ALTER TABLE `output` AUTO_INCREMENT=471;

-- ----------------------------
-- Auto increment value for `users`
-- ----------------------------
ALTER TABLE `users` AUTO_INCREMENT=5;
