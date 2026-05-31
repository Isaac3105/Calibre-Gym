PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- ---------------------------------------------------------------------------
-- PLANS
-- ---------------------------------------------------------------------------

-- Plan codes must match init.sql triggers (e.g. equipment eligibility uses gold, platinum).
INSERT INTO plans (code, name, monthly_fee_cents, max_active_bookings, max_classes_per_week, max_concurrent_equipment_reservations)
VALUES
  ('silver',   'Silver',   1999, 1,  3, 0),
  ('gold',     'Gold',     2999, 5,  7, 2),
  ('platinum', 'Platinum', 3999, 999999, 999999, 5);

-- ---------------------------------------------------------------------------
-- USERS (12 Users: 2 Admins, 4 Trainers, 6 Members)
-- ---------------------------------------------------------------------------

-- password_hash: bcrypt (PASSWORD_DEFAULT). Plain passwords unchanged for dev logins (admin123, trainer1, member12, etc.).
INSERT INTO users (id, role, name, username, email, phone, password_hash, photo_path, active)
VALUES
  (1, 'admin',   'Admin One',       'admin1',    'admin1@gym.test',   '+351900000001', '$2y$10$E4okgI.g.rJ/jo2Oc/LUcOy8E6jgOL7ZA1xoyx.uDfFFxKMOMKiF2', 'user_1_1717000000.jpeg', 1),
  (2, 'admin',   'Admin Two',       'admin2',    'admin2@gym.test',   '+351900000002', '$2y$10$PDJTCrSOdzCSo2IbNH6FbOKFJyZOeel6Ms69OWLa8ICtKAST9lyce', 'user_2_1717000000.jpeg', 1),
  (3, 'trainer', 'Matilde Dias e Monteiro',       'matildemonteiroo_',     'matildediasmonteiro94@gmail.com', '+351900000003', '$2y$10$jB4rXyaIoEYaDURgSPhPoOwwqpIWEuMAL6qVr1YwozWx7WgUt6FZu', 'user_3_1717000000.png', 1),
  (4, 'trainer', 'Lucas Jacinto Mitt',     'lucas_j',   'lucas@gym.test',    '+351900000004', '$2y$10$UMJ0MUwNddTfAxMIERHES.jHet/q74oXuxX5A1IrmhVwE3CSXTBzS', 'user_4_1717000000.png', 1),
  (5, 'trainer', 'Miguel Pereira',   'miguel_t',  'miguel@gym.test',   '+351900000005', '$2y$10$3C5H6g8sQ1IxBSvsITfez.Lp3WkHEDK8g0eZFJSonQE658riCWy7W', 'user_5_1717000000.jpeg', 1),
  (6, 'trainer', 'Sofia Costa',      'sofia_t',   'sofia@gym.test',    '+351900000006', '$2y$10$9W.GcO/hBLFp7MKO71ExRe2gfVFhEtl8PUJie3rWyxF7BlfqzWY62', 'user_6_1717000000.jpeg', 1),
  (7, 'member',  'Carla Costa',      'carla_m',   'carla@gym.test',    '+351900000007', '$2y$10$c7HlChknG/ALoi/dOJWbqedPiXXJ8oY1W0sv7QLZsU/d/KTQl0MvK', 'user_7_1717000000.jpeg', 1),
  (8, 'member',  'Diogo Ferreira',   'diogo_m',   'diogo@gym.test',    '+351900000008', '$2y$10$VVnx90rXdCV73USgQQPod.GLMGEEZWaO.WYylmtIppINtRr44qPCe', 'user_8_1717000000.jpeg', 1),
  (9, 'member',  'Eva Martins',      'eva_m',     'eva@gym.test',      '+351900000009', '$2y$10$LEtSEgPzR1s2m.l9ORICG.8UBNluOpW0jLQU9MuDbNSSXCtAIlpJ2', 'user_9_1717000000.jpeg', 1),
  (10, 'member', 'Fabio Rocha',      'fabio_m',   'fabio@gym.test',    '+351900000010', '$2y$10$tuU7fceKzLMOnahypBxH7.tqNRmI.VaTuIXhrF9U8SiQ0FbIhlRvG', 'user_10_1717000000.jpeg', 1),
  (11, 'member', 'Gina Sousa',       'gina_m',    'gina@gym.test',     '+351900000011', '$2y$10$cD83ApSPG1pwVj0cz32f5OjGQ9KG0pnEBXcBESwPyVw7cVLhq2kr.', 'user_11_1717000000.jpeg', 1),
  (12, 'member', 'Hugo Lima',        'hugo_m',    'hugo@gym.test',     '+351900000012', '$2y$10$uCd5Wm5dpBLbI5N3sd1cpe5PRlhpNY5Hpj9qgjh06/5N1Rkx4oAyK', 'user_12_1717000000.jpeg', 1);

