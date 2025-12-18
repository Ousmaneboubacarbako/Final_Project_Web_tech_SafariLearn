CREATE DATABASE IF NOT EXISTS safarilearn_db;
USE safarilearn_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    total_points INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Animals Table
CREATE TABLE IF NOT EXISTS animals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    scientific_name VARCHAR(100),
    category VARCHAR(50),
    conservation_status VARCHAR(50),
    habitat VARCHAR(200),
    diet VARCHAR(100),
    description TEXT,
    behavior TEXT,
    conservation_efforts TEXT,
    threats TEXT,
    lifespan VARCHAR(50),
    weight VARCHAR(50),
    size VARCHAR(50),
    speed VARCHAR(50),
    population VARCHAR(100),
    gestation VARCHAR(50),
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Quizzes Table
CREATE TABLE IF NOT EXISTS quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    difficulty VARCHAR(50) NOT NULL, -- beginner, intermediate, advanced
    badge_id INT,
    passing_score INT DEFAULT 70,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Quiz Questions Table
CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer CHAR(1) NOT NULL, -- 'A', 'B', 'C', or 'D'
    points INT DEFAULT 10,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

-- Badges Table
CREATE TABLE IF NOT EXISTS badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(100), -- Font Awesome icon class
    difficulty VARCHAR(50), -- beginner, intermediate, advanced
    color VARCHAR(50), -- CSS color for badge
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- User Badges (Achievements)
CREATE TABLE IF NOT EXISTS user_badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    badge_id INT NOT NULL,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_badge (user_id, badge_id)
);

-- User Quiz Attempts
CREATE TABLE IF NOT EXISTS user_quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    percentage DECIMAL(5,2) NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

-- =====================================================
-- SAMPLE DATA: 20 ANIMALS (Birds, Mammals, Reptiles)
-- =====================================================

INSERT INTO animals (name, scientific_name, category, conservation_status, habitat, diet, description, behavior, conservation_efforts, threats, lifespan, weight, size, speed, population, gestation, image_url) VALUES

-- MAMMALS (10)
('African Elephant', 'Loxodonta africana', 'Mammal', 'Endangered', 'Savannas, Forests, Grasslands', 'Herbivore - Grasses, leaves, bark', 'The African elephant is the largest land animal on Earth. These magnificent creatures are known for their intelligence, strong family bonds, and remarkable memory. They play a crucial role in their ecosystem as ecosystem engineers.', 'Elephants live in matriarchal herds led by the oldest female. They communicate through low-frequency sounds that can travel several kilometers. They show empathy, grief, and can recognize themselves in mirrors.', 'Protected areas, anti-poaching patrols, community conservation programs, and wildlife corridors are being established. Organizations work with local communities to reduce human-elephant conflict.', 'Poaching for ivory, habitat loss due to agriculture expansion, and human-wildlife conflict', '60-70 years', '4,000-7,000 kg', '3-4 meters tall', '40 km/h', 'Approximately 415,000', '22 months', 'https://images.unsplash.com/photo-1564760055775-d63b17a55c44?w=800'),

