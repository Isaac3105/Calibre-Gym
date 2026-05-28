PRAGMA foreign_keys = ON;

-- USERS / AUTH ---------------------------------------------------------------

CREATE TABLE users (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  role          TEXT NOT NULL CHECK (role IN ('member','trainer','admin')),
  name          TEXT NOT NULL,
  username      TEXT NOT NULL UNIQUE,
  email         TEXT NOT NULL UNIQUE,
  phone         TEXT,
  password_hash TEXT NOT NULL,
  photo_path    TEXT,
  active        INTEGER NOT NULL DEFAULT 1 CHECK (active IN (0,1)),
  created_at    TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at    TEXT
);

CREATE TABLE trainers (
  user_id         INTEGER PRIMARY KEY,
  bio             TEXT,
  specializations TEXT,   -- (se quiserem normalizar, criar tabela trainer_specializations)
  certifications  TEXT,
  max_concurrent_equipment_reservations INTEGER NOT NULL DEFAULT 10
    CHECK (max_concurrent_equipment_reservations >= 0),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ADMIN REQUESTS (for approval of trainer/admin signups) --------------------

CREATE TABLE requests (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id       INTEGER NOT NULL UNIQUE,
  request_type  TEXT NOT NULL CHECK (request_type IN ('signUpTrainer','signUpAdmin')),
  status        TEXT NOT NULL DEFAULT 'pending' CHECK (status IN ('pending','approved','rejected')),
  rejection_reason TEXT,
  requested_at  TEXT NOT NULL DEFAULT (datetime('now')),
  reviewed_at   TEXT,
  reviewed_by   INTEGER,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (reviewed_by) REFERENCES users(id)
);

-- MEMBERSHIP PLANS -----------------------------------------------------------

CREATE TABLE plans (
  id              INTEGER PRIMARY KEY AUTOINCREMENT,
  code            TEXT NOT NULL UNIQUE,          -- 'cabo' | 'sargento' | 'almirante'
  name            TEXT NOT NULL,
  monthly_fee_cents INTEGER NOT NULL CHECK (monthly_fee_cents >= 0),
  max_active_bookings INTEGER NOT NULL,          -- 1 | 5 | -1 (ou use NULL) para ilimitado
  max_classes_per_week INTEGER,                  -- NULL = ilimitado (ou definam)
  max_concurrent_equipment_reservations INTEGER NOT NULL DEFAULT 0
    CHECK (max_concurrent_equipment_reservations >= 0),  -- 0 = no equipment reservations; Sargento/Almirante > 0
  created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE members (
  user_id   INTEGER PRIMARY KEY,
  plan_id   INTEGER NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (plan_id) REFERENCES plans(id)
);

-- LESSONS (Group + Private) --------------------------------------------------

CREATE TABLE lesson_types (
  id              INTEGER PRIMARY KEY AUTOINCREMENT,
  type            TEXT NOT NULL UNIQUE, -- yoga/spinning/hiit/...
  short           TEXT NOT NULL UNIQUE,
  description     TEXT,
  image           TEXT,
  created_at      TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE lessons (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  kind          TEXT NOT NULL CHECK (kind IN ('group','private')),
  title         TEXT NOT NULL,
  description   TEXT,
  type_id       INTEGER NOT NULL,                   
  trainer_id    INTEGER NOT NULL,                -- dono/atribuído
  starts_at     TEXT NOT NULL,                   -- ISO datetime
  ends_at       TEXT NOT NULL,
  capacity      INTEGER,                         -- obrigatório para group; NULL para private
  location      TEXT,
  status        TEXT NOT NULL DEFAULT 'scheduled' CHECK (status IN ('scheduled','cancelled','completed')),
  created_at    TEXT NOT NULL DEFAULT (datetime('now')),

  FOREIGN KEY (trainer_id) REFERENCES users(id),
  FOREIGN KEY (type_id) REFERENCES lesson_types(id),

  CHECK (ends_at > starts_at),
  CHECK (
    (kind = 'group' AND capacity IS NOT NULL AND capacity > 0)
    OR
    (kind = 'private' AND capacity IS NULL)
  )
);

-- Enrollments em aulas de grupo
CREATE TABLE class_enrollments (
  lesson_id     INTEGER NOT NULL,
  member_id     INTEGER NOT NULL,
  enrolled_at   TEXT NOT NULL DEFAULT (datetime('now')),
  cancelled_at  TEXT,

  PRIMARY KEY (lesson_id, member_id),
  FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Reviews (apenas para aulas de grupo, após "completed")
CREATE TABLE reviews (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  lesson_id   INTEGER NOT NULL,
  member_id   INTEGER NOT NULL,
  rating      INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
  text        TEXT,
  created_at  TEXT NOT NULL DEFAULT (datetime('now')),

  FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE,

  UNIQUE (lesson_id, member_id)
);

-- Personal training bookings (aulas privadas)
CREATE TABLE pt_bookings (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  lesson_id   INTEGER NOT NULL UNIQUE,          -- cada private lesson gera no máximo 1 booking
  member_id   INTEGER NOT NULL,
  created_at  TEXT NOT NULL DEFAULT (datetime('now')),
  cancelled_at TEXT,

  FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE
);

-- EQUIPMENT ------------------------------------------------------------------

CREATE TABLE zones (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  code        TEXT NOT NULL UNIQUE,              -- 'cardio', 'free_weights', ...
  name        TEXT NOT NULL UNIQUE,
  description TEXT
);

CREATE TABLE equipment_types (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  zone_id     INTEGER NOT NULL,                 -- home zone for this type (Bench → free weights, etc.)
  name        TEXT NOT NULL UNIQUE,             -- "Treadmill"
  description TEXT,
  image_path  TEXT,                            -- filename under images/equipment/ (e.g. treadmill.png); legacy paths like images/treadmill.png are normalized in PHP
  image_alt   TEXT,                             -- e.g. 'treadmill'
  FOREIGN KEY (zone_id) REFERENCES zones(id) ON DELETE CASCADE
);

CREATE TABLE equipment_items (
  id               INTEGER PRIMARY KEY AUTOINCREMENT,
  equipment_type_id INTEGER NOT NULL,
  zone_id           INTEGER,                    -- NULL = unknown/unassigned
  status           TEXT NOT NULL CHECK (status IN ('available','reserved','broken')),
  purchased_at      TEXT,
  FOREIGN KEY (equipment_type_id) REFERENCES equipment_types(id) ON DELETE CASCADE,
  FOREIGN KEY (zone_id) REFERENCES zones(id) ON DELETE SET NULL
);

-- (Opcional extra) reserva de equipamento por slot
CREATE TABLE equipment_reservations (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  item_id    INTEGER NOT NULL,
  member_id  INTEGER NOT NULL,
  starts_at  TEXT NOT NULL,
  ends_at    TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  cancelled_at TEXT,

  FOREIGN KEY (item_id) REFERENCES equipment_items(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE,
  CHECK (ends_at > starts_at)
);

-- Equipamento necessário/recomendado para uma aula (o vosso LessonEquipment)
CREATE TABLE lesson_equipment (
  lesson_id        INTEGER NOT NULL,
  equipment_type_id INTEGER NOT NULL,
  duration_minutes INTEGER,
  quantity_needed  INTEGER NOT NULL DEFAULT 1 CHECK (quantity_needed > 0),

  PRIMARY KEY (lesson_id, equipment_type_id),
  FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
  FOREIGN KEY (equipment_type_id) REFERENCES equipment_types(id) ON DELETE CASCADE
);

-- CONTENT (Articles/Comments) ------------------------------------------------

CREATE TABLE articles (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  title      TEXT NOT NULL,
  text       TEXT NOT NULL,
  author_id  INTEGER NOT NULL, -- admin (ou trainer) se quiserem
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (author_id) REFERENCES users(id)
);

CREATE TABLE comments (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  article_id INTEGER NOT NULL,
  member_id  INTEGER NOT NULL,
  text       TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),

  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
  FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE
);

-- TRIGGERS (Business rules / role restrictions) ------------------------------

-- Lessons: trainer_id must point to an ACTIVE trainer/admin account
CREATE TRIGGER trg_lessons_trainer_must_be_trainerFeq
BEFORE INSERT ON lessons
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM users u
        WHERE u.id = NEW.trainer_id
          AND u.active = 1
          AND u.role IN ('trainer','admin')
      )
      THEN RAISE(ABORT, 'lessons.trainer_id must be an active trainer/admin')
    END;
END;

CREATE TRIGGER trg_lessons_trainer_must_be_trainer_update
BEFORE UPDATE OF trainer_id ON lessons
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM users u
        WHERE u.id = NEW.trainer_id
          AND u.active = 1
          AND u.role IN ('trainer','admin')
      )
      THEN RAISE(ABORT, 'lessons.trainer_id must be an active trainer/admin')
    END;
END;

-- Enrollments: member_id must point to an ACTIVE member account
CREATE TRIGGER trg_enrollment_member_must_be_member
BEFORE INSERT ON class_enrollments
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM users u
        WHERE u.id = NEW.member_id
          AND u.active = 1
          AND u.role = 'member'
      )
      THEN RAISE(ABORT, 'class_enrollments.member_id must be an active member')
    END;
END;

-- Enrollments: only allowed for GROUP lessons in SCHEDULED status
CREATE TRIGGER trg_enrollment_only_for_group_lessons
BEFORE INSERT ON class_enrollments
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM lessons l
        WHERE l.id = NEW.lesson_id
          AND l.kind = 'group'
          AND l.status = 'scheduled'
      )
      THEN RAISE(ABORT, 'enrollment only allowed for scheduled group lessons')
    END;
