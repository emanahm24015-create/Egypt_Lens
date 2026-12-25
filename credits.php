<?php
$base = "";
$page_title = "Photo credits - Egypt Through Another Lens";
include "includes/header.php";

// The credits live right here in this page, so no external file is needed.
// Format: our file | original file | photographer | license | link
$intro = "Photos come from Wikimedia Commons. Each file is used under the license shown. Resized to 1600px wide. Open the link for the full license terms.";
$lines = [
    'white-desert.jpg | White Desert Egypt 1.jpg | Myousry6666 | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:White_Desert_Egypt_1.jpg',
    'siwa-oasis.jpg | Siwa Oasis butte.jpg | 3family6 | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Siwa_Oasis_butte.jpg',
    'blue-hole.jpg | Blue Hole 2005.JPG | No machine-readable author provided. Nowic assumed (based on copyright claims). | Public domain | https://commons.wikimedia.org/wiki/File:Blue_Hole_2005.JPG',
    'abu-simbel.jpg | Templo de Nefertari, Abu Simbel, Egipto, 2022-04-02, DD 153.jpg | Diego Delso | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Templo_de_Nefertari,_Abu_Simbel,_Egipto,_2022-04-02,_DD_153.jpg',
    'muizz-street.jpg | Madrasa of al-Nasir Muhammad - Muizz Street Cairo (1).jpg | Radosław Botev | CC BY 3.0 pl | https://commons.wikimedia.org/wiki/File:Madrasa_of_al-Nasir_Muhammad_-_Muizz_Street_Cairo_(1).jpg',
    'wadi-el-hitan.jpg | Dorudon atrox fossil at Wadi El-Hitan, Egypt, March 2008.jpg | Clr202 (Christoph Rohner) at de.wikipedia | CC BY-SA 3.0 | https://commons.wikimedia.org/wiki/File:Dorudon_atrox_fossil_at_Wadi_El-Hitan,_Egypt,_March_2008.jpg',
    'philae.jpg | Temple of Isis in Philae.jpg | M.ramadan2014 | CC BY-SA 3.0 | https://commons.wikimedia.org/wiki/File:Temple_of_Isis_in_Philae.jpg',
    'License links: CC BY-SA 4.0 https://creativecommons.org/licenses/by-sa/4.0/ ; CC BY-SA 3.0 https://creativecommons.org/licenses/by-sa/3.0/ ; CC BY 3.0 pl https://creativecommons.org/licenses/by/3.0/pl/',
    'Changes: photos resized and compressed; CSS crops them to fit frames. Keep each photo under its original license.',
    'default.jpg is a generated abstract placeholder, not a real destination photograph.',
    '--- Gallery photos ---',
    'siwa-oasis-g1.jpg | Panoramic view of Siwa oasis from the top of shali citadel.jpg | Sara Nabih | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Panoramic_view_of_Siwa_oasis_from_the_top_of_shali_citadel.jpg',
    'siwa-oasis-g2.jpg | Siwa Oasis, Cleopatra\'s Bath, Egypt.jpg | Vyacheslav Argenberg | CC BY 4.0 | https://commons.wikimedia.org/wiki/File:Siwa_Oasis,_Cleopatra%27s_Bath,_Egypt.jpg',
    'white-desert-g1.jpg | White Desert, Rock formations in desert landscape, Egypt.jpg | Vyacheslav Argenberg | CC BY 4.0 | https://commons.wikimedia.org/wiki/File:White_Desert,_Rock_formations_in_desert_landscape,_Egypt.jpg',
    'white-desert-g2.jpg | White Desert, Palm in desert landscape, Egypt.jpg | Vyacheslav Argenberg | CC BY 4.0 | https://commons.wikimedia.org/wiki/File:White_Desert,_Palm_in_desert_landscape,_Egypt.jpg',
    'wadi-el-hitan-g1.jpg | Wadi Hitan (Whale Valley) Panorama.jpg | Tom Horton from Shanghai, China | CC BY-SA 2.0 | https://commons.wikimedia.org/wiki/File:Wadi_Hitan_(Whale_Valley)_Panorama.jpg',
    'wadi-el-hitan-g2.jpg | Wadi el Hitan 14.JPG | Hatem Moushir | Public domain | https://commons.wikimedia.org/wiki/File:Wadi_el_Hitan_14.JPG',
    'blue-hole-g1.jpg | Blue Whole, Dahab.jpg | Petar Milošević | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Blue_Whole,_Dahab.jpg',
    'blue-hole-g2.jpg | Dahab - The blue hole - panoramio.jpg | Francesco Lo Bello | CC BY 3.0 | https://commons.wikimedia.org/wiki/File:Dahab_-_The_blue_hole_-_panoramio.jpg',
    'abu-simbel-g1.jpg | Templo de Ramsés II, Abu Simbel, Egipto, 2022-04-02, DD 03.jpg | Diego Delso | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Templo_de_Rams%C3%A9s_II,_Abu_Simbel,_Egipto,_2022-04-02,_DD_03.jpg',
    'abu-simbel-g2.jpg | Templo de Ramsés II, Abu Simbel, Egipto, 2022-04-02, DD 26-28 HDR.jpg | Diego Delso | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:Templo_de_Rams%C3%A9s_II,_Abu_Simbel,_Egipto,_2022-04-02,_DD_26-28_HDR.jpg',
    'philae-g1.jpg | Temple of Isis in Philae.jpg | M.ramadan2014 | CC BY-SA 3.0 | https://commons.wikimedia.org/wiki/File:Temple_of_Isis_in_Philae.jpg',
    'philae-g2.jpg | PHILAE TEMPLE COLUMNS.jpg | Hesham Farouk Ragab | CC BY-SA 4.0 | https://commons.wikimedia.org/wiki/File:PHILAE_TEMPLE_COLUMNS.jpg',
    'muizz-street-g1.jpg | Madrasa of al-Nasir Muhammad - Muizz Street Cairo (2).jpg | Radosław Botev | CC BY 3.0 pl | https://commons.wikimedia.org/wiki/File:Madrasa_of_al-Nasir_Muhammad_-_Muizz_Street_Cairo_(2).jpg',
    'muizz-street-g2.jpg | Egypt, Cairo, Muizz Market Street, Islamic Cairo.jpg | Vyacheslav Argenberg | CC BY 4.0 | https://commons.wikimedia.org/wiki/File:Egypt,_Cairo,_Muizz_Market_Street,_Islamic_Cairo.jpg',
];
?>
<main class="block page-top">
  <div class="container narrow">
    <p class="kicker">Thank you</p>
    <h1 class="block-title">Photo credits</h1>
    <p class="lead-text"><?php echo e($intro); ?></p>
    <ul class="credit-list">
      <?php foreach ($lines as $line) { ?>
        <li><?php echo e($line); ?></li>
      <?php } ?>
    </ul>
  </div>
</main>
<?php include "includes/footer.php"; ?>
