-- Test EOI records for manage.php
-- Import AFTER axis_project.sql (which creates the eoi table).
-- Covers: both job references, shared first/last names, all three statuses,
-- different skill combinations, states and an empty other_skills value.

USE `axis_project`;

INSERT INTO `eoi`
  (`job_ref`, `first_name`, `last_name`, `dob`, `gender`, `street`, `suburb`, `state`, `postcode`,
   `email`, `phone`, `skill_html`, `skill_css`, `skill_js`, `skill_sql`, `other_skills`, `status`)
VALUES
('VID24', 'Minh',    'Nguyen', '2001-03-14', 'male',   '12 Glenferrie Rd', 'Hawthorn',    'VIC', '3122', 'minh.nguyen@example.com',  '0412345601', 1, 1, 0, 0, 'Premiere Pro, After Effects', 'New'),
('VID24', 'Linh',    'Tran',   '2003-07-02', 'female', '8 Swan St',        'Richmond',    'VIC', '3121', 'linh.tran@example.com',    '0412345602', 1, 0, 1, 0, 'DaVinci Resolve',             'Current'),
('VID24', 'Daniel',  'Smith',  '1998-11-23', 'male',   '45 George St',     'Sydney',      'NSW', '2000', 'daniel.smith@example.com', '0412345603', 0, 1, 0, 1, '',                            'Final'),
('VID24', 'Emma',    'Nguyen', '2000-01-30', 'female', '3 Queen St',       'Brisbane',    'QLD', '4000', 'emma.nguyen@example.com',  '0412345604', 1, 1, 1, 1, 'Motion graphics',             'New'),
('VID24', 'Minh',    'Le',     '2002-09-09', 'male',   '27 King William', 'Adelaide',    'SA',  '5000', 'minh.le@example.com',      '0412345605', 0, 0, 1, 0, 'Drone filming',               'New'),
('ADS24', 'Sarah',   'Brown',  '1999-05-18', 'female', '90 Hay St',        'Perth',       'WA',  '6000', 'sarah.brown@example.com',  '0412345606', 1, 1, 0, 0, 'Google Ads, Meta Ads',        'Current'),
('ADS24', 'Khoa',    'Pham',   '2004-12-05', 'male',   '6 Elizabeth St',   'Hobart',      'TAS', '7000', 'khoa.pham@example.com',    '0412345607', 0, 0, 0, 1, 'Analytics dashboards',        'New'),
('ADS24', 'Olivia',  'Smith',  '1997-08-11', 'female', '14 Mitchell St',   'Darwin',      'NT',  '0800', 'olivia.smith@example.com', '0412345608', 1, 0, 1, 1, '',                            'Final'),
('ADS24', 'Anh',     'Tran',   '2001-04-27', 'other',  '2 London Cct',     'Canberra',    'ACT', '2601', 'anh.tran@example.com',     '0412345609', 0, 1, 1, 0, 'Copywriting',                 'New'),
('ADS24', 'James',   'Wilson', '1995-02-14', 'male',   '51 Lygon St',      'Carlton',     'VIC', '3053', 'james.wilson@example.com', '0412345610', 1, 1, 1, 1, 'SEO, email campaigns',        'Current');
