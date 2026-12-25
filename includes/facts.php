<?php
// Extra facts about each place: where it is, when to go, how to get there,
// and the extra photos for the gallery. Keyed by post id.

function post_facts() {
    return [
        1 => [ // Siwa Oasis
            "place" => "Siwa Oasis",
            "lat" => 29.20, "lon" => 25.52,
            "best" => "October to April, when the desert days are warm and the nights are cool.",
            "getting" => "About 8 hours by car or bus from Cairo, through Marsa Matrouh on the north coast.",
            "miss" => "Floating in a salt lake at sunset - you cannot sink, no matter how hard you try.",
            "gallery" => ["siwa-oasis-g1.jpg", "siwa-oasis-g2.jpg"],
        ],
        2 => [ // The White Desert
            "place" => "The White Desert",
            "lat" => 27.06, "lon" => 27.97,
            "best" => "October to March. Camp on a full-moon night if you can - the white rocks glow.",
            "getting" => "About 5 hours from Cairo to Bahariya or Farafra oasis, then a 4x4 tour into the reserve.",
            "miss" => "The moment the rocks turn orange, then pink, then silver as the sun goes down.",
            "gallery" => ["white-desert-g1.jpg", "white-desert-g2.jpg"],
        ],
        3 => [ // Wadi El Hitan
            "place" => "Wadi El Hitan",
            "lat" => 29.27, "lon" => 30.04,
            "best" => "November to February, when the Fayoum desert is cool enough for walking.",
            "getting" => "About 3 hours from Cairo through Fayoum. The last part of the road needs a 4x4.",
            "miss" => "The full skeleton of a Basilosaurus whale, lying in the sand where it was found.",
            "gallery" => ["wadi-el-hitan-g1.jpg", "wadi-el-hitan-g2.jpg"],
        ],
        4 => [ // The Blue Hole
            "place" => "Dahab, South Sinai",
            "lat" => 28.57, "lon" => 34.51,
            "best" => "April to June and September to November, when the water and the air are both warm.",
            "getting" => "Fly or take a bus to Sharm El Sheikh, then about one hour by road to Dahab.",
            "miss" => "Snorkelling over the coral gardens right beside the hole - no diving license needed.",
            "gallery" => ["blue-hole-g1.jpg", "blue-hole-g2.jpg"],
        ],
        5 => [ // Abu Simbel
            "place" => "Abu Simbel",
            "lat" => 22.34, "lon" => 31.63,
            "best" => "October to April. On 22 February and 22 October the rising sun lights the statues inside.",
            "getting" => "Fly from Aswan, or drive about 3 hours through the desert in a convoy.",
            "miss" => "Standing between the four giant statues of Ramesses II at sunrise, before the crowds.",
            "gallery" => ["abu-simbel-g1.jpg", "abu-simbel-g2.jpg"],
        ],
        6 => [ // Philae
            "place" => "Philae Island, Aswan",
            "lat" => 24.03, "lon" => 32.88,
            "best" => "October to April. Go late in the afternoon and stay for the evening light.",
            "getting" => "From Aswan, a short taxi ride to the marina, then a small motorboat to the island.",
            "miss" => "The boat ride itself - the temple slowly appears between the rocks and the palms.",
            "gallery" => ["philae-g1.jpg", "philae-g2.jpg"],
        ],
        7 => [ // Al-Muizz Street
            "place" => "Al-Muizz Street, Cairo",
            "lat" => 30.05, "lon" => 31.26,
            "best" => "All year. Go early in the morning for quiet, or in the evening when the lanterns glow.",
            "getting" => "In the heart of Islamic Cairo - a taxi to Bab Zuweila, then walk north through the old gates.",
            "miss" => "Climbing the minarets of Bab Zuweila for the best view over the old city.",
            "gallery" => ["muizz-street-g1.jpg", "muizz-street-g2.jpg"],
        ],
    ];
}