-- ---------------------------------------------------------------------------
-- TRAINERS / MEMBERS (role-specific tables)
-- ---------------------------------------------------------------------------

INSERT INTO trainers (user_id, bio, specializations, certifications)
VALUES
  (3, 'Former athlete focused on mobility and strength.', 'Yoga, Mobility, Strength', 'CPR; Functional Training L1'),
  (4, 'Powerlifting coach. Focused on lifting heavy, hitting PRs, and mastering the squat, bench, and deadlift.', 'Powerlifting, Heavy Strength Training, Olympic Lifting', 'IPF Coach Level 2, Westside Barbell Specialist'),
  (5, 'Kettlebell enthusiast and strength coach.', 'Functional, Strength', 'RKC Level 1'),
  (6, 'Focus on posture, core alignment and recovery.', 'Pilates, Rehab', 'Stott Pilates');

INSERT INTO members (user_id, plan_id)
VALUES
  (7, (SELECT id FROM plans WHERE code = 'silver')),
  (8, (SELECT id FROM plans WHERE code = 'gold')),
  (9, (SELECT id FROM plans WHERE code = 'platinum')),
  (10, (SELECT id FROM plans WHERE code = 'silver')),
  (11, (SELECT id FROM plans WHERE code = 'gold')),
  (12, (SELECT id FROM plans WHERE code = 'platinum'));

-- ---------------------------------------------------------------------------
-- LESSONS (group/private)
-- ---------------------------------------------------------------------------

INSERT INTO lesson_types (type, short, description, image) VALUES
(
  'Yoga & Mindfulness', 
  'YM', 
  'A centering mind-body class focusing on breath control, flexibility, and fluid movement patterns. Perfect for recovery, core stabilization, and reducing everyday stress.',
  'YM.png'
),
(
  'HIIT Blast', 
  'HB', 
  'High-Intensity Interval Training designed to spike your heart rate and torch calories. Utilizes explosive functional movements, kettlebells, and bodyweight exercises with short rest periods.',
  'HB.png'
),
(
  'Indoor Spinning', 
  'IS', 
  'An immersive, high-energy cardio endurance workout set to rhythm-driven playlists. Features simulated climbs, sprints, and interval tracks tailored to challenge all fitness levels.',
  'IS.png'
),
(
  'Strength & Conditioning', 
  'SC', 
  'Focuses on fundamental compound movements—squats, deadlifts, and presses—to build lean muscle mass, improve bone density, and perfect your heavy lifting mechanics.',
  'SC.png'
),
(
  'Pilates Reformer', 
  'PR', 
  'Low-impact resistance training that targets deep core muscles, pelvic alignment, and overall muscular balance. Enhances postural control and fine-tunes total-body stability.',
  'PR.png'
),
(
  'Kickboxing Basics', 
  'KB', 
  'A dynamic, martial-arts-inspired cardio workout teaching correct striking, kicking, and footwork techniques. Great for agility, coordination, and building upper body endurance.',
  'KB.png'
);

