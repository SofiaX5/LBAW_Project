drop schema if exists lbaw2424 Cascade;
create schema lbaw2424;

set search_path to lbaw2424;


------------------------DROP TABLES------------------------

DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS event CASCADE;
DROP TABLE IF EXISTS attendee CASCADE;
DROP TABLE IF EXISTS tag CASCADE;
DROP TABLE IF EXISTS tagged_event CASCADE;
DROP TABLE IF EXISTS comment CASCADE;
DROP TABLE IF EXISTS reply CASCADE;
DROP TABLE IF EXISTS vote CASCADE;
DROP TABLE IF EXISTS invite CASCADE;
DROP TABLE IF EXISTS notification CASCADE;
DROP TABLE IF EXISTS ticket CASCADE;
DROP TABLE IF EXISTS admin CASCADE;
DROP TABLE IF EXISTS report CASCADE;
DROP TABLE IF EXISTS poll CASCADE;
DROP TABLE IF EXISTS option CASCADE;
DROP TABLE IF EXISTS answer CASCADE;
DROP TABLE IF EXISTS image CASCADE;

------------------------TABLES------------------------

CREATE TABLE users (
    id SERIAL PRIMARY KEY ,
    name TEXT NOT NULL,
    username VARCHAR(20) UNIQUE NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    verified_host BOOLEAN NOT NULL DEFAULT false,
    remember_token TEXT
);

CREATE TABLE event (
    id SERIAL PRIMARY KEY,
    name TEXT NOT NULL,
    host_id INT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    description VARCHAR(500),   
    date_time TIMESTAMP NOT NULL CHECK (date_time > NOW() + INTERVAL '24 hours'),
    location TEXT NOT NULL,
    capacity INT CHECK (capacity > 0 OR capacity IS NULL),
    private BOOLEAN NOT NULL DEFAULT false
);

