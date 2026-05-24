PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- ---------------------------------------------------------------------------
-- PLANS
-- ---------------------------------------------------------------------------

INSERT INTO plans (code, name, monthly_fee_cents, max_active_bookings, max_classes_per_week, max_concurrent_equipment_reservations)
VALUES
  ('cabo',      'Cabo',      1999, 1,  3,        0),
  ('sargento',  'Sargento',  2999, 5,  7,        1),
  ('almirante', 'Almirante', 3999, 999999, NULL, 3);

-- ---------------------------------------------------------------------------
-- USERS (password_hash values are placeholders for development)
-- ---------------------------------------------------------------------------

INSERT INTO users (role, name, username, email, phone, password_hash, photo_path, active)
VALUES
  ('admin',   'Admin One',        'admin1',  'admin1@gym.test',  '+351900000001', 'dev_hash_admin1',   NULL, 1),
  ('trainer', 'Ana Trainer',      'ana_t',   'ana@gym.test',     '+351900000002', 'dev_hash_trainer1', NULL, 1),
  ('trainer', 'Bruno Trainer',    'bruno_t', 'bruno@gym.test',   '+351900000003', 'dev_hash_trainer2', NULL, 1),
  ('member',  'Carla Member',     'carla_m', 'carla@gym.test',   '+351900000004', 'dev_hash_member1',  NULL, 1),
  ('member',  'Diogo Member',     'diogo_m', 'diogo@gym.test',   '+351900000005', 'dev_hash_member2',  NULL, 1),
  ('member',  'Eva Member',       'eva_m',   'eva@gym.test',     '+351900000006', 'dev_hash_member3',  NULL, 1);

-- ---------------------------------------------------------------------------
-- TRAINERS / MEMBERS (role-specific tables)
-- ---------------------------------------------------------------------------

INSERT INTO trainers (user_id, bio, specializations, certifications)
VALUES
  ((SELECT id FROM users WHERE username = 'ana_t'),
   'Former athlete focused on mobility and strength.',
   'Yoga, Mobility, Strength',
   'CPR; Functional Training L1'),
  ((SELECT id FROM users WHERE username = 'bruno_t'),
   'High-intensity specialist. Loves HIIT and spinning.',
   'HIIT, Spinning',
   'Spin Coach L2');

INSERT INTO members (user_id, plan_id)
VALUES
  ((SELECT id FROM users WHERE username = 'carla_m'), (SELECT id FROM plans WHERE code = 'cabo')),
  ((SELECT id FROM users WHERE username = 'diogo_m'), (SELECT id FROM plans WHERE code = 'sargento')),
  ((SELECT id FROM users WHERE username = 'eva_m'),   (SELECT id FROM plans WHERE code = 'almirante'));

-- ---------------------------------------------------------------------------
-- LESSONS (group/private)
-- ---------------------------------------------------------------------------

-- Scheduled group lessons (future)
INSERT INTO lessons (kind, title, description, type, trainer_id, starts_at, ends_at, capacity, location, status)
VALUES
  ('group', 'Morning Yoga', 'Relaxing session to start the day.', 'yoga',
    (SELECT id FROM users WHERE username = 'ana_t'),
    datetime('now','+1 day','09:00'), datetime('now','+1 day','10:00'),
    10, 'Studio A', 'scheduled'),
  ('group', 'HIIT Blast', 'Fast-paced interval training.', 'hiit',
    (SELECT id FROM users WHERE username = 'bruno_t'),
    datetime('now','+2 day','18:00'), datetime('now','+2 day','19:00'),
    8, 'Studio B', 'scheduled');

-- Group lesson (past). We'll enroll while "scheduled" then mark it "completed"
-- so it satisfies both enrollment + review triggers.
INSERT INTO lessons (kind, title, description, type, trainer_id, starts_at, ends_at, capacity, location, status)
VALUES
  ('group', 'Pilates Core', 'Core strength and posture.', 'pilates',
    (SELECT id FROM users WHERE username = 'ana_t'),
    datetime('now','-2 day','17:00'), datetime('now','-2 day','18:00'),
    12, 'Studio A', 'scheduled');

-- Scheduled private lessons (future) to allow PT bookings
INSERT INTO lessons (kind, title, description, type, trainer_id, starts_at, ends_at, capacity, location, status)
VALUES
  ('private', 'PT Session', '1-on-1 coaching session.', 'pt',
    (SELECT id FROM users WHERE username = 'bruno_t'),
    datetime('now','+3 day','11:00'), datetime('now','+3 day','12:00'),
    NULL, 'PT Room', 'scheduled');