-- Scheduled group lessons (future)
INSERT INTO lessons (id, kind, title, description, type_id, trainer_id, starts_at, ends_at, capacity, location, status)
VALUES
  -- YOGA & MINDFULNESS (Trainer: Sofia Costa - ID 6)
  (1, 'group', 'Morning Yoga', 'Flowing yoga sequence matching movement to breath.', 
    (SELECT id FROM lesson_types WHERE type = 'Yoga & Mindfulness'),
    6,
    datetime('now', '+1 day', 'start of day', '+18 hours'), 
    datetime('now', '+1 day', 'start of day', '+19 hours'),
    15, 'Studio A', 'scheduled'),

  (2, 'group', 'Mindful Alignment', 'Focus on breath control and core stabilization.', 
    (SELECT id FROM lesson_types WHERE type = 'Yoga & Mindfulness'),
    6,
    datetime('now', '+3 days', 'start of day', '+09 hours'), 
    datetime('now', '+3 days', 'start of day', '+10 hours'),
    12, 'Studio A', 'scheduled'),

  -- HIIT BLAST (Trainer: Bruno Santos - ID 4)
  (3, 'group', 'HIIT Blast', '20 seconds work, 10 seconds rest intervals targeting max fat burn.', 
    (SELECT id FROM lesson_types WHERE type = 'HIIT Blast'),
    4,
    datetime('now', '+1 day', 'start of day', '+12 hours'), 
    datetime('now', '+1 day', 'start of day', '+13 hours'),
    10, 'Studio B', 'scheduled'),

  (4, 'group', 'Metabolic Shred', 'Explosive functional movements with kettlebells.', 
    (SELECT id FROM lesson_types WHERE type = 'HIIT Blast'),
    4,
    datetime('now', '+4 days', 'start of day', '+17 hours'), 
    datetime('now', '+4 days', 'start of day', '+18 hours'),
    10, 'Studio B', 'scheduled'),

  -- INDOOR SPINNING (Trainer: Bruno Santos - ID 4)
  (5, 'group', 'Rhythm Mountain Climb', 'Rhythm-driven simulated climbs and intense resistance intervals.', 
    (SELECT id FROM lesson_types WHERE type = 'Indoor Spinning'),
    4,
    datetime('now', '+2 days', 'start of day', '+08 hours'), 
    datetime('now', '+2 days', 'start of day', '+09 hours'),
    20, 'Cycling Studio', 'scheduled'),

  (6, 'group', 'Sprint Intervals', 'High-energy cardio endurance tracks built around top-speed intervals.', 
    (SELECT id FROM lesson_types WHERE type = 'Indoor Spinning'),
    4,
    datetime('now', '+5 days', 'start of day', '+19 hours'), 
    datetime('now', '+5 days', 'start of day', '+20 hours'),
    20, 'Cycling Studio', 'scheduled'),

  -- STRENGTH & CONDITIONING (Trainer: Miguel Pereira - ID 5)
  (7, 'group', 'Barbell Compound Power', 'Perfecting mechanics for compound movements: squats and deadlifts.', 
    (SELECT id FROM lesson_types WHERE type = 'Strength & Conditioning'),
    5,
    datetime('now', '+2 days', 'start of day', '+11 hours'), 
    datetime('now', '+2 days', 'start of day', '+12 hours'),
    12, 'Main Gym Floor', 'scheduled'),

  (8, 'group', 'Kettlebell Strength Circuit', 'Building lean mass using heavy kettlebell circuits.', 
    (SELECT id FROM lesson_types WHERE type = 'Strength & Conditioning'),
    5,
    datetime('now', '+4 days', 'start of day', '+15 hours'), 
    datetime('now', '+4 days', 'start of day', '+16 hours'),
    15, 'Functional Zone', 'scheduled'),

  -- PILATES REFORMER (Trainer: Sofia Costa - ID 6)
  (9, 'group', 'Postural Alignment', 'Low-impact resistance training focusing on core mechanics and pelvis setup.', 
    (SELECT id FROM lesson_types WHERE type = 'Pilates Reformer'),
    6,
    datetime('now', '+3 days', 'start of day', '+10 hours'), 
    datetime('now', '+3 days', 'start of day', '+11 hours'),
    8, 'Pilates Room', 'scheduled'),

  (10, 'group', 'Total-Body Stability', 'Deep muscle activation strategies to optimize total stability loops.', 
    (SELECT id FROM lesson_types WHERE type = 'Pilates Reformer'),
    6,
    datetime('now', '+6 days', 'start of day', '+16 hours'), 
    datetime('now', '+6 days', 'start of day', '+17 hours'),
    8, 'Pilates Room', 'scheduled'),

  -- KICKBOXING BASICS (Trainer: Ana Silva - ID 3)
  (11, 'group', 'Striking & Footwork 101', 'Cardio workout targeting proper punching, kicking, and movement loops.', 
    (SELECT id FROM lesson_types WHERE type = 'Kickboxing Basics'),
    3,
    datetime('now', '+2 days', 'start of day', '+18 hours'), 
    datetime('now', '+2 days', 'start of day', '+19 hours'),
    12, 'Combat Ring Zone', 'scheduled'),

  (12, 'group', 'Agility & Coordination Drills', 'High-tempo combos that push stamina boundaries and upper endurance.', 
    (SELECT id FROM lesson_types WHERE type = 'Kickboxing Basics'),
    3,
    datetime('now', '+5 days', 'start of day', '+12 hours'), 
    datetime('now', '+5 days', 'start of day', '+13 hours'),
    12, 'Combat Ring Zone', 'scheduled'),
    
  -- Group lesson (past) for completed / review (Trainer: Ana Silva - ID 3)
  (13, 'group', 'Pilates Core', 'Core strength and posture.', 
    (SELECT id FROM lesson_types WHERE type = 'Pilates Reformer'),
    3,
    datetime('now', '-2 days', 'start of day', '+17 hours'), 
    datetime('now', '-2 days', 'start of day', '+18 hours'),
    12, 'Studio A', 'scheduled'),

  -- Scheduled private lesson (future) for PT booking (Trainer: Bruno Santos - ID 4)
  (14, 'private', 'PT Session', '1-on-1 coaching session.', 
    (SELECT id FROM lesson_types WHERE type = 'Strength & Conditioning'),
    4,
    datetime('now', '+3 days', 'start of day', '+11 hours'), 
    datetime('now', '+3 days', 'start of day', '+12 hours'),
    NULL, 'PT Room', 'scheduled');

