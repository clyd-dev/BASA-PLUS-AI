-- ============================================================
-- BASA-PLUS-AI Database Seeder
-- Sample data for development and testing
-- ============================================================

USE basa_plus_ai;

-- ============================================================
-- SEED: Schools
-- ============================================================
INSERT INTO schools (name, school_id_number, address, district, division, region, principal_name) VALUES
('Sagay Central Elementary School', 'SCH-001', 'Brgy. Poblacion, Sagay City', 'Sagay City', 'Negros Occidental', 'Region VI', 'Dr. Maria Santos'),
('Old Sagay Elementary School', 'SCH-002', 'Brgy. Old Sagay, Sagay City', 'Sagay City', 'Negros Occidental', 'Region VI', 'Mrs. Rosa Dela Cruz'),
('Malubon Elementary School', 'SCH-003', 'Brgy. Malubon, Sagay City', 'Sagay City', 'Negros Occidental', 'Region VI', 'Mr. Juan Reyes'),
('Sagay National High School', 'SCH-004', 'Brgy. Poblacion, Sagay City', 'Sagay City', 'Negros Occidental', 'Region VI', 'Mrs. Lourdes Garcia');

-- ============================================================
-- SEED: Default Admin User (password: admin123)
-- ============================================================
INSERT INTO users (name, email, password, role, school_id, phone) VALUES
('System Administrator', 'admin@basaplusai.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '09171234567'),
('Maria Clara', 'teacher@basaplusai.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 1, '09181234567'),
('Jose Rizal', 'parent@basaplusai.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 1, '09191234567');

-- ============================================================
-- SEED: Classes
-- ============================================================
INSERT INTO classes (school_id, teacher_id, grade_level, section, school_year) VALUES
(1, 2, 1, 'Rose', '2025-2026'),
(1, 2, 2, 'Sampaguita', '2025-2026'),
(1, 2, 3, 'Orchid', '2025-2026'),
(4, 2, 7, 'Einstein', '2025-2026');

-- ============================================================
-- SEED: Learners
-- ============================================================
INSERT INTO learners (lrn, first_name, last_name, middle_name, birth_date, gender, class_id, school_id, grade_level, mother_tongue) VALUES
('100100100001', 'Ana', 'Reyes', 'Santos', '2018-03-15', 'female', 1, 1, 1, 'Hiligaynon'),
('100100100002', 'Ben', 'Garcia', 'Cruz', '2018-07-22', 'male', 1, 1, 1, 'Hiligaynon'),
('100100100003', 'Carla', 'Lopez', 'Mendoza', '2017-11-05', 'female', 2, 1, 2, 'Hiligaynon'),
('100100100004', 'David', 'Santos', 'Ramos', '2017-01-18', 'male', 2, 1, 2, 'Hiligaynon'),
('100100100005', 'Elena', 'Cruz', 'Torres', '2016-09-10', 'female', 3, 1, 3, 'Hiligaynon'),
('100100100006', 'Francis', 'Dela Cruz', 'Bautista', '2012-04-20', 'male', 4, 4, 7, 'Hiligaynon'),
('100100100007', 'Grace', 'Rivera', 'Aquino', '2012-08-30', 'female', 4, 4, 7, 'Hiligaynon'),
('100100100008', 'Henry', 'Villanueva', 'Reyes', '2018-05-12', 'male', 1, 1, 1, 'Hiligaynon');

-- Link learners to users
INSERT INTO learner_user (learner_id, user_id, relationship) VALUES
(1, 2, 'teacher'), (2, 2, 'teacher'), (3, 2, 'teacher'),
(4, 2, 'teacher'), (5, 2, 'teacher'), (6, 2, 'teacher'),
(7, 2, 'teacher'), (8, 2, 'teacher'),
(1, 3, 'parent'), (2, 3, 'parent');

-- ============================================================
-- SEED: Reading Materials - English
-- ============================================================
INSERT INTO reading_materials (title, content, language, grade_level, difficulty, word_count, category, source) VALUES

-- Grade 1 English
('My Pet Dog', 'I have a dog. His name is Max. Max is brown. He has a long tail. Max likes to run. He runs in the park. I play with Max. We play catch. Max catches the ball. He brings it back to me. I love my dog Max.', 'en', 1, 'easy', 52, 'narrative', 'Original'),

('The Red Ball', 'I have a red ball. It is round. I kick the ball. It goes far. My friend runs to get it. She throws the ball to me. I catch it with my hands. We play all day. Playing ball is fun. I like my red ball.', 'en', 1, 'easy', 50, 'narrative', 'Original'),

('Going to School', 'I wake up early. I eat my breakfast. I brush my teeth. I put on my uniform. My bag is ready. I walk to school with my mother. I see my friends. We go to our classroom. Our teacher is kind. I love going to school.', 'en', 1, 'easy', 48, 'narrative', 'Original'),

-- Grade 2 English
('The Helpful Boy', 'Mario is a helpful boy. He helps his mother at home. He sweeps the floor every morning. He waters the plants in the garden. At school, Mario helps his teacher carry books. His classmates like him because he is always ready to help. Mario feels happy when he helps others. His mother is proud of him.', 'en', 2, 'easy', 56, 'narrative', 'Original'),

('A Rainy Day', 'Today it is raining. The sky is dark and gray. Drops of water fall from the clouds. I can hear the rain on the roof. Children run inside the house. They do not want to get wet. Mother makes hot chocolate for us. We sit by the window and watch the rain. The flowers in the garden are happy. They need the rain to grow. After the rain, I see a beautiful rainbow in the sky.', 'en', 2, 'medium', 78, 'narrative', 'Original'),

-- Grade 3 English
('The Farmers Market', 'Every Saturday, my family goes to the farmers market. It is a big open area near the town hall. Many farmers bring fresh fruits and vegetables to sell. I can see green mangoes, ripe bananas, and red tomatoes. My mother buys rice, fish, and vegetables for the week. I help her carry the bags. Sometimes my father buys me a treat, like fresh coconut juice. The farmers market is always busy and noisy, but I enjoy going there because I like to see all the colorful food.', 'en', 3, 'medium', 90, 'narrative', 'Original'),

('How Plants Grow', 'Plants need several things to grow. First, they need sunlight. The sun gives plants energy to make their own food. Second, they need water. Water helps carry nutrients from the soil to the leaves. Third, plants need soil. The soil has important minerals that help plants stay healthy. Finally, plants need air. They take in carbon dioxide from the air and release oxygen. When plants have all these things, they grow big and strong. Without even one of these, a plant may become weak or die.', 'en', 3, 'medium', 92, 'expository', 'Original'),

-- Grade 4 English
('The Legend of the Firefly', 'Long ago, in a small village in the Philippines, there lived a young girl named Alitaptap. She was known for her kind heart and gentle spirit. One night, a terrible storm came. The whole village was covered in darkness. People were afraid because they could not see anything. Alitaptap wanted to help her neighbors. She prayed to the heavens for light. Suddenly, a small glow appeared on her fingertips. She ran through the village, touching the trees and flowers. Each one began to glow. The village was filled with tiny lights. When morning came, the lights did not disappear. They became the first fireflies. To this day, the people of the village believe that fireflies carry the spirit of Alitaptap, lighting the way for those who are lost in the dark.', 'en', 4, 'medium', 148, 'narrative', 'Philippine Folklore'),

-- Grade 5 English
('The Water Cycle', 'The water cycle is one of the most important processes on Earth. It describes how water moves continuously between the surface of the Earth and the atmosphere. The cycle begins with evaporation. When the sun heats water in oceans, rivers, and lakes, the water turns into water vapor and rises into the air. As the vapor rises higher, it cools down and changes back into tiny water droplets through a process called condensation. These droplets come together to form clouds. When the clouds become heavy with water, the droplets fall back to Earth as precipitation, which can be rain, snow, sleet, or hail. The water then flows into rivers, lakes, and oceans, or seeps into the ground. This cycle repeats over and over again, providing fresh water for all living things on our planet.', 'en', 5, 'hard', 152, 'expository', 'Science Textbook Adaptation'),

-- Grade 6 English
('The Importance of Reading', 'Reading is one of the most valuable skills a person can develop. It opens doors to knowledge, imagination, and understanding of the world around us. When we read, we encounter new ideas, different cultures, and perspectives that we might never experience in our daily lives. Studies have shown that regular reading improves vocabulary, enhances critical thinking skills, and strengthens memory. For students, reading is essential for academic success across all subjects, not just language arts. A student who reads well can understand science textbooks, solve word problems in mathematics, and analyze historical documents. Beyond academics, reading also develops empathy. When readers follow characters through challenging situations, they learn to understand and feel what others experience. In todays digital age, where information is everywhere, the ability to read critically and comprehend complex texts is more important than ever. Developing a love for reading early in life creates a foundation for lifelong learning and personal growth.', 'en', 6, 'hard', 166, 'expository', 'Original'),

-- Grade 7 English (Secondary)
('Digital Citizenship', 'In the twenty-first century, being a responsible citizen extends beyond our physical communities into the digital world. Digital citizenship refers to the norms of appropriate and responsible behavior when using technology and the internet. As young people spend increasing amounts of time online, understanding digital citizenship has become essential. There are several key aspects of being a good digital citizen. First, digital literacy involves the ability to find, evaluate, and communicate information effectively. Not everything found online is accurate or reliable, and students must learn to distinguish credible sources from misinformation. Second, online safety means protecting personal information and being aware of potential dangers such as cyberbullying, phishing, and identity theft. Third, digital etiquette involves treating others with respect in online interactions, just as we would in face-to-face conversations. Finally, understanding digital rights and responsibilities means knowing that our online actions have real consequences and that we are accountable for our behavior in digital spaces.', 'en', 7, 'hard', 168, 'expository', 'Original');

-- ============================================================
-- SEED: Reading Materials - Filipino
-- ============================================================
INSERT INTO reading_materials (title, content, language, grade_level, difficulty, word_count, category, source) VALUES

('Ang Pusa Ko', 'Ako ay may pusa. Ang pangalan niya ay Muning. Si Muning ay puti. Mahaba ang buntot niya. Mahilig siyang matulog. Natutulog siya sa ilalim ng mesa. Pinapakain ko siya araw-araw. Binibigyan ko siya ng gatas. Mahal ko ang pusa ko.', 'fil', 1, 'easy', 42, 'narrative', 'Original'),

('Si Nanay', 'Si Nanay ay mabait. Maaga siyang gumigising. Nagluluto siya ng almusal. Inaayos niya ang bahay. Tinutulungan niya kami sa takdang-aralin. Sa gabi, nagkukuwento siya bago kami matulog. Masarap ang kwento ni Nanay. Mahal na mahal ko si Nanay.', 'fil', 1, 'easy', 40, 'narrative', 'Original'),

('Ang Aming Paaralan', 'Ang paaralan namin ay malaki. Maraming silid-aralan. May malawak na patyo kung saan kami naglalaro. May hardin din sa harap ng paaralan. Ang mga guro namin ay mababait at matulungin. Tinuturuan nila kami na magbasa at magsulat. Natututo rin kami ng matematika at agham. Masaya ako sa aming paaralan dahil marami akong natutunan. Ang aking mga kaibigan ay mababait din. Lagi kaming nagtutulungan sa klase.', 'fil', 2, 'medium', 70, 'narrative', 'Original'),

('Ang Pagtulong sa Kapwa', 'Ang pagtulong sa kapwa ay isang magandang ugali na dapat nating isabuhay. Hindi kailangan ng malaking bagay para makatulong. Kahit sa simpleng paraan, makakatulong na tayo. Maaari tayong tumulong sa mga matatanda sa pagtawid ng kalsada. Maaari rin tayong magbigay ng pagkain sa mga nangangailangan. Sa paaralan, matutulungan natin ang ating mga kaklase sa kanilang mga aralin. Sa bahay, matutulungan natin si Nanay at Tatay sa mga gawaing bahay. Kapag tayo ay tumutulong, nagiging masaya tayo at ang mga taong ating tinutulungan. Tandaan natin na ang bawat maliit na tulong ay may malaking halaga sa iba.', 'fil', 3, 'medium', 104, 'narrative', 'Original'),

('Ang Kahalagahan ng Edukasyon', 'Ang edukasyon ay isa sa pinakamahalagang bagay na maaari nating makamtan sa buhay. Sa pamamagitan ng edukasyon, nagkakaroon tayo ng kaalaman at kasanayan na makakatulong sa atin sa hinaharap. Ang isang taong may mataas na pinag-aralan ay may mas malawak na pagkakataon sa buhay. Maaari siyang makahanap ng magandang trabaho at makapagbigay ng maayos na pamumuhay sa kanyang pamilya. Ngunit ang edukasyon ay hindi lamang tungkol sa pag-aaral sa paaralan. Natututo rin tayo sa mga karanasan sa araw-araw na buhay. Ang mga magulang, guro, at kaibigan ay mga tagapagturo rin natin. Mahalaga na pahalagahan natin ang bawat pagkakataong matuto, dahil ang kaalaman ay isang yaman na hindi mananakaw ninuman.', 'fil', 5, 'hard', 130, 'expository', 'Original');

-- ============================================================
-- SEED: Reading Materials - Hiligaynon
-- ============================================================
INSERT INTO reading_materials (title, content, language, grade_level, difficulty, word_count, category, source) VALUES

('Ang Akon Ido', 'May ido ako. Ang ngalan niya si Bantay. Si Bantay itom kag dako. Mahaba ang iya ikog. Gusto niya magdalagan sa plasa. Nagakaon siya sang kan-on kag isda. Ginapakain ko siya adlaw-adlaw. Palangga ko gid ang akon ido nga si Bantay.', 'hil', 1, 'easy', 42, 'narrative', 'Original'),

('Ang Amon Balay', 'Ang amon balay ara sa Sagay. Gamay lang ini pero matahom. May hardin kami sa atubangan. May mga bulak kag tanom sa hardin. Si Nanay nagaasiwa sang balay. Si Tatay nagaobra sa uma. Kami sang akon mga utod nagabulig sa mga hilikuton. Malipayon kami sa amon balay.', 'hil', 1, 'easy', 48, 'narrative', 'Original'),

('Ang Pista sa Sagay', 'Kada tuig, may pista ang Sagay City. Ginakilala ini bilang Sinigayan Festival. Madamo nga tawo ang nagakadto sa pista. May mga parada kag sayaw sa kalsada. May mga kaon-kaon nga matamis kag maaslom. Ang mga bata nagalingaw sa mga dulaan. Ang mga tigulang nagaistorya kag nagakadlaw. Ang pista isa ka tion nga nagatipon ang tanan nga mga Sagaynon. Malipayon gid ini nga okasyon para sa amon siyudad.', 'hil', 3, 'medium', 72, 'narrative', 'Original');

-- ============================================================
-- SEED: Comprehension Questions
-- ============================================================
INSERT INTO comprehension_questions (material_id, question, question_type, correct_answer, option_a, option_b, option_c, option_d, sort_order) VALUES
-- For "My Pet Dog" (material_id=1)
(1, 'What is the name of the dog?', 'literal', 'Max', 'Max', 'Rex', 'Buddy', 'Spot', 1),
(1, 'What color is the dog?', 'literal', 'Brown', 'White', 'Brown', 'Black', 'Yellow', 2),
(1, 'Where does the dog run?', 'literal', 'In the park', 'In the house', 'In the park', 'In the school', 'In the garden', 3),
(1, 'What game do they play?', 'literal', 'Catch', 'Hide and seek', 'Tag', 'Catch', 'Running', 4),
(1, 'How does the narrator feel about Max?', 'inferential', 'The narrator loves Max', 'Angry', 'Sad', 'The narrator loves Max', 'Scared', 5),

-- For "Ang Pusa Ko" (material_id=11)
(11, 'Ano ang pangalan ng pusa?', 'literal', 'Muning', 'Muning', 'Mingming', 'Pusang', 'Kuting', 1),
(11, 'Ano ang kulay ng pusa?', 'literal', 'Puti', 'Itim', 'Puti', 'Kayumanggi', 'Pula', 2),
(11, 'Saan natutulog si Muning?', 'literal', 'Sa ilalim ng mesa', 'Sa kama', 'Sa ilalim ng mesa', 'Sa labas', 'Sa upuan', 3);

-- ============================================================
-- SEED: Interventions Library
-- ============================================================
INSERT INTO interventions (name, description, target_weakness, activity_type, materials_needed, instructions, for_teacher, for_parent, grade_level_min, grade_level_max, estimated_duration, effectiveness_score) VALUES

-- PHONEMIC AWARENESS (target_weakness = 1)
('Sound Matching Game', 'Learner matches pictures of objects that start with the same sound.', 1, 'game', 'Picture cards, letter cards', '1. Prepare picture cards of common objects.\n2. Lay out 5-6 cards on the table.\n3. Say a letter sound (e.g., /b/).\n4. Ask the learner to find all pictures starting with that sound.\n5. Repeat with different sounds.\n6. Increase difficulty by using ending sounds.', 1, 1, 1, 3, 15, 7.5),

('Rhyme Time', 'Learner identifies and creates rhyming words through songs and word play.', 1, 'game', 'Word cards, nursery rhyme charts', '1. Read a nursery rhyme or simple poem aloud.\n2. Emphasize the rhyming words.\n3. Ask: "What words sound the same at the end?"\n4. Give a word and ask the learner to think of rhyming words.\n5. Create silly rhyming sentences together.\n6. Practice 5-10 rhyming pairs each session.', 1, 1, 1, 3, 15, 7.0),

('Syllable Clapping', 'Learner claps syllables in words to develop phonological awareness.', 1, 'drill', 'Word list with 1-4 syllable words', '1. Say a word aloud (e.g., "butterfly").\n2. Clap for each syllable: but-ter-fly (3 claps).\n3. Have the learner repeat and clap.\n4. Start with 1-syllable words, then 2, 3, 4.\n5. Use learner''s name and familiar words.\n6. Try segmenting: "How many parts in ba-na-na?"', 1, 1, 1, 4, 10, 8.0),

('Sound Blending Practice', 'Learner blends individual sounds to form words.', 1, 'drill', 'Letter cards or whiteboard', '1. Say individual sounds slowly: /c/ - /a/ - /t/.\n2. Ask the learner: "What word do these sounds make?"\n3. Start with 2-sound words (e.g., at, in).\n4. Progress to 3-sound words (e.g., cat, dog).\n5. Use letter cards to make it visual.\n6. Celebrate each correct blend.', 1, 1, 1, 3, 15, 8.5),

('Phoneme Isolation Game', 'Learner identifies beginning, middle, and ending sounds in words.', 1, 'game', 'Picture cards, sound boxes template', '1. Show a picture card (e.g., sun).\n2. Ask: "What is the first sound in sun?" (/s/)\n3. Ask: "What is the last sound in sun?" (/n/)\n4. Use Elkonin boxes: draw 3 boxes, place tokens for each sound.\n5. Practice with 10-15 words per session.\n6. Start with beginning sounds, then end, then middle.', 1, 1, 1, 3, 15, 7.5),

-- DECODING ACCURACY (target_weakness = 2)
('Sight Word Flash Cards', 'Learner practices reading high-frequency sight words instantly.', 2, 'drill', 'Sight word flash cards (Dolch or Fry list)', '1. Select 5-10 sight words appropriate for learner''s level.\n2. Show each card for 3 seconds.\n3. If learner reads correctly, place in "Known" pile.\n4. If incorrect, say the word and have learner repeat 3 times.\n5. Review "Unknown" words again.\n6. Add 2-3 new words when learner masters current set.\n7. Track progress on a sight word chart.', 1, 1, 1, 4, 10, 8.0),

('Word Family Activities', 'Learner builds words using common word family patterns (-at, -an, -ig, etc.).', 2, 'drill', 'Word family cards, whiteboard or paper', '1. Write the word family ending (e.g., -at).\n2. Add different beginning letters: b-at, c-at, h-at, m-at.\n3. Have learner read each word.\n4. Let learner create their own words.\n5. Use each word in a simple sentence.\n6. Practice 2-3 word families per session.\n7. Progress from CVC to CCVC patterns.', 1, 1, 1, 4, 15, 7.5),

('Syllable Division Practice', 'Learner learns to break multi-syllable words into readable parts.', 2, 'drill', 'Multi-syllable word list, paper and pencil', '1. Show a long word (e.g., "butterfly").\n2. Demonstrate how to divide: but-ter-fly.\n3. Teach simple rules: divide between consonants (nap-kin).\n4. Have learner draw lines between syllables.\n5. Read each syllable, then blend together.\n6. Practice with words from their reading material.\n7. Use words from Filipino and English.', 1, 1, 2, 6, 15, 7.0),

('Phonics Pattern Drills', 'Learner practices common phonics patterns (consonant blends, digraphs, vowel teams).', 2, 'drill', 'Phonics pattern cards, decodable readers', '1. Introduce one pattern per session (e.g., "th" digraph).\n2. Show examples: the, this, that, them, they.\n3. Have learner read each word.\n4. Find the pattern in a short passage.\n5. Write 3 sentences using words with the pattern.\n6. Review previous patterns before introducing new ones.\n7. Keep a "Patterns I Know" chart.', 1, 0, 1, 5, 20, 7.5),

('Decodable Story Reading', 'Learner reads stories composed mostly of words they can decode with known patterns.', 2, 'reading', 'Decodable readers or printed stories', '1. Select a decodable story matching learned phonics patterns.\n2. Preview vocabulary: discuss 3-4 new words.\n3. Learner reads aloud. Pause at difficult words.\n4. Prompt: "What sounds do you see? Can you blend them?"\n5. Re-read the story for fluency.\n6. Ask 2-3 comprehension questions.\n7. Celebrate progress and effort.', 1, 1, 1, 4, 20, 8.0),

-- ORAL READING FLUENCY (target_weakness = 3)
('Repeated Reading Practice', 'Learner reads the same passage multiple times to improve speed and accuracy.', 3, 'reading', 'Grade-level passage (50-150 words), timer, progress chart', '1. Select a passage at learner''s instructional level.\n2. Teacher reads the passage aloud first (model fluent reading).\n3. Learner reads the passage aloud. Time and count errors.\n4. Record WPM and errors on chart.\n5. Learner practices reading the same passage 3-4 more times.\n6. Time each reading and record improvement.\n7. Celebrate when WPM increases or errors decrease.\n8. Move to new passage when learner reaches target WPM.', 1, 1, 1, 8, 15, 9.0),

('Echo Reading', 'Teacher reads a sentence and learner immediately repeats it with the same expression and pace.', 3, 'reading', 'Reading passage, audio recorder (optional)', '1. Select a passage at appropriate level.\n2. Read one sentence aloud with good expression.\n3. Learner "echoes" - reads the same sentence.\n4. Focus on matching your pace and expression.\n5. Move to the next sentence.\n6. After echo reading, learner reads the whole passage alone.\n7. Record and compare the echo reading vs. solo reading.\n8. Use passages from English and Filipino.', 1, 1, 1, 6, 15, 8.5),

('Phrase-Cued Text Reading', 'Passages are marked with phrase boundaries to help learner read in meaningful chunks.', 3, 'reading', 'Phrase-marked passages (use slashes to mark phrases)', '1. Prepare a passage with phrase markings:\n   "The boy / went to the store / to buy bread."\n2. Explain that good readers read in phrases, not word-by-word.\n3. Model reading the phrases smoothly.\n4. Learner practices reading by phrases.\n5. Gradually reduce phrase markings.\n6. Compare word-by-word reading vs. phrase reading.\n7. Practice with 2-3 passages per session.', 1, 0, 1, 6, 15, 7.5),

('Reader''s Theater', 'Learners perform a short script with assigned roles, building fluency through practice.', 3, 'reading', 'Reader''s theater scripts (2-4 characters)', '1. Choose a simple script appropriate for learner''s level.\n2. Assign character roles.\n3. Read through the script together once.\n4. Each person practices their lines.\n5. Perform the script with expression.\n6. Focus on: volume, pace, emotion, pausing at punctuation.\n7. Can record and play back for self-evaluation.\n8. Perform for family members or classmates.', 1, 1, 2, 8, 30, 8.0),

('Paired Reading with Audio Model', 'Learner listens to audio of fluent reading while following along, then reads alone.', 3, 'audio', 'Audio recording of passage, printed passage', '1. Provide the learner with a printed passage.\n2. Play audio of the passage read fluently.\n3. Learner follows along, pointing to each word.\n4. Play again - learner reads along with the audio (choral).\n5. Learner reads alone. Time and note improvements.\n6. Repeat daily with the same passage for one week.\n7. Move to new passage the following week.', 1, 1, 1, 6, 15, 8.0),

-- READING COMPREHENSION (target_weakness = 4)
('Story Mapping', 'Learner completes a graphic organizer identifying story elements after reading.', 4, 'writing', 'Story map template, reading passage, pencil', '1. Read a short story together.\n2. Provide a story map template with sections:\n   - Characters (Who?)\n   - Setting (Where? When?)\n   - Problem (What happened?)\n   - Events (What did they do?)\n   - Solution (How did it end?)\n3. Guide learner to fill in each section.\n4. Discuss: "Why do you think that happened?"\n5. Let learner retell the story using their map.\n6. Practice with different stories each session.', 1, 1, 1, 6, 20, 8.0),

('Question-Answer Relationships (QAR)', 'Learner identifies where answers come from: in the text, in their head, or both.', 4, 'drill', 'Reading passage, QAR chart, question cards', '1. Teach four question types:\n   - Right There: answer is in one sentence.\n   - Think and Search: answer is in multiple parts of text.\n   - Author and Me: combine text info with what you know.\n   - On My Own: use your own experience.\n2. Read a passage together.\n3. Ask questions of each type.\n4. Learner identifies the question type first, then answers.\n5. Practice categorizing questions before answering.\n6. Create questions together.', 1, 0, 3, 8, 20, 7.5),

('Before-During-After Reading Strategy', 'Structured approach to reading that builds comprehension at each stage.', 4, 'reading', 'Reading passage, BDA chart', '1. BEFORE reading:\n   - Look at title and pictures. Predict: "What might this be about?"\n   - Activate prior knowledge: "What do you already know about this?"\n2. DURING reading:\n   - Pause after each paragraph.\n   - Ask: "What just happened? What do you think will happen next?"\n   - Identify unfamiliar words and discuss meanings.\n3. AFTER reading:\n   - Summarize: "Tell me what the story was about in 3 sentences."\n   - Connect: "Has something like this happened to you?"\n   - Evaluate: "Did you like the story? Why or why not?"', 1, 1, 1, 8, 25, 8.5),

('Visualization Exercises', 'Learner creates mental images while listening to or reading text.', 4, 'visual', 'Reading passage, drawing materials', '1. Read a descriptive paragraph aloud slowly.\n2. Ask learner to close eyes and "see" the story in their mind.\n3. Ask: "What did you see? What colors? What sounds?"\n4. Learner draws what they imagined.\n5. Read another section. Learner adds to their drawing.\n6. Compare drawing to the text details.\n7. Discuss: "Did you imagine the same thing as the author described?"\n8. Practice with descriptive passages from Filipino and English.', 1, 1, 1, 6, 20, 7.0),

('Retelling and Summarizing', 'Learner practices retelling stories or information in their own words.', 4, 'drill', 'Reading passage, retelling rubric', '1. Read a short passage together.\n2. Close the book or turn over the paper.\n3. Ask: "Can you tell me what you just read?"\n4. Use prompts: "Who? What happened first? Then? Finally?"\n5. For informational text: "What are the 3 main things you learned?"\n6. Compare retelling to original - what was included? missed?\n7. Practice reducing to just 2-3 sentences (summarizing).\n8. Rate retelling: complete, partial, or minimal.', 1, 1, 2, 8, 15, 7.5);

-- ============================================================
-- SEED: System Settings
-- ============================================================
INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('app_name', 'BASA-PLUS-AI', 'string', 'Application display name'),
('school_year', '2025-2026', 'string', 'Current school year'),
('assessment_time_limit', '180', 'number', 'Maximum recording time in seconds'),
('min_words_for_assessment', '30', 'number', 'Minimum word count for assessment passages'),
('enable_practice_center', 'true', 'boolean', 'Enable learner practice center'),
('enable_comprehension_questions', 'true', 'boolean', 'Enable comprehension questions after assessment'),
('default_language', 'en', 'string', 'Default assessment language'),
('wpm_threshold_frustration', '50', 'number', 'WPM below this is frustration level'),
('ml_service_enabled', 'true', 'boolean', 'Enable ML classification service'),
('max_audio_size_mb', '25', 'number', 'Maximum audio file size in MB');