END;

-- Enrollments: enforce lesson capacity (counts only active enrollments)
CREATE TRIGGER trg_enrollment_respects_capacity
BEFORE INSERT ON class_enrollments
BEGIN
  SELECT
    CASE
      WHEN (
        SELECT COUNT(*)
        FROM class_enrollments ce
        WHERE ce.lesson_id = NEW.lesson_id
          AND ce.cancelled_at IS NULL
      ) >= (
        SELECT l.capacity
        FROM lessons l
        WHERE l.id = NEW.lesson_id
      )
      THEN RAISE(ABORT, 'class is full')
    END;
END;

-- Reviews: member_id must point to an ACTIVE member account
CREATE TRIGGER trg_review_member_must_be_member
BEFORE INSERT ON reviews
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM users u
        WHERE u.id = NEW.member_id
          AND u.active = 1
          AND u.role = 'member'
      )
      THEN RAISE(ABORT, 'reviews.member_id must be an active member')
    END;
END;

-- Reviews: only allowed for COMPLETED GROUP lessons
CREATE TRIGGER trg_review_only_for_completed_group_lessons
BEFORE INSERT ON reviews
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM lessons l
        WHERE l.id = NEW.lesson_id
          AND l.kind = 'group'
          AND l.status = 'completed'
      )
      THEN RAISE(ABORT, 'reviews only allowed for completed group lessons')
    END;
