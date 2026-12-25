-- Egypt Through Another Lens
-- Database: egypt_lens_db  (2 related tables: categories and posts)


DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;

-- Table 1: categories
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 2: posts (every post is one destination story, and belongs to one category)
CREATE TABLE posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  category_id INT NOT NULL,
  status ENUM('published','draft') NOT NULL DEFAULT 'published',
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('Hidden Places'),
('Historical Places'),
('Nature'),
('Beaches'),
('Culture');

INSERT INTO posts (title, content, category_id, status, image, created_at) VALUES
('Siwa Oasis: The Edge of the Desert',
'Far in the Western Desert, close to the Libyan border, a green island of palm trees and salt lakes rises out of the sand. This is Siwa Oasis, and for most of history it felt like the end of the world.

The people of Siwa are Amazigh, and they still speak their own language, Siwi. Their old town is built around a fortress made of kershef, a mix of salt and mud that melts a little with every rare rainfall.

Long ago travellers crossed the desert to ask the oracle of Amun a question. Alexander the Great is said to have made this journey. Today you can float in a salt lake, drink tea under the palms, and watch the sun fall behind the dunes.',
1, 'published', 'siwa-oasis-g2.jpg', '2026-11-01 10:00:00'),

('The White Desert: A Landscape from Another Planet',
'North of Farafra Oasis, the wind has been carving chalk rock for thousands of years. The result is a field of white shapes that look like mushrooms, icebergs and sleeping animals.

Most visitors come for the night. When the sun goes down the rocks turn orange, then pink, then silver under the moon. Camping here is simple: a blanket, a fire, and more stars than you have ever seen.

If you are quiet you may spot a fennec fox, the small desert fox with huge ears. Please take your trash with you. This is a protected area and it only stays beautiful if we respect it.',
3, 'published', 'white-desert.jpg', '2026-11-03 10:00:00'),

('Wadi El Hitan: The Valley of the Whales',
'Around 40 million years ago this dry valley in Fayoum was under the sea. Today it is one of the best places on Earth to see how whales lost their legs and became ocean animals.

Skeletons of early whales such as Basilosaurus and Dorudon lie in the sand exactly where they were found. Small signs along the walking trails explain each fossil, so you can read the story of evolution while you walk.

UNESCO named Wadi El Hitan a World Heritage Site in 2005. It is only a short drive from Cairo, yet very few people know it exists.',
3, 'published', 'wadi-el-hitan.jpg', '2026-11-05 10:00:00'),

('The Blue Hole of Dahab',
'On the Red Sea coast of South Sinai, the sea floor drops suddenly into a deep circle of dark blue water. Divers call it the Blue Hole, and it is one of the most famous dive sites in the world.

The reef next to it is full of colourful fish and is easy to enjoy with just a mask and snorkel. The hole itself is very deep, about one hundred metres, and dives here need a trained instructor and a lot of experience.

After the water, spend the evening in Dahab town. Sit at a seaside cafe, eat grilled fish, and listen to the waves.',
4, 'published', 'blue-hole.jpg', '2026-11-08 10:00:00'),

('Abu Simbel: The Temple That Was Moved',
'More than three thousand years ago King Ramesses II ordered two temples to be carved into a cliff beside the Nile. The big temple has four giant statues of the king. The smaller one honours his wife Nefertari and the goddess Hathor.

In the 1960s the rising water of Lake Nasser, behind the Aswan High Dam, was about to cover them. Engineers cut the temples into huge blocks and rebuilt them on higher ground, a project supported by UNESCO and many countries.

Twice a year, the morning sun reaches deep inside the big temple and lights up the statues in the inner room. People travel from all over the world to see it.',
2, 'published', 'abu-simbel.jpg', '2026-11-10 10:00:00'),

('Philae: The Island Temple of Isis',
'Philae was built for the goddess Isis and was one of the last places where the ancient Egyptian religion was practised. Its columns and gateways are covered with carvings of gods and offerings.

When the Aswan dams raised the Nile, the island went under water. In the 1970s the whole temple complex was taken apart and rebuilt, stone by stone, on nearby Agilkia Island.

Reach it by a short boat ride from Aswan. Go in the late afternoon, when the light turns the sandstone gold and the crowds are smaller.',
2, 'published', 'philae.jpg', '2026-11-12 10:00:00'),

('Al-Muizz Street: A Museum Without Walls',
'In the heart of Islamic Cairo, Al-Muizz Street is one of the richest collections of medieval Islamic buildings in the world. Mosques, schools, gates and markets stand side by side along a few hundred metres.

The street was named after the Fatimid caliph al-Muizz. The buildings come from later periods, including the Mamluk age, with tall minarets and carved stone doorways. One example is the Madrasa of al-Nasir Muhammad.

Walk it slowly in the evening, when the stone glows under the lights and the shops open. Stop for tea, and look up at the details above the shop signs.',
5, 'published', 'muizz-street.jpg', '2026-11-14 10:00:00'),

('Hidden Notes From the Road (draft)',
'This story is still a draft. It is here so you can test the Published and Draft status: visitors cannot see it, but the admin can.',
1, 'draft', NULL, '2026-11-15 10:00:00');