-- ---------------------------------------------------------------------------
-- CLASS ENROLLMENTS (group only, scheduled only, capacity enforced)
-- ---------------------------------------------------------------------------

-- Enroll members into the scheduled group lessons
INSERT INTO class_enrollments (lesson_id, member_id)
VALUES
  ((SELECT id FROM lessons WHERE title = 'Morning Yoga' AND status = 'scheduled'),
   (SELECT id FROM users WHERE username = 'carla_m')),
  ((SELECT id FROM lessons WHERE title = 'Morning Yoga' AND status = 'scheduled'),
   (SELECT id FROM users WHERE username = 'diogo_m')),
  ((SELECT id FROM lessons WHERE title = 'HIIT Blast' AND status = 'scheduled'),
   (SELECT id FROM users WHERE username = 'eva_m'));

-- Enroll a member into the past lesson (still scheduled at this point)
INSERT INTO class_enrollments (lesson_id, member_id)
VALUES
  ((SELECT id FROM lessons WHERE title = 'Pilates Core' AND status = 'scheduled'),
   (SELECT id FROM users WHERE username = 'carla_m'));

-- Mark the lesson as completed (now reviews are allowed)
UPDATE lessons
SET status = 'completed'
WHERE title = 'Pilates Core';

-- ---------------------------------------------------------------------------
-- REVIEWS (only for completed group lessons, requires attendance)
-- ---------------------------------------------------------------------------

INSERT INTO reviews (lesson_id, member_id, rating, text)
VALUES
  ((SELECT id FROM lessons WHERE title = 'Pilates Core' AND status = 'completed'),
   (SELECT id FROM users WHERE username = 'carla_m'),
   5,
   'Great session, felt amazing afterwards!');

-- ---------------------------------------------------------------------------
-- PT BOOKINGS (only for scheduled private lessons)
-- ---------------------------------------------------------------------------

INSERT INTO pt_bookings (lesson_id, member_id)
VALUES
  ((SELECT id FROM lessons WHERE kind = 'private' AND status = 'scheduled' LIMIT 1),
   (SELECT id FROM users WHERE username = 'diogo_m'));

-- ---------------------------------------------------------------------------
-- EQUIPMENT (types + items)
-- ---------------------------------------------------------------------------

INSERT INTO zones (code, name, description)
VALUES
  ('cardio',         'Cardio Zone',          'Treadmills, bikes and other cardio machines'),
  ('free_weights',   'Free Weights Zone',    'Dumbbells, benches and free weight equipment'),
  ('machine_weights','Machine Weights Zone', 'Fixed resistance machines'),
  ('stretching',     'Stretching Zone',      'Mobility and stretching equipment'),
  ('bodyweight',     'Bodyweight Zone',      'Pull-up bars, rings and bodyweight stations');

INSERT INTO equipment_types (zone_id, name, description, image_path, image_alt)
VALUES
  ((SELECT id FROM zones WHERE code='cardio'),       'Treadmill',     'Cardio running machine', 'images/treadmill.png', 'treadmill'),
  ((SELECT id FROM zones WHERE code='cardio'),       'Exercise Bike', 'Stationary bike',        NULL,                   NULL),
  ((SELECT id FROM zones WHERE code='free_weights'), 'Bench',         'Weight bench',           NULL,                   NULL);

INSERT INTO equipment_items (equipment_type_id, zone_id, status, purchased_at)
VALUES
  ((SELECT id FROM equipment_types WHERE name='Treadmill'),     (SELECT id FROM zones WHERE code='cardio'),       'available',   datetime('now','-200 day')),
  ((SELECT id FROM equipment_types WHERE name='Treadmill'),     (SELECT id FROM zones WHERE code='cardio'),       'reserved', datetime('now','-180 day')),
  ((SELECT id FROM equipment_types WHERE name='Exercise Bike'), (SELECT id FROM zones WHERE code='cardio'),       'available',   datetime('now','-150 day')),
  ((SELECT id FROM equipment_types WHERE name='Bench'),         (SELECT id FROM zones WHERE code='free_weights'), 'available',   datetime('now','-100 day')),
  ((SELECT id FROM equipment_types WHERE name='Bench'),         (SELECT id FROM zones WHERE code='free_weights'), 'broken',      datetime('now','-90 day'));