-- ---------------------------------------------------------------------------
-- CLASS ENROLLMENTS
-- ---------------------------------------------------------------------------

INSERT INTO class_enrollments (lesson_id, member_id)
VALUES
  ((SELECT id FROM lessons WHERE title = 'Morning Yoga' AND status = 'scheduled'), 7),
  ((SELECT id FROM lessons WHERE title = 'Morning Yoga' AND status = 'scheduled'), 8),
  ((SELECT id FROM lessons WHERE title = 'HIIT Blast' AND status = 'scheduled'), 9),
  ((SELECT id FROM lessons WHERE title = 'Pilates Core' AND status = 'scheduled'), 7);

-- Mark the past lesson as completed
UPDATE lessons
SET status = 'completed'
WHERE title = 'Pilates Core';

-- ---------------------------------------------------------------------------
-- REVIEWS
-- ---------------------------------------------------------------------------

INSERT INTO reviews (lesson_id, member_id, rating, text)
VALUES
  ((SELECT id FROM lessons WHERE title = 'Pilates Core' AND status = 'completed'), 7, 5, 'Great session, felt amazing afterwards!');

-- ---------------------------------------------------------------------------
-- PT BOOKINGS
-- ---------------------------------------------------------------------------

INSERT INTO pt_bookings (lesson_id, member_id)
VALUES
  ((SELECT id FROM lessons WHERE kind = 'private' AND status = 'scheduled' LIMIT 1), 8);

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
  ((SELECT id FROM zones WHERE code='cardio'),       'Treadmill',     'Cardio running machine', 'treadmill.png', 'treadmill'),
  ((SELECT id FROM zones WHERE code='cardio'),       'Exercise Bike', 'Stationary bike',        NULL,                   NULL),
  ((SELECT id FROM zones WHERE code='free_weights'), 'Bench',         'Weight bench',           NULL,                   NULL);

INSERT INTO equipment_items (equipment_type_id, zone_id, status, purchased_at)
VALUES
  ((SELECT id FROM equipment_types WHERE name='Treadmill'),     (SELECT id FROM zones WHERE code='cardio'),       'available',   datetime('now','-200 day')),
  ((SELECT id FROM equipment_types WHERE name='Treadmill'),     (SELECT id FROM zones WHERE code='cardio'),       'reserved',    datetime('now','-180 day')),
  ((SELECT id FROM equipment_types WHERE name='Exercise Bike'), (SELECT id FROM zones WHERE code='cardio'),       'available',   datetime('now','-150 day')),
  ((SELECT id FROM equipment_types WHERE name='Bench'),         (SELECT id FROM zones WHERE code='free_weights'), 'available',   datetime('now','-100 day')),
  ((SELECT id FROM equipment_types WHERE name='Bench'),         (SELECT id FROM zones WHERE code='free_weights'), 'broken',      datetime('now','-90 day'));

-- Link equipment types needed for a lesson
INSERT INTO lesson_equipment (lesson_id, equipment_type_id, duration_minutes, quantity_needed)
VALUES
  ((SELECT id FROM lessons WHERE title='HIIT Blast' AND status='scheduled'),
   (SELECT id FROM equipment_types WHERE name='Exercise Bike'),
   30, 4);

-- ---------------------------------------------------------------------------
-- EQUIPMENT RESERVATIONS
-- ---------------------------------------------------------------------------

INSERT INTO equipment_reservations (item_id, member_id, starts_at, ends_at)
VALUES
  ((SELECT ei.id
    FROM equipment_items ei
    JOIN equipment_types et ON et.id = ei.equipment_type_id
    WHERE et.name='Bench' AND ei.status='available'
    LIMIT 1),
   8,
   datetime('now','+1 day','12:00:00'), datetime('now','+1 day','12:30:00'));

INSERT INTO equipment_reservations (item_id, member_id, starts_at, ends_at)
VALUES
  ((SELECT ei.id
    FROM equipment_items ei
    JOIN equipment_types et ON et.id = ei.equipment_type_id
    WHERE et.name='Treadmill' AND ei.status='available'
    LIMIT 1),
   3,
   datetime('now','+1 day','13:00:00'), datetime('now','+1 day','13:30:00'));

-- ---------------------------------------------------------------------------
-- ARTICLES + COMMENTS
-- ---------------------------------------------------------------------------

INSERT INTO articles (title, text, author_id)
VALUES
  ('Welcome to the Gym', 'We are excited to have you here!', 1),
  ('New Class Schedule', 'Check out the new classes added this week.', 1);

INSERT INTO comments (article_id, member_id, text)
VALUES
  ((SELECT id FROM articles WHERE title='Welcome to the Gym'), 7, 'Happy to be a member!'),
  ((SELECT id FROM articles WHERE title='New Class Schedule'), 9, 'Can you add more morning classes?');

COMMIT;