END;

-- Reviews: member must have attended (active enrollment)
CREATE TRIGGER trg_review_requires_attendance
BEFORE INSERT ON reviews
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM class_enrollments ce
        WHERE ce.lesson_id = NEW.lesson_id
          AND ce.member_id = NEW.member_id
          AND ce.cancelled_at IS NULL
      )
      THEN RAISE(ABORT, 'review requires active enrollment')
    END;
END;

-- PT bookings: member_id must point to an ACTIVE member account
CREATE TRIGGER trg_pt_booking_member_must_be_member
BEFORE INSERT ON pt_bookings
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM users u
        WHERE u.id = NEW.member_id
          AND u.active = 1
          AND u.role = 'member'
      )
      THEN RAISE(ABORT, 'pt_bookings.member_id must be an active member')
    END;
END;

-- PT bookings: only allowed for PRIVATE lessons in SCHEDULED status
CREATE TRIGGER trg_pt_booking_only_for_private_lessons
BEFORE INSERT ON pt_bookings
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM lessons l
        WHERE l.id = NEW.lesson_id
          AND l.kind = 'private'
          AND l.status = 'scheduled'
      )
      THEN RAISE(ABORT, 'pt booking only allowed for scheduled private lessons')
    END;
END;

-- Equipment reservations: only active trainers, or active members on Sargento/Almirante plans
CREATE TRIGGER trg_equipment_reservation_actor_eligible
BEFORE INSERT ON equipment_reservations
BEGIN
  SELECT
    CASE
      WHEN NOT EXISTS (
        SELECT 1
        FROM users u
        WHERE u.id = NEW.member_id
          AND u.active = 1
          AND (
            u.role = 'trainer'
            OR (
              u.role = 'member'
              AND EXISTS (
                SELECT 1
                FROM members m
                JOIN plans p ON p.id = m.plan_id
                WHERE m.user_id = u.id
                  AND p.code IN ('sargento', 'almirante')
              )
            )
          )
      )
      THEN RAISE(ABORT, 'equipment reservation not allowed for this account or plan')
    END;