('African Lion', 'Panthera leo', 'Mammal', 'Vulnerable', 'Savannas, Grasslands', 'Carnivore - Zebras, wildebeest, antelopes', 'The African lion is one of the most iconic animals on the continent, often referred to as the king of the jungle despite primarily inhabiting grasslands. Lions are the only cats that live in groups called prides.', 'Lions are highly social animals. Female lions do most of the hunting using coordinated tactics. Male lions defend territory and can roar up to 8 km away. They rest up to 20 hours per day.', 'Establishing protected areas, reducing human-lion conflict through community programs, anti-poaching initiatives, and creating wildlife corridors.', 'Habitat loss, human-wildlife conflict, reduced prey availability, retaliatory killings', '10-14 years (wild)', '190-260 kg (males)', '1.2 meters tall', '80 km/h', 'Approximately 20,000', '110 days', 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?w=800'),

('Black Rhinoceros', 'Diceros bicornis', 'Mammal', 'Critically Endangered', 'Savannas, Shrublands', 'Herbivore - Leafy plants, branches, shoots', 'The black rhinoceros is known for its hooked upper lip, which distinguishes it from the square-lipped white rhino. Despite their name, they are gray in color and are browsers rather than grazers.', 'Black rhinos are generally solitary and can be quite aggressive. They have poor eyesight but excellent hearing and smell. They are most active during morning and evening hours.', 'Intensive protection and monitoring, translocation to safer areas, dehorning programs, and community conservancies with trained rangers.', 'Poaching for their horns, habitat loss, and competition for resources', '35-50 years', '800-1,400 kg', '1.4-1.8 meters tall', '55 km/h', 'Approximately 5,600', '15-16 months', 'https://images.unsplash.com/photo-1551316679-9c6ae9dec224?w=800'),

('Cheetah', 'Acinonyx jubatus', 'Mammal', 'Vulnerable', 'Grasslands, Savannas', 'Carnivore - Gazelles, impalas, hares', 'The cheetah is the fastest land animal, capable of reaching incredible speeds. Unlike other big cats, cheetahs cannot roar but make chirping sounds. They have distinctive black tear marks running from their eyes.', 'Cheetahs hunt during the day using their exceptional eyesight. They stalk prey closely before a high-speed chase. Mothers raise cubs alone, teaching them hunting skills for about 18 months.', 'Protected breeding programs, wildlife corridors, livestock guard dogs to reduce conflict, and community education programs.', 'Habitat loss, human-wildlife conflict, declining prey base, genetic diversity issues', '10-12 years (wild)', '40-65 kg', '70-90 cm tall', '120 km/h', 'Approximately 7,000', '90-95 days', 'https://images.unsplash.com/photo-1533515138860-706e1c28d6a1?w=800'),

('Mountain Gorilla', 'Gorilla beringei beringei', 'Mammal', 'Endangered', 'Mountain forests, Bamboo forests', 'Herbivore - Leaves, shoots, stems, fruits', 'Mountain gorillas are one of our closest relatives, sharing 98% of our DNA. These gentle giants live in the forests of central Africa and are known for their intelligence and complex social structures.', 'Gorillas live in groups led by a dominant silverback male. They are generally peaceful and spend most of their day eating and resting. They communicate through vocalizations, gestures, and body postures.', 'Strict protection in national parks, anti-poaching patrols, veterinary care, controlled tourism that funds conservation, and community involvement programs.', 'Habitat loss, poaching, disease transmission from humans, civil unrest', '35-40 years (wild)', '140-200 kg', '1.2-1.8 meters tall', '40 km/h', 'Approximately 1,063', '8.5 months', 'https://images.unsplash.com/photo-1551969014-7d2c4cddf0b6?w=800'),

('African Wild Dog', 'Lycaon pictus', 'Mammal', 'Endangered', 'Savannas, Open woodlands', 'Carnivore - Antelopes, warthogs, rodents', 'African wild dogs are highly social carnivores with unique mottled coats. They are one of the most efficient hunters in Africa with an 80% success rate, hunting in coordinated packs.', 'Wild dogs live in packs with complex social hierarchies. They are caring for injured and elderly members. Pups are raised communally, and the pack votes on hunting decisions by sneezing.', 'Protected areas expanded, vaccination programs against diseases, wildlife corridors, community-based conservation, and conflict mitigation strategies.', 'Habitat fragmentation, disease (rabies, distemper), human persecution, road accidents', '10-12 years', '18-36 kg', '60-75 cm tall', '66 km/h', 'Approximately 6,600', '69-73 days', 'https://images.unsplash.com/photo-1614027164847-1b28cfe1df60?w=800'),

('Giraffe', 'Giraffa camelopardalis', 'Mammal', 'Vulnerable', 'Savannas, Woodlands', 'Herbivore - Acacia leaves, fruits', 'Giraffes are the tallest land animals, with long necks that allow them to reach leaves high in trees. Each giraffe has a unique spot pattern, like human fingerprints.', 'Giraffes are social animals living in loose herds. Despite their height, they can run fast and fight with powerful kicks. They sleep only 30 minutes per day in short intervals.', 'Anti-poaching measures, habitat protection, translocation programs, community conservancies, and giraffe-friendly land use planning.', 'Habitat loss and fragmentation, poaching, civil unrest, climate change', '25 years (wild)', '800-1,200 kg', '4.3-5.7 meters tall', '60 km/h', 'Approximately 117,000', '15 months', 'https://images.unsplash.com/photo-1547721064-da6cfb341d50?w=800'),

('Zebra', 'Equus quagga', 'Mammal', 'Near Threatened', 'Grasslands, Savannas', 'Herbivore - Grasses, leaves, bark', 'Zebras are known for their distinctive black and white stripes, which are unique to each individual. These patterns may help with camouflage, temperature regulation, and deterring flies.', 'Zebras are social animals living in family groups led by a stallion. They migrate in large herds following rainfall patterns. They have excellent hearing and eyesight for predator detection.', 'Protected migration routes, anti-poaching programs, habitat conservation, and community wildlife areas that benefit local people.', 'Habitat loss, hunting for meat and skins, competition with livestock, drought', '25 years (wild)', '350-450 kg', '1.2-1.4 meters tall', '65 km/h', 'Approximately 500,000', '12-13 months', 'https://images.unsplash.com/photo-1583083527882-4bee9aba2eea?w=800'),

('African Leopard', 'Panthera pardus pardus', 'Mammal', 'Vulnerable', 'Forests, Savannas, Mountains', 'Carnivore - Antelopes, monkeys, fish', 'African leopards are solitary, adaptable big cats known for their strength and stealth. They are excellent climbers and often drag prey into trees to avoid scavengers.', 'Leopards are nocturnal and highly territorial. Males and females only meet for mating. They communicate through vocalizations called sawing and scent marking.', 'Protected areas, anti-poaching initiatives, human-wildlife conflict mitigation, and community-based conservation programs.', 'Habitat loss, human-wildlife conflict, poaching for skin and body parts, prey depletion', '12-17 years (wild)', '30-90 kg', '60-70 cm tall', '58 km/h', 'Unknown, declining', '90-105 days', 'https://images.unsplash.com/photo-1456926631375-92c8ce872def?w=800'),

('Hippopotamus', 'Hippopotamus amphibius', 'Mammal', 'Vulnerable', 'Rivers, Lakes, Wetlands', 'Herbivore - Grasses', 'Hippos are large, mostly herbivorous mammals spending most of their day in water to keep cool. Despite their appearance, they are one of the most dangerous animals in Africa.', 'Hippos are social, living in groups called pods. They leave water at night to graze. Males are territorial and aggressive. They can hold their breath underwater for up to 5 minutes.', 'Protected water bodies, anti-poaching patrols, habitat restoration, and conflict mitigation including barriers and community education.', 'Habitat loss, poaching for meat and ivory teeth, water pollution, human encroachment', '40-50 years', '1,500-3,200 kg', '1.5 meters tall', '30 km/h (land)', 'Approximately 130,000', '8 months', 'https://images.unsplash.com/photo-1623788763356-c4ade32f1579?w=800'),

-- BIRDS (5)
('African Fish Eagle', 'Haliaeetus vocifer', 'Bird', 'Least Concern', 'Rivers, Lakes, Wetlands', 'Carnivore - Fish, waterfowl', 'The African fish eagle is a large bird of prey known for its distinctive call, often associated with Africa. They have striking plumage with a white head and chestnut body.', 'These eagles are monogamous, often pairing for life. They are skilled hunters, swooping down to catch fish with their talons. They build large nests near water and are territorial.', 'Wetland conservation, pollution control, sustainable fishing practices, and protection from human disturbance at nesting sites.', 'Water pollution, habitat degradation, overfishing reducing prey, disturbance at nesting sites', '12-24 years', '2-3.6 kg', 'Wingspan: 2-2.4 meters', '70 km/h (diving)', 'Stable, widespread', '42-45 days', 'https://images.unsplash.com/photo-1611696651109-c5c68e75a5f8?w=800'),

('Grey Crowned Crane', 'Balearica regulorum', 'Bird', 'Endangered', 'Wetlands, Grasslands', 'Omnivore - Seeds, insects, small vertebrates', 'The grey crowned crane is a beautiful bird with a crown of golden feathers. It is the national bird of Uganda and is known for its elaborate courtship dances.', 'These cranes are social birds, often found in pairs or small groups. They perform spectacular dancing displays, involving jumping, running, and wing flapping. They roost in trees at night.', 'Wetland restoration, captive breeding programs, community education, anti-poaching measures, and legal trade regulation.', 'Wetland drainage, illegal capture for trade, pesticide use, habitat conversion to agriculture', '22-35 years', '3.5 kg', 'Height: 1 meter', '56 km/h', 'Approximately 58,000', '28-31 days', 'https://images.unsplash.com/photo-1597844686813-f0d29be3db96?w=800'),

('Secretary Bird', 'Sagittarius serpentarius', 'Bird', 'Endangered', 'Grasslands, Savannas', 'Carnivore - Snakes, insects, small mammals', 'The secretary bird is a large, mostly terrestrial bird of prey with distinctive long legs and crest feathers. It is famous for its ability to kill snakes by stomping on them.', 'Secretary birds are monogamous and hunt by walking through grasslands. They deliver powerful strikes with their feet to stun prey. They build large nests in acacia trees.', 'Grassland habitat protection, anti-poaching laws, research and monitoring programs, and education about their ecological importance.', 'Habitat loss to agriculture, overgrazing reducing prey, persecution, and collisions with power lines', '10-15 years', '3.5-4.5 kg', 'Height: 1.3 meters', '20 km/h (running)', 'Declining, population unstable', '45-50 days', 'https://images.unsplash.com/photo-1603048588665-791ca8ebe706?w=800'),

('Ostrich', 'Struthio camelus', 'Bird', 'Least Concern', 'Savannas, Semi-arid regions', 'Omnivore - Plants, seeds, insects', 'The ostrich is the largest and heaviest living bird. Unable to fly, they compensate with powerful legs that can cover 5 meters in a single stride and deliver deadly kicks.', 'Ostriches live in nomadic groups of 5-50 birds. Males perform elaborate courtship dances. They can survive without water for days, getting moisture from plants they eat.', 'Sustainable farming practices, habitat conservation, anti-poaching measures, and community-based conservation initiatives.', 'Habitat loss, hunting for feathers and meat, egg collection, climate change', '30-40 years', '100-160 kg', 'Height: 2-2.8 meters', '70 km/h', 'Stable, common', '42-46 days', 'https://images.unsplash.com/photo-1601847441788-53ee45bc1f89?w=800'),

('Shoebill Stork', 'Balaeniceps rex', 'Bird', 'Vulnerable', 'Freshwater swamps, Wetlands', 'Carnivore - Fish, frogs, small crocodiles', 'The shoebill is a large wading bird named for its massive shoe-shaped bill. This prehistoric-looking bird can stand motionless for hours waiting for prey.', 'Shoebills are solitary birds with slow, deliberate movements. They bow to each other in greeting and make machine-gun-like rattling sounds. They nest in isolated wetland areas.', 'Wetland protection, anti-disturbance measures during breeding, community awareness programs, and ecotourism that benefits conservation.', 'Wetland degradation, disturbance during breeding, hunting, habitat conversion for agriculture', '35 years', '4-7 kg', 'Height: 1.1-1.4 meters', '35 km/h', 'Approximately 8,000', '30 days', 'https://images.unsplash.com/photo-1611689016160-7e3647d1e0d8?w=800'),

-- REPTILES (5)
('Nile Crocodile', 'Crocodylus niloticus', 'Reptile', 'Least Concern', 'Rivers, Lakes, Marshlands', 'Carnivore - Fish, mammals, birds', 'The Nile crocodile is one of the largest reptiles in the world and an apex predator in African waterways. They have existed for millions of years with little evolutionary change.', 'These crocodiles are ambush predators, using stealth and explosive power. They are social, often basking in groups. Females are caring mothers, guarding nests and helping hatchlings to water.', 'Protected areas, sustainable use programs, anti-poaching measures, and community-based conservation projects.', 'Habitat destruction, pollution, hunting for skin and meat, human-wildlife conflict', '70-100 years', '225-750 kg', '3.5-5 meters long', '30-35 km/h (in water)', 'Stable, 250,000-500,000', '80-90 days', 'https://images.unsplash.com/photo-1562859047-5a311f604fde?w=800'),

('African Rock Python', 'Python sebae', 'Reptile', 'Near Threatened', 'Savannas, Forests, Rocky areas', 'Carnivore - Mammals, birds, occasionally small antelope', 'The African rock python is one of the largest snake species in the world. Non-venomous, it kills prey by constriction and can swallow animals much larger than its head.', 'These pythons are solitary and primarily nocturnal. They are excellent swimmers and climbers. Females coil around their eggs to protect and thermoregulate them during incubation.', 'Habitat protection, education about ecological importance, anti-poaching laws, and research on population dynamics.', 'Habitat loss, persecution by humans due to fear, skin trade, road mortality', '20-30 years', '40-120 kg', '3-5 meters long', '1.6 km/h', 'Unknown, declining', '65-80 days', 'https://images.unsplash.com/photo-1531408985461-86ff08a078cc?w=800'),

('Nile Monitor', 'Varanus niloticus', 'Reptile', 'Least Concern', 'Near water, Savannas', 'Carnivore - Fish, frogs, birds, eggs, small mammals', 'Nile monitors are large, aggressive lizards found near water. They are excellent swimmers with powerful tails and sharp claws, making them formidable predators.', 'These monitors are diurnal and territorial. They are intelligent problem-solvers and can count, plan ahead, and have good memories. They often raid crocodile nests for eggs.', 'Habitat conservation, legal protections, sustainable use policies, and education about their ecological role.', 'Habitat destruction, persecution, collection for pet trade, pollution', '10-20 years', '5-15 kg', '1.5-2.1 meters long', '30 km/h', 'Stable, common', '50-60 days', 'https://images.unsplash.com/photo-1530595467537-0b5996c41f2d?w=800'),

('Chameleon (Panther)', 'Furcifer pardalis', 'Reptile', 'Least Concern', 'Forests, Coastal regions', 'Carnivore - Insects, small birds', 'Panther chameleons are renowned for their incredible ability to change colors, used for communication and temperature regulation. They have independently mobile eyes and projectile tongues.', 'Chameleons are solitary and territorial. Males are more colorful than females. They move slowly and deliberately, using their prehensile tail and zygodactyl feet to grip branches.', 'Habitat preservation, sustainable trade regulations, captive breeding programs, and protection from over-collection.', 'Habitat loss, collection for pet trade, deforestation, climate change', '5-7 years', '140-180 grams', '35-50 cm long', 'Very slow', 'Stable in protected areas', '30-45 days', 'https://images.unsplash.com/photo-1569675232123-747f7d197fa6?w=800'),

('Leopard Tortoise', 'Stigmochelys pardalis', 'Reptile', 'Least Concern', 'Grasslands, Savannas', 'Herbivore - Grasses, succulents, fruits', 'The leopard tortoise is a large, beautifully marked tortoise named for its spotted shell pattern. They are long-lived and can survive in harsh, dry environments.', 'These tortoises are solitary herbivores spending their day grazing. During extreme heat or cold, they seek shelter. They have excellent drought resistance and can go long periods without water.', 'Habitat conservation, anti-poaching measures, trade regulation, and protection from collection for pet trade.', 'Habitat loss, collection for pet trade, bush fires, road mortality', '50-100 years', '18-30 kg', '40-70 cm long', '0.3 km/h', 'Common, stable', '12-15 months', 'https://images.unsplash.com/photo-1586110920250-e2040c7c9a43?w=800');

-- =====================================================
-- BADGES DATA
-- =====================================================

INSERT INTO badges (name, description, icon, difficulty, color) VALUES
('Wildlife Explorer', 'Complete your first quiz about African wildlife', 'fa-compass', 'beginner', '#4CAF50'),
('Conservation Rookie', 'Score 70% or higher on a beginner quiz', 'fa-seedling', 'beginner', '#8BC34A'),
('Animal Expert', 'Score 80% or higher on an intermediate quiz', 'fa-graduation-cap', 'intermediate', '#FF9800'),
('Wildlife Guardian', 'Score 90% or higher on an advanced quiz', 'fa-shield-alt', 'advanced', '#F44336'),
('Perfect Score', 'Achieve 100% on any quiz', 'fa-trophy', 'advanced', '#FFD700'),
('Bird Watcher', 'Complete a quiz about African birds', 'fa-dove', 'intermediate', '#03A9F4'),
('Mammal Master', 'Complete a quiz about African mammals', 'fa-paw', 'intermediate', '#9C27B0'),
('Reptile Researcher', 'Complete a quiz about African reptiles', 'fa-dragon', 'intermediate', '#009688'),
('Conservation Champion', 'Complete all quizzes with 80% or higher', 'fa-medal', 'advanced', '#E91E63'),
('Quick Learner', 'Complete 3 quizzes in one day', 'fa-bolt', 'intermediate', '#FFEB3B');

-- =====================================================
-- QUIZZES DATA
-- =====================================================

-- Beginner Quiz
INSERT INTO quizzes (title, description, difficulty, badge_id, passing_score) VALUES
('African Wildlife Basics', 'Test your knowledge of African animals and their characteristics', 'beginner', 1, 70);

SET @beginner_quiz_id = LAST_INSERT_ID();

INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer, points) VALUES
(@beginner_quiz_id, 'Which is the largest land animal on Earth?', 'Lion', 'Giraffe', 'African Elephant', 'Hippopotamus', 'C', 10),
(@beginner_quiz_id, 'What is a group of lions called?', 'Pack', 'Herd', 'Pride', 'Flock', 'C', 10),
(@beginner_quiz_id, 'Which animal is known as the fastest land animal?', 'Lion', 'Leopard', 'Cheetah', 'Wild Dog', 'C', 10),
(@beginner_quiz_id, 'What is the distinctive feature of a giraffe?', 'Long tail', 'Long neck', 'Large ears', 'Sharp teeth', 'B', 10),
(@beginner_quiz_id, 'Which animal has black and white stripes?', 'Leopard', 'Zebra', 'Giraffe', 'Wildebeest', 'B', 10),
(@beginner_quiz_id, 'What do elephants primarily eat?', 'Meat', 'Fish', 'Plants', 'Insects', 'C', 10),
(@beginner_quiz_id, 'Which bird is known for its shoe-shaped bill?', 'Eagle', 'Crane', 'Shoebill Stork', 'Ostrich', 'C', 10),
(@beginner_quiz_id, 'How many months is an elephant pregnant?', '9 months', '12 months', '18 months', '22 months', 'D', 10),
(@beginner_quiz_id, 'Which is the largest living bird?', 'Eagle', 'Crane', 'Secretary Bird', 'Ostrich', 'D', 10),
(@beginner_quiz_id, 'What habitat do hippos prefer?', 'Desert', 'Mountains', 'Water bodies', 'Dense forest', 'C', 10);