-- Link equipment types needed for a lesson (example)
INSERT INTO lesson_equipment (lesson_id, equipment_type_id, duration_minutes, quantity_needed)
VALUES
  ((SELECT id FROM lessons WHERE title='HIIT Blast' AND status='scheduled'),
   (SELECT id FROM equipment_types WHERE name='Exercise Bike'),
   30, 4);

-- ---------------------------------------------------------------------------
-- EQUIPMENT RESERVATIONS (future, no overlap)
-- ---------------------------------------------------------------------------

INSERT INTO equipment_reservations (item_id, member_id, starts_at, ends_at)
VALUES
  ((SELECT ei.id
    FROM equipment_items ei
    JOIN equipment_types et ON et.id = ei.equipment_type_id
    WHERE et.name='Bench' AND ei.status='available'
    LIMIT 1),
   (SELECT id FROM users WHERE username='diogo_m'),
   datetime('now','+1 day','12:00:00'), datetime('now','+1 day','12:30:00'));

-- Trainer can also reserve equipment (as per your rule)
INSERT INTO equipment_reservations (item_id, member_id, starts_at, ends_at)
VALUES
  ((SELECT ei.id
    FROM equipment_items ei
    JOIN equipment_types et ON et.id = ei.equipment_type_id
    WHERE et.name='Treadmill' AND ei.status='available'
    LIMIT 1),
   (SELECT id FROM users WHERE username='ana_t'),
   datetime('now','+1 day','13:00:00'), datetime('now','+1 day','13:30:00'));

-- ---------------------------------------------------------------------------
-- ARTICLES + COMMENTS (optional content feature)
-- ---------------------------------------------------------------------------

INSERT INTO articles (title, text, author_id)
VALUES
  ('Welcome to the Gym', 'We are excited to have you here!', (SELECT id FROM users WHERE username='admin1')),
  ('New Class Schedule', 'Check out the new classes added this week.', (SELECT id FROM users WHERE username='admin1'));

INSERT INTO comments (article_id, member_id, text)
VALUES
  ((SELECT id FROM articles WHERE title='Welcome to the Gym'),
   (SELECT id FROM users WHERE username='carla_m'),
   'Happy to be a member!'),
  ((SELECT id FROM articles WHERE title='New Class Schedule'),
   (SELECT id FROM users WHERE username='eva_m'),
   'Can you add more morning classes?');

COMMIT;


BEGIN TRANSACTION;

-- ---------------------------------------------------------------------------
-- 20 NEW TRAINERS (USERS TABLE)
-- ---------------------------------------------------------------------------
INSERT INTO users (role, name, username, email, phone, password_hash, active)
VALUES
  ('trainer', 'Miguel Silva',      'miguel_s',    'miguel.s@gym.test',    '+351910000011', 'hash_t11', 1),
  ('trainer', 'Beatriz Costa',     'beatriz_c',   'beatriz.c@gym.test',   '+351910000012', 'hash_t12', 1),
  ('trainer', 'João Pereira',      'joao_p',      'joao.p@gym.test',      '+351910000013', 'hash_t13', 1),
  ('trainer', 'Margarida Santos',  'margarida_s', 'margarida.s@gym.test', '+351910000014', 'hash_t14', 1),
  ('trainer', 'Tiago Oliveira',    'tiago_o',     'tiago.o@gym.test',     '+351910000015', 'hash_t15', 1),
  ('trainer', 'Inês Ferreira',     'ines_f',      'ines.f@gym.test',      '+351910000016', 'hash_t16', 1),
  ('trainer', 'Ricardo Rocha',     'ricardo_r',   'ricardo.r@gym.test',   '+351910000017', 'hash_t17', 1),
  ('trainer', 'Catarina Martins',  'catarina_m',  'catarina.m@gym.test',  '+351910000018', 'hash_t18', 1),
  ('trainer', 'Pedro Gomes',       'pedro_g',     'pedro.g@gym.test',     '+351910000019', 'hash_t19', 1),
  ('trainer', 'Sara Lopes',        'sara_l',      'sara.l@gym.test',      '+351910000020', 'hash_t20', 1),
  ('trainer', 'André Sousa',       'andre_s',     'andre.s@gym.test',     '+351910000021', 'hash_t21', 1),
  ('trainer', 'Daniela Carvalho',  'daniela_c',   'daniela.c@gym.test',   '+351910000022', 'hash_t22', 1),
  ('trainer', 'Francisco Melo',    'francisco_m', 'francisco.m@gym.test', '+351910000023', 'hash_t23', 1),
  ('trainer', 'Patrícia Ribeiro',  'patricia_r',  'patricia.r@gym.test',  '+351910000024', 'hash_t24', 1),
  ('trainer', 'Gonçalo Cruz',      'goncalo_c',   'goncalo.c@gym.test',   '+351910000025', 'hash_t25', 1),
  ('trainer', 'Helena Pinto',      'helena_p',    'helena.p@gym.test',    '+351910000026', 'hash_t26', 1),
  ('trainer', 'Nuno Fonseca',      'nuno_f',      'nuno.f@gym.test',      '+351910000027', 'hash_t27', 1),
  ('trainer', 'Rita Almeida',      'rita_a',      'rita.a@gym.test',      '+351910000028', 'hash_t28', 1),
  ('trainer', 'Vasco Duarte',      'vasco_d',     'vasco.d@gym.test',     '+351910000029', 'hash_t29', 1),
  ('trainer', 'Sofia Guerreiro',   'sofia_g',     'sofia.g@gym.test',     '+351910000030', 'hash_t30', 1);

