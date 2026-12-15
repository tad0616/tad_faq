CREATE TABLE `tad_faq_cate` (
  `fcsn` int(10) unsigned NOT NULL auto_increment,
  `of_fcsn` int(10) unsigned NOT NULL default 0,
  `title` varchar(255) NOT NULL default '',
  `description` text NOT NULL,
  `sort` smallint(5) unsigned NOT NULL default 0,
  `cate_pic` varchar(255) NOT NULL default '',
  PRIMARY KEY  (`fcsn`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



CREATE TABLE `tad_faq_content` (
  `fqsn` int(10) unsigned NOT NULL auto_increment,
  `fcsn` int(10) unsigned NOT NULL default 0,
  `title` varchar(255) NOT NULL default '',
  `sort` smallint(5) unsigned NOT NULL default 0,
  `uid` mediumint(8) unsigned NOT NULL default 0,
  `post_date` varchar(255) NOT NULL default '',
  `content` text NOT NULL,
  `enable` enum('1','0') NOT NULL default '1',
  `counter` int(10) unsigned NOT NULL default 0,
  PRIMARY KEY  (`fqsn`),
  KEY `idx_fcsn_sort` (`fcsn`, `sort`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
