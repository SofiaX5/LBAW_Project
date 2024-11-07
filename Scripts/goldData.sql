
INSERT INTO users (id, name, username, email, password, verified_host) VALUES 
(1,'Verified Host', 'Da Vinci', 'DaVinci@example.com', 'hashed_password_1', TRUE), -- To keep the simplicity, we have the 1000 attendees in the other files
(2,'Host 3 events, Reported', 'Eventos MEO', 'meo@example.com', 'hashed_password_2', FALSE),
(3,'Attending 3 events', 'Pedro', 'pedro@example.com', 'hashed_password_3', FALSE),
(4,'Comment, reply, vote', 'Diana', 'diana@example.com', 'hashed_password_4', FALSE),
(5,'Answering pools', 'evea', 'eve@example.com', 'hashed_password_5', FALSE);


INSERT INTO event (id, name, host_id, description, date_time, location, capacity, private) VALUES 
(1,'Music Festival first night', 2, 'Annual music festival, day 1.', '2024-11-10 19:00:00', 'Central Park', 500, FALSE),
(2,'Music Festival second night', 2, 'Annual music festival, day 2.', '2024-11-11 19:00:00', 'Central Park', 500, FALSE),
(3,'Music Festival third night', 2, 'Annual music festival, day 3.', '2024-11-12 19:00:00', 'Central Park', 500, FALSE),
(4,'Art Expo', 1, 'Modern art exposition.', '2024-11-15 14:00:00', 'Art Gallery', NULL, TRUE),
(5,'Tech Conference', 3, 'Conference for tech enthusiasts.', '2024-11-17 09:00:00', 'Convention Center', 1000, FALSE),
(6,'Food Fair', 4, 'Fair with various food trucks.', '2024-11-14 11:00:00', 'Downtown', 200, TRUE),
(7,'Book Club', 5, 'Monthly book club meeting.', '2024-11-09 18:00:00', 'Library Room 101', NULL, FALSE);


INSERT INTO attendee (attendee_id, event_id) VALUES 
(3, 1),  
(3, 2),  
(4, 4),  
(5, 6); 


INSERT INTO tag (name) VALUES 
('Music'),
('Art'),
('Technology'),
('Food'),
('Literature');


INSERT INTO tagged_event (tag_id, event_id) VALUES 
(1, 1), 
(1, 2), 
(1, 3), 
(2, 4), 
(3, 5), 
(4, 6), 
(5, 7);


INSERT INTO comment (author_id, event_id, content) VALUES 
(4, 4, 'This art expo looks amazing!'),                 
(4, 4, 'It is getting better!!!!'),                
(5, 6, 'I am hungry.'),      
(3, 1, 'Great speakers.'),       
(3, 1, 'I love pop music!!');               


INSERT INTO reply (comment_id, reply_id) VALUES 
(1, 2),  
(4, 5);  


INSERT INTO vote (comment_id, voter_id) VALUES 
(1, 4),
(2, 4);


INSERT INTO invite (inviter_id, invited_id, event_id, status) VALUES 
(1, 4, 4, 'Accepted'),      
(4, 5, 6, 'Accepted'),     
(1, 5, 4, 'Declined'),    
(4, 2, 6, 'Declined'),       
(4, 3, 6, 'Pending'),   
(4, 1, 6, 'Pending');    


INSERT INTO notification (content, invite_id, receiver_id) VALUES 
('You have been invited to Music Festival first night', 1, 4),
('You have been invited to Food Fair', 2, 5),
('You have been invited to Music Festival first night', 3, 5),
('You have been invited to Food Fair', 4, 2),
('You have been invited to Music Festival first night', 5, 3),
('You have been invited to Food Fair', 6, 1),
('Your book club event is comming soon', NULL, 5);


INSERT INTO ticket (buyer_id, event_id, price, status) VALUES 
(3, 1, 50.00, 'Active'),         
(3, 2, 50.00, 'Active'),         
(3, 3, 50.00, 'Refunded'), -- He refund the ticket    
(4, 4, NULL, 'Active'),          
(5, 6, 10.00, 'Active');        

INSERT INTO admin (name, username, email, password) VALUES 
('Admin 1', 'admin1', 'admin1@example.com', 'admin_password_1'),
('Admin 2', 'admin2', 'admin2@example.com', 'admin_password_2');


INSERT INTO report (reporter_id, event_id, message, status) VALUES 
(3, 1, 'Excessive noise during event', 'Pending');

INSERT INTO report (reporter_id, event_id, admin_id, message, status) VALUES 
(1, NULL, 1, 'I think i already deserve to be a verified host, i have host an event with +1000 people', 'Resolved'); -- asking to be verified host


INSERT INTO poll (event_id, question) VALUES 
(1, 'What genre do you prefer for the next festival night?'),
(2, 'Would you like an additional day for the festival?'),
(4, 'What art style are you most interested in?'),
(7, 'What genre should we read next?');


INSERT INTO option (name, poll_id) VALUES 
('Rock', 1),
('Pop', 1),
('Yes', 2),
('No', 2),
('Impressionism', 3),
('Expressionism', 3),
('Scientific-Fiction', 4),
('Fantasy', 4);


INSERT INTO answer (pollee_id, option_id) VALUES 
(3, 1),  
(3, 3), 
(4, 5),  
(5, 7);


INSERT INTO image (url, event_id) VALUES 
('http://example.com/image1.jpg', 1),
('http://example.com/image2.jpg', 2),
('http://example.com/image3.jpg', 3),
('http://example.com/image4.jpg', 4),
('http://example.com/image5.jpg', 5);