-- Intermediate Quiz
INSERT INTO quizzes (title, description, difficulty, badge_id, passing_score) VALUES
('Conservation & Behavior', 'Learn about animal behavior and conservation status', 'intermediate', 3, 70);

SET @intermediate_quiz_id = LAST_INSERT_ID();

INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer, points) VALUES
(@intermediate_quiz_id, 'What is the conservation status of the Black Rhinoceros?', 'Vulnerable', 'Endangered', 'Critically Endangered', 'Extinct', 'C', 15),
(@intermediate_quiz_id, 'How do African wild dogs make pack decisions?', 'Fighting', 'Sneezing', 'Roaring', 'Dancing', 'B', 15),
(@intermediate_quiz_id, 'What percentage of DNA do humans share with gorillas?', '75%', '85%', '98%', '100%', 'C', 15),
(@intermediate_quiz_id, 'Which animal stores prey in trees?', 'Lion', 'Leopard', 'Cheetah', 'Wild Dog', 'B', 15),
(@intermediate_quiz_id, 'What is the main threat to African elephants?', 'Natural predators', 'Disease', 'Poaching for ivory', 'Old age', 'C', 15),
(@intermediate_quiz_id, 'How fast can a cheetah run?', '80 km/h', '100 km/h', '120 km/h', '140 km/h', 'C', 15),
(@intermediate_quiz_id, 'Which bird performs elaborate courtship dances?', 'Fish Eagle', 'Grey Crowned Crane', 'Shoebill', 'Ostrich', 'B', 15),
(@intermediate_quiz_id, 'How long can a Nile crocodile live?', '30-40 years', '50-60 years', '70-100 years', 'Over 150 years', 'C', 15),
(@intermediate_quiz_id, 'What is unique about secretary birds?', 'They swim', 'They kill snakes by stomping', 'They fly backwards', 'They change colors', 'B', 15),
(@intermediate_quiz_id, 'How many hours per day do lions typically rest?', '5 hours', '10 hours', '15 hours', '20 hours', 'D', 15);