CREATE TABLE attendee (
    id SERIAL PRIMARY KEY,
    attendee_id INT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    event_id INT NOT NULL REFERENCES event(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE tag (
    id SERIAL PRIMARY KEY,
    name TEXT UNIQUE NOT NULL
);

CREATE TABLE tagged_event (
    tag_id INT NOT NULL REFERENCES tag(id) ON UPDATE CASCADE ON DELETE CASCADE,
    event_id INT NOT NULL REFERENCES event(id) ON UPDATE CASCADE ON DELETE CASCADE,
    PRIMARY KEY (tag_id, event_id)
);

CREATE TABLE comment (
    id SERIAL PRIMARY KEY,
    author_id INT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    event_id INT NOT NULL REFERENCES event(id) ON UPDATE CASCADE ON DELETE CASCADE,
    content TEXT NOT NULL,
    date_time TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE reply (
    comment_id INT NOT NULL REFERENCES comment(id) ON UPDATE CASCADE ON DELETE CASCADE,
    reply_id INT REFERENCES comment(id),
    PRIMARY KEY (reply_id, comment_id)
);

CREATE TABLE vote (
    id SERIAL PRIMARY KEY,
    comment_id INT NOT NULL REFERENCES comment(id) ON UPDATE CASCADE ON DELETE CASCADE,
    voter_id INT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE invite (
    id SERIAL PRIMARY KEY,
    inviter_id INT REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    invited_id INT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    event_id INT NOT NULL REFERENCES event(id) ON UPDATE CASCADE ON DELETE CASCADE,
    status TEXT NOT NULL DEFAULT 'Pending' CHECK (status IN ('Pending', 'Accepted', 'Declined')),
    CHECK (inviter_id != invited_id),
    UNIQUE (inviter_id, invited_id, event_id)
);

CREATE TABLE notification (
    id SERIAL PRIMARY KEY,
    content TEXT NOT NULL, 
    date_time TIMESTAMP NOT NULL DEFAULT NOW(),
    type TEXT NOT NULL CHECK (type IN ('Invite','Event')),
    invite_id INT REFERENCES invite(id) ON UPDATE CASCADE ON DELETE CASCADE,
    receiver_id INT REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE ticket (
    id SERIAL PRIMARY KEY,
    buyer_id INT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    event_id INT NOT NULL REFERENCES event(id) ON UPDATE CASCADE ON DELETE CASCADE,
    purchase_date TIMESTAMP NOT NULL DEFAULT NOW(),
    price NUMERIC CHECK (price > 0),
    status TEXT NOT NULL DEFAULT 'Active' CHECK (status IN ('Active', 'Inactive', 'Refunded'))
);

CREATE TABLE admin (
    id SERIAL PRIMARY KEY,
    name TEXT NOT NULL,
    username TEXT UNIQUE NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    remember_token TEXT
);

CREATE TABLE report (
    id SERIAL PRIMARY KEY,
    reporter_id INT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    event_id INT REFERENCES event(id) ON UPDATE CASCADE ON DELETE CASCADE,
    admin_id INT REFERENCES admin(id) ON UPDATE CASCADE ON DELETE CASCADE,
    message TEXT NOT NULL,
    date_time TIMESTAMP NOT NULL DEFAULT NOW(),
    type TEXT NOT NULL CHECK (type IN ('Verified Host','Event')),
    status TEXT NOT NULL DEFAULT 'Pending' CHECK (status IN ('Pending', 'Resolved'))
);

CREATE TABLE poll (
    id SERIAL PRIMARY KEY,
    event_id INT NOT NULL REFERENCES event(id) ON UPDATE CASCADE ON DELETE CASCADE,
    question TEXT NOT NULL,
    date_time TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE option (
    id SERIAL PRIMARY KEY,
    name TEXT NOT NULL,
    poll_id INT NOT NULL REFERENCES poll(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE answer (
    id SERIAL PRIMARY KEY,
    pollee_id INT NOT NULL REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    option_id INT NOT NULL REFERENCES option(id) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE image (
    id SERIAL PRIMARY KEY,
    url TEXT NOT NULL,
    event_id INT REFERENCES event(id) ON UPDATE CASCADE ON DELETE CASCADE,
    user_id INT REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    comment_id INT REFERENCES comment(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CHECK (
        (event_id IS NOT NULL)::int +
        (user_id IS NOT NULL)::int +
        (comment_id IS NOT NULL)::int = 1
    )
);

-------------------PERFORMANCE INDEXES--------------------

CREATE INDEX idx_event_date ON event USING btree (date_time); CLUSTER event USING idx_event_date;

CREATE INDEX idx_comment_event ON comment USING hash (event_id);

CREATE INDEX idx_receiver_notification ON notification USING hash (receiver_id);

CREATE INDEX idx_event_attendee ON attendee USING hash (event_id);

-----------------------FTS INDEXES------------------------

-- Add column to event to store the computed ts_vectors.
ALTER TABLE event
ADD COLUMN tsvectors TSVECTOR;

-- Function to automatically update ts_vectors for full-text search.
CREATE FUNCTION event_search_update() RETURNS TRIGGER AS $$
BEGIN
 IF TG_OP = 'INSERT' THEN
        NEW.tsvectors = (
         setweight(to_tsvector('simple', NEW.name), 'A') ||
         setweight(to_tsvector('simple', NEW.description), 'B') ||
         setweight(to_tsvector('simple', NEW.location), 'C')
        );
 END IF;
 IF TG_OP = 'UPDATE' THEN
         IF (NEW.name <> OLD.name OR NEW.description <> OLD.description OR NEW.location <> OLD.location) THEN
           NEW.tsvectors = (
             setweight(to_tsvector('simple', NEW.name), 'A') ||
             setweight(to_tsvector('simple', NEW.description), 'B') ||
             setweight(to_tsvector('simple', NEW.location), 'C')
           );
         END IF;
 END IF;
 RETURN NEW;
END $$
LANGUAGE plpgsql;

-- Create a trigger before insert or update on the 'event' table.
CREATE TRIGGER event_search_update
 BEFORE INSERT OR UPDATE ON event
 FOR EACH ROW
 EXECUTE PROCEDURE event_search_update();

-- Create a GIN index to support full-text search.
CREATE INDEX event_search_idx ON event USING GIN (tsvectors);

------------------------TRIGGERS------------------------

CREATE FUNCTION comment_vote() RETURNS TRIGGER AS
$BODY$
BEGIN
    IF EXISTS (SELECT * FROM vote WHERE NEW.comment_id = comment_id AND NEW.voter_id = voter_id) THEN
        RAISE EXCEPTION 'A user can only vote on a single comment once.';
    END IF;
    RETURN NEW;
END
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER single_vote
    BEFORE INSERT ON vote
    FOR EACH ROW
    EXECUTE PROCEDURE comment_vote();


CREATE FUNCTION change_option() RETURNS TRIGGER AS
$BODY$
DECLARE
    pid INT;
BEGIN
    SELECT poll_id INTO pid FROM option WHERE id = NEW.option_id;
    IF EXISTS (SELECT * FROM answer WHERE pollee_id = NEW.pollee_id AND option_id IN (SELECT id FROM option WHERE poll_id = pid)) THEN
        UPDATE answer SET option_id = NEW.option_id WHERE pollee_id = NEW.pollee_id AND option_id IN (SELECT id FROM option WHERE poll_id = pid);
        RETURN NULL; -- Prevents insert
    END IF;
    RETURN NEW;
END
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER option_change
    BEFORE INSERT ON answer
    FOR EACH ROW
    EXECUTE PROCEDURE change_option();


CREATE FUNCTION check_capacity() RETURNS TRIGGER AS
$BODY$
DECLARE
    c INT;
    cap INT;
BEGIN
    SELECT count(*) INTO c FROM attendee WHERE event_id = NEW.event_id;
    SELECT capacity INTO cap FROM event WHERE id = NEW.event_id;
    IF cap IS NOT NULL THEN
        IF c = cap THEN
            RAISE EXCEPTION 'This event is at capacity. No more attendees allowed';
    	END IF;
    END IF;
    RETURN NEW;
END
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER add_attendee
    BEFORE INSERT ON attendee
    FOR EACH ROW
    EXECUTE PROCEDURE check_capacity();


CREATE FUNCTION check_if_host() RETURNS TRIGGER AS
$BODY$
BEGIN
    IF NEW.attendee_id = (SELECT host_id FROM event WHERE id = NEW.event_id) THEN
	RAISE EXCEPTION 'A host cannot join their own event';
    END IF;
    RETURN NEW;
END
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER joining_host
    BEFORE INSERT ON attendee
    FOR EACH ROW
    EXECUTE PROCEDURE check_if_host();

CREATE FUNCTION check_active_tickets() RETURNS TRIGGER AS
$BODY$
DECLARE
    c INT;
    cap INT;
BEGIN
    SELECT count(*) INTO c FROM ticket WHERE event_id = NEW.event_id AND status = 'Active';
    SELECT capacity INTO cap FROM event WHERE id = NEW.event_id;
    IF cap IS NOT NULL AND c = cap AND NEW.status = 'Active' THEN
	RAISE EXCEPTION 'This event is at capacity. No more tickets can be bought';
    END IF;
    RETURN NEW;
END
$BODY$
LANGUAGE plpgsql;

CREATE TRIGGER new_ticket
    BEFORE INSERT OR UPDATE ON ticket
    FOR EACH ROW
    EXECUTE PROCEDURE check_active_tickets();