END;

-- Equipment reservations: per-user concurrent cap (overlap with NEW window; trainers from trainers.max_concurrent_equipment_reservations, members from plans). Skipped when limit is 0 so eligibility trigger reports plan errors.
CREATE TRIGGER trg_equipment_reservation_user_concurrency_cap_insert
BEFORE INSERT ON equipment_reservations
WHEN NEW.cancelled_at IS NULL
AND (
  SELECT CASE u.role
    WHEN 'trainer' THEN COALESCE((
      SELECT t.max_concurrent_equipment_reservations
      FROM trainers t
      WHERE t.user_id = NEW.member_id
    ), 0)
    ELSE COALESCE((
      SELECT p.max_concurrent_equipment_reservations
      FROM members m
      JOIN plans p ON p.id = m.plan_id
      WHERE m.user_id = NEW.member_id
    ), 0)
  END
  FROM users u
  WHERE u.id = NEW.member_id
) > 0
BEGIN
  SELECT
    CASE
      WHEN (
        SELECT COUNT(*)
        FROM equipment_reservations er
        WHERE er.member_id = NEW.member_id
          AND er.cancelled_at IS NULL
          AND datetime(NEW.starts_at) < datetime(er.ends_at)
          AND datetime(NEW.ends_at) > datetime(er.starts_at)
      ) >= (
        SELECT CASE u.role
          WHEN 'trainer' THEN COALESCE((
            SELECT t.max_concurrent_equipment_reservations
            FROM trainers t
            WHERE t.user_id = NEW.member_id
          ), 0)
          ELSE COALESCE((
            SELECT p.max_concurrent_equipment_reservations
            FROM members m
            JOIN plans p ON p.id = m.plan_id
            WHERE m.user_id = NEW.member_id
          ), 0)
        END
        FROM users u
        WHERE u.id = NEW.member_id
      )
      THEN RAISE(ABORT, 'equipment reservation exceeds per-user concurrent limit')
    END;
END;

CREATE TRIGGER trg_equipment_reservation_user_concurrency_cap_update
BEFORE UPDATE OF starts_at, ends_at, cancelled_at, member_id ON equipment_reservations
FOR EACH ROW
WHEN NEW.cancelled_at IS NULL
AND (
  SELECT CASE u.role
    WHEN 'trainer' THEN COALESCE((
      SELECT t.max_concurrent_equipment_reservations
      FROM trainers t
      WHERE t.user_id = NEW.member_id
    ), 0)
    ELSE COALESCE((
      SELECT p.max_concurrent_equipment_reservations
      FROM members m
      JOIN plans p ON p.id = m.plan_id
      WHERE m.user_id = NEW.member_id
    ), 0)
  END
  FROM users u
  WHERE u.id = NEW.member_id
) > 0
BEGIN
  SELECT
    CASE
      WHEN (
        SELECT COUNT(*)
        FROM equipment_reservations er
        WHERE er.member_id = NEW.member_id
          AND er.id != NEW.id
          AND er.cancelled_at IS NULL
          AND datetime(NEW.starts_at) < datetime(er.ends_at)
          AND datetime(NEW.ends_at) > datetime(er.starts_at)
      ) >= (
        SELECT CASE u.role
          WHEN 'trainer' THEN COALESCE((
            SELECT t.max_concurrent_equipment_reservations
            FROM trainers t
            WHERE t.user_id = NEW.member_id
          ), 0)
          ELSE COALESCE((
            SELECT p.max_concurrent_equipment_reservations
            FROM members m
            JOIN plans p ON p.id = m.plan_id
            WHERE m.user_id = NEW.member_id
          ), 0)
        END
        FROM users u
        WHERE u.id = NEW.member_id
      )
      THEN RAISE(ABORT, 'equipment reservation exceeds per-user concurrent limit')
    END;