-- ---------------------------------------------------------------------------
-- 20 NEW TRAINERS (TRAINERS TABLE)
-- ---------------------------------------------------------------------------
INSERT INTO trainers (user_id, bio, specializations, certifications)
VALUES
  ((SELECT id FROM users WHERE username = 'miguel_s'),    'Kettlebell enthusiast.', 'Functional, Strength', 'RKC Level 1'),
  ((SELECT id FROM users WHERE username = 'beatriz_c'),   'Dance and rhythm expert.', 'Zumba, Cardio', 'ZIN Certified'),
  ((SELECT id FROM users WHERE username = 'joao_p'),      'Focus on posture and recovery.', 'Pilates, Rehab', 'Stott Pilates'),
  ((SELECT id FROM users WHERE username = 'margarida_s'), 'Yoga for mindfulness.', 'Yoga, Meditation', 'RYT-200'),
  ((SELECT id FROM users WHERE username = 'tiago_o'),     'High performance coach.', 'Crossfit, HIIT', 'CF-L2'),
  ((SELECT id FROM users WHERE username = 'ines_f'),      'Bodyweight training specialist.', 'Calisthenics', 'WCO Level 1'),
  ((SELECT id FROM users WHERE username = 'ricardo_r'),   'Martial arts background.', 'Boxing, Kickboxing', 'WAKO Certified'),
  ((SELECT id FROM users WHERE username = 'catarina_m'),  'Passionate about outdoor sports.', 'Running, Trail', 'Athletics Coach'),
  ((SELECT id FROM users WHERE username = 'pedro_g'),     'Strength and conditioning.', 'Powerlifting', 'IPF Level 1'),
  ((SELECT id FROM users WHERE username = 'sara_l'),      'Swimming and aqua-fitness.', 'Swimming, Aqua-gym', 'ASCA Level 2'),
  ((SELECT id FROM users WHERE username = 'andre_s'),     'Senior fitness specialist.', 'Mobility, Longevity', 'NASM-SFS'),
  ((SELECT id FROM users WHERE username = 'daniela_c'),   'Pre and postnatal fitness.', 'Prenatal, Postnatal', 'FitFor2 Certified'),
  ((SELECT id FROM users WHERE username = 'francisco_m'), 'Indoor cycling pro.', 'Spinning', 'Schwinn Gold'),
  ((SELECT id FROM users WHERE username = 'patricia_r'),  'Weight loss transformation.', 'Nutrition, Cardio', 'Precision Nutrition L1'),
  ((SELECT id FROM users WHERE username = 'goncalo_c'),   'Basketball specialized coach.', 'Agility, Plyometrics', 'NSCA-CSCS'),
  ((SELECT id FROM users WHERE username = 'helena_p'),    'Barre and flexibility.', 'Barre, Ballet', 'IBA Certified'),
  ((SELECT id FROM users WHERE username = 'nuno_f'),      'Former professional rugby player.', 'Strength, Team Sports', 'World Rugby L2'),
  ((SELECT id FROM users WHERE username = 'rita_a'),      'TRX and suspension expert.', 'Suspension Training', 'TRX Qualified'),
  ((SELECT id FROM users WHERE username = 'vasco_d'),     'Rowing and endurance.', 'Rowing, Cardio', 'Concept2 Instructor'),
  ((SELECT id FROM users WHERE username = 'sofia_g'),     'Holistic health coach.', 'Yoga, Wellness', 'Integrative Health Cert');

COMMIT;