-- Advanced Quiz
INSERT INTO quizzes (title, description, difficulty, badge_id, passing_score) VALUES
('Wildlife Expert Challenge', 'The ultimate test of your African wildlife knowledge', 'advanced', 4, 80);

SET @advanced_quiz_id = LAST_INSERT_ID();

INSERT INTO quiz_questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer, points) VALUES
(@advanced_quiz_id, 'What is the scientific name for the African Lion?', 'Panthera leo', 'Panthera pardus', 'Panthera tigris', 'Acinonyx jubatus', 'A', 20),
(@advanced_quiz_id, 'Approximately how many mountain gorillas exist in the wild?', '500', '1,063', '5,000', '10,000', 'B', 20),
(@advanced_quiz_id, 'What is the gestation period of a Black Rhinoceros?', '9 months', '12 months', '15-16 months', '22 months', 'C', 20),
(@advanced_quiz_id, 'What is the success rate of African wild dogs when hunting?', '30%', '50%', '80%', '95%', 'C', 20),
(@advanced_quiz_id, 'How far can a lion\'s roar be heard?', '2 kilometers', '5 kilometers', '8 kilometers', '15 kilometers', 'C', 20),
(@advanced_quiz_id, 'What is the primary reason chameleons change color?', 'Camouflage only', 'Temperature and communication', 'To scare predators', 'To attract prey', 'B', 20),
(@advanced_quiz_id, 'How long can leopard tortoises live?', '20-30 years', '30-50 years', '50-100 years', 'Over 150 years', 'C', 20),
(@advanced_quiz_id, 'What is the population estimate of Grey Crowned Cranes?', '10,000', '28,000', '58,000', '150,000', 'C', 20),
(@advanced_quiz_id, 'How do shoebill storks greet each other?', 'Dance', 'Sing', 'Bow', 'Touch beaks', 'C', 20),
(@advanced_quiz_id, 'Which animal can survive days without water?', 'Lion', 'Elephant', 'Ostrich', 'Hippo', 'C', 20);