END;

-- Equipment reservations: cannot create reservations in the past
CREATE TRIGGER trg_equipment_reservation_no_past
BEFORE INSERT ON equipment_reservations
BEGIN
  SELECT
    CASE
      WHEN datetime(NEW.starts_at) < datetime('now')
      THEN RAISE(ABORT, 'equipment reservation starts_at cannot be in the past')
    END;
END;

CREATE TRIGGER trg_equipment_reservation_no_past_update
BEFORE UPDATE OF starts_at ON equipment_reservations
FOR EACH ROW
WHEN NEW.cancelled_at IS NULL
BEGIN
  SELECT
    CASE
      WHEN datetime(NEW.starts_at) < datetime('now')
      THEN RAISE(ABORT, 'equipment reservation starts_at cannot be in the past')
    END;
END;

-- Equipment reservations: prevent overlapping active reservations for same item
CREATE TRIGGER trg_equipment_reservation_no_overlap
BEFORE INSERT ON equipment_reservations
BEGIN
  SELECT
    CASE
      WHEN EXISTS (
        SELECT 1
        FROM equipment_reservations er
        WHERE er.item_id = NEW.item_id
          AND er.cancelled_at IS NULL
          AND NEW.cancelled_at IS NULL
          AND datetime(NEW.starts_at) < datetime(er.ends_at)
          AND datetime(NEW.ends_at) > datetime(er.starts_at)
      )
      THEN RAISE(ABORT, 'equipment reservation overlaps existing reservation')
    END;
END;

CREATE TRIGGER trg_equipment_reservation_no_overlap_update
BEFORE UPDATE OF item_id, starts_at, ends_at, cancelled_at ON equipment_reservations
FOR EACH ROW
WHEN NEW.cancelled_at IS NULL
BEGIN
  SELECT
    CASE
      WHEN EXISTS (
        SELECT 1
        FROM equipment_reservations er
        WHERE er.id != NEW.id
          AND er.item_id = NEW.item_id
          AND er.cancelled_at IS NULL
          AND datetime(NEW.starts_at) < datetime(er.ends_at)
          AND datetime(NEW.ends_at) > datetime(er.starts_at)
      )
      THEN RAISE(ABORT, 'equipment reservation overlaps existing reservation')
    END;
END;

-- Users: automatically maintain updated_at (avoid recursion)
CREATE TRIGGER trg_users_updated_at
AFTER UPDATE ON users
FOR EACH ROW
WHEN NEW.updated_at IS OLD.updated_at
BEGIN
  UPDATE users
  SET updated_at = datetime('now')
  WHERE id = NEW.id;
END;

-- Índices úteis (search/filter) ----------------------------------------------

CREATE INDEX idx_lessons_kind_time ON lessons(kind, starts_at);
CREATE INDEX idx_lessons_type_time ON lessons(type_id, starts_at);
CREATE INDEX idx_lessons_trainer_time ON lessons(trainer_id, starts_at);
CREATE INDEX idx_equipment_items_type_status ON equipment_items(equipment_type_id, status);
CREATE INDEX idx_equipment_items_zone ON equipment_items(zone_id);
CREATE INDEX idx_reviews_lesson ON reviews(lesson_id);
