PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- ---------------------------------------------------------------------------
-- PLANS
-- ---------------------------------------------------------------------------

INSERT INTO plans (code, name, monthly_fee_cents, max_active_bookings, max_classes_per_week)
VALUES
  ('cabo',      'Cabo',      1999, 1,  3),
  ('sargento',  'Sargento',  2999, 5,  7),
  ('almirante', 'Almirante', 3999, 999999, NULL);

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

INSERT INTO equipment_types (name, description, image_path, image_alt)
VALUES
  ('Treadmill',     'Cardio running machine', 'images/treadmill.png', 'treadmill'),
  ('Exercise Bike', 'Stationary bike',        NULL,                   NULL),
  ('Bench',         'Weight bench',           NULL,                   NULL);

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
   (SELECT id FROM users WHERE username='carla_m'),
   datetime('now','+1 day','12:00'), datetime('now','+1 day','12:30'));

-- Trainer can also reserve equipment (as per your rule)
INSERT INTO equipment_reservations (item_id, member_id, starts_at, ends_at)
VALUES
  ((SELECT ei.id
    FROM equipment_items ei
    JOIN equipment_types et ON et.id = ei.equipment_type_id
    WHERE et.name='Treadmill' AND ei.status='available'
    LIMIT 1),
   (SELECT id FROM users WHERE username='ana_t'),
   datetime('now','+1 day','13:00'), datetime('now','+1 day','13:30'));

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

