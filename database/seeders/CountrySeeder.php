<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('countries')->insert([
            [
                'id' => 1,
                'name' => 'France',
                'tagline' => 'Negara Eropa Barat yang terkenal dengan seni, mode, kuliner, dan landmark seperti Menara Eiffel.',
                'image' => 'https://flagcdn.com/w640/fr.png',
            ],
            [
                'id' => 2,
                'name' => 'Italy',
                'tagline' => 'Negara Eropa Selatan dengan warisan Romawi, kota seni Renaissance, dan kuliner khas.',
                'image' => 'https://flagcdn.com/w640/it.png',
            ],
            [
                'id' => 3,
                'name' => 'United Kingdom',
                'tagline' => 'Negara kepulauan di Eropa Barat yang dikenal dengan sejarah kerajaan, budaya, dan landmark bersejarah.',
                'image' => 'https://flagcdn.com/w640/gb.png',
            ],
            [
                'id' => 4,
                'name' => 'United States',
                'tagline' => 'Negara luas di Amerika Utara dengan kota-kota ikonik, taman nasional, dan keragaman budaya.',
                'image' => 'https://flagcdn.com/w640/us.png',
            ],
            [
                'id' => 5,
                'name' => 'Japan',
                'tagline' => 'Negara Asia Timur yang memadukan teknologi modern, tradisi, kuil, dan keindahan alam.',
                'image' => 'https://flagcdn.com/w640/jp.png',
            ],
            [
                'id' => 6,
                'name' => 'United Arab Emirates',
                'tagline' => 'Negara di Jazirah Arab yang dikenal dengan kota modern, arsitektur megah, dan kawasan gurun.',
                'image' => 'https://flagcdn.com/w640/ae.png',
            ],
            [
                'id' => 7,
                'name' => 'Singapore',
                'tagline' => 'Negara-kota di Asia Tenggara yang terkenal dengan kawasan metropolitan, taman kota, dan kuliner multikultural.',
                'image' => 'https://flagcdn.com/w640/sg.png',
            ],
            [
                'id' => 8,
                'name' => 'Thailand',
                'tagline' => 'Negara Asia Tenggara dengan kuil Buddha, pantai tropis, pasar, dan tradisi kuliner yang kuat.',
                'image' => 'https://flagcdn.com/w640/th.png',
            ],
            [
                'id' => 9,
                'name' => 'China',
                'tagline' => 'Negara Asia Timur dengan sejarah panjang, kota metropolitan, dan warisan budaya yang luas.',
                'image' => 'https://flagcdn.com/w640/cn.png',
            ],
            [
                'id' => 10,
                'name' => 'South Korea',
                'tagline' => 'Negara Asia Timur yang menggabungkan istana bersejarah, budaya populer, teknologi, dan kuliner.',
                'image' => 'https://flagcdn.com/w640/kr.png',
            ],
            [
                'id' => 11,
                'name' => 'Türkiye',
                'tagline' => 'Negara lintas Eropa dan Asia dengan situs kuno, arsitektur Ottoman, serta lanskap yang beragam.',
                'image' => 'https://flagcdn.com/w640/tr.png',
            ],
            [
                'id' => 12,
                'name' => 'Palestine',
                'tagline' => 'Wilayah bersejarah di Timur Tengah dengan warisan budaya dan situs penting bagi berbagai komunitas.',
                'image' => 'https://flagcdn.com/w640/ps.png',
            ],
            [
                'id' => 13,
                'name' => 'Egypt',
                'tagline' => 'Negara Afrika Utara yang dikenal dengan peradaban Mesir kuno, Sungai Nil, dan piramida Giza.',
                'image' => 'https://flagcdn.com/w640/eg.png',
            ],
            [
                'id' => 14,
                'name' => 'Morocco',
                'tagline' => 'Negara Afrika Utara dengan medina, pasar tradisional, pegunungan Atlas, dan arsitektur khas.',
                'image' => 'https://flagcdn.com/w640/ma.png',
            ],
            [
                'id' => 15,
                'name' => 'South Africa',
                'tagline' => 'Negara di ujung selatan Afrika dengan taman safari, pegunungan, pantai, dan kota kosmopolitan.',
                'image' => 'https://flagcdn.com/w640/za.png',
            ],
            [
                'id' => 16,
                'name' => 'Australia',
                'tagline' => 'Negara sekaligus benua di belahan selatan dengan pantai, kawasan alam luas, dan kota modern.',
                'image' => 'https://flagcdn.com/w640/au.png',
            ],
            [
                'id' => 17,
                'name' => 'New Zealand',
                'tagline' => 'Negara kepulauan di Pasifik Selatan dengan pegunungan, danau, fjord, dan lanskap alam.',
                'image' => 'https://flagcdn.com/w640/nz.png',
            ],
            [
                'id' => 18,
                'name' => 'Brazil',
                'tagline' => 'Negara terbesar di Amerika Selatan yang dikenal dengan Amazon, pantai, dan budaya yang beragam.',
                'image' => 'https://flagcdn.com/w640/br.png',
            ],
            [
                'id' => 19,
                'name' => 'Argentina',
                'tagline' => 'Negara Amerika Selatan dengan Pegunungan Andes, Pampas, budaya tango, dan lanskap Patagonia.',
                'image' => 'https://flagcdn.com/w640/ar.png',
            ],
            [
                'id' => 20,
                'name' => 'Mexico',
                'tagline' => 'Negara Amerika Utara dengan situs peradaban Maya dan Aztec, kota bersejarah, serta kuliner khas.',
                'image' => 'https://flagcdn.com/w640/mx.png',
            ],
            [
                'id' => 21,
                'name' => 'Peru',
                'tagline' => 'Negara Andes yang dikenal dengan warisan Inca, Machu Picchu, dan lanskap pegunungan.',
                'image' => 'https://flagcdn.com/w640/pe.png',
            ],
            [
                'id' => 22,
                'name' => 'India',
                'tagline' => 'Negara Asia Selatan dengan warisan sejarah, monumen, tradisi, dan keragaman budaya yang luas.',
                'image' => 'https://flagcdn.com/w640/in.png',
            ],
            [
                'id' => 23,
                'name' => 'Indonesia',
                'tagline' => 'Negara kepulauan di Asia Tenggara dengan ribuan pulau, gunung berapi, pantai, dan budaya beragam.',
                'image' => 'https://flagcdn.com/w640/id.png',
            ],
            [
                'id' => 24,
                'name' => 'Malaysia',
                'tagline' => 'Negara Asia Tenggara dengan kota modern, hutan tropis, pulau, dan masyarakat multikultural.',
                'image' => 'https://flagcdn.com/w640/my.png',
            ],
            [
                'id' => 25,
                'name' => 'Philippines',
                'tagline' => 'Negara kepulauan di Asia Tenggara yang memiliki pantai tropis, terumbu karang, dan budaya beragam.',
                'image' => 'https://flagcdn.com/w640/ph.png',
            ],
            [
                'id' => 26,
                'name' => 'Vietnam',
                'tagline' => 'Negara Asia Tenggara dengan kota bersejarah, bentang alam karst, sawah, dan kuliner khas.',
                'image' => 'https://flagcdn.com/w640/vn.png',
            ],
            [
                'id' => 27,
                'name' => 'Cambodia',
                'tagline' => 'Negara Asia Tenggara yang dikenal dengan kompleks candi Angkor dan warisan Khmer.',
                'image' => 'https://flagcdn.com/w640/kh.png',
            ],
            [
                'id' => 28,
                'name' => 'Laos',
                'tagline' => 'Negara Asia Tenggara tanpa pantai dengan pegunungan, Sungai Mekong, dan kota-kota bersejarah.',
                'image' => 'https://flagcdn.com/w640/la.png',
            ],
            [
                'id' => 29,
                'name' => 'Nepal',
                'tagline' => 'Negara Himalaya yang terkenal dengan Gunung Everest, jalur pendakian, dan warisan budaya.',
                'image' => 'https://flagcdn.com/w640/np.png',
            ],
            [
                'id' => 30,
                'name' => 'Sri Lanka',
                'tagline' => 'Negara pulau di Asia Selatan dengan perkebunan teh, situs kuno, dan pantai tropis.',
                'image' => 'https://flagcdn.com/w640/lk.png',
            ],
            [
                'id' => 31,
                'name' => 'Maldives',
                'tagline' => 'Negara kepulauan di Samudra Hindia yang dikenal dengan atol, laguna, dan resor pantai.',
                'image' => 'https://flagcdn.com/w640/mv.png',
            ],
            [
                'id' => 32,
                'name' => 'Qatar',
                'tagline' => 'Negara di Teluk Persia dengan Doha sebagai pusat budaya, bisnis, dan arsitektur modern.',
                'image' => 'https://flagcdn.com/w640/qa.png',
            ],
            [
                'id' => 33,
                'name' => 'Oman',
                'tagline' => 'Negara di Jazirah Arab dengan benteng bersejarah, pegunungan, gurun, dan garis pantai.',
                'image' => 'https://flagcdn.com/w640/om.png',
            ],
            [
                'id' => 34,
                'name' => 'Jordan',
                'tagline' => 'Negara Timur Tengah yang dikenal dengan Petra, Laut Mati, dan situs arkeologi kuno.',
                'image' => 'https://flagcdn.com/w640/jo.png',
            ],
            [
                'id' => 35,
                'name' => 'Greece',
                'tagline' => 'Negara Eropa Tenggara dengan pulau-pulau Aegea, situs Yunani kuno, dan warisan klasik.',
                'image' => 'https://flagcdn.com/w640/gr.png',
            ],
            [
                'id' => 36,
                'name' => 'Spain',
                'tagline' => 'Negara Eropa Selatan dengan arsitektur khas, kota seni, pantai Mediterania, dan tradisi lokal.',
                'image' => 'https://flagcdn.com/w640/es.png',
            ],
            [
                'id' => 37,
                'name' => 'Netherlands',
                'tagline' => 'Negara Eropa Barat yang dikenal dengan kanal, kincir angin, museum seni, dan sepeda.',
                'image' => 'https://flagcdn.com/w640/nl.png',
            ],
            [
                'id' => 38,
                'name' => 'Czechia',
                'tagline' => 'Negara Eropa Tengah dengan kota tua Praha, kastel, dan arsitektur bersejarah.',
                'image' => 'https://flagcdn.com/w640/cz.png',
            ],
            [
                'id' => 39,
                'name' => 'Austria',
                'tagline' => 'Negara Eropa Tengah dengan Pegunungan Alpen, istana kekaisaran, dan tradisi musik klasik.',
                'image' => 'https://flagcdn.com/w640/at.png',
            ],
            [
                'id' => 40,
                'name' => 'Hungary',
                'tagline' => 'Negara Eropa Tengah yang dikenal dengan Budapest, Sungai Danube, dan pemandian air panas.',
                'image' => 'https://flagcdn.com/w640/hu.png',
            ],
            [
                'id' => 41,
                'name' => 'Switzerland',
                'tagline' => 'Negara Eropa Tengah dengan Pegunungan Alpen, danau, desa pegunungan, dan kota bersejarah.',
                'image' => 'https://flagcdn.com/w640/ch.png',
            ],
            [
                'id' => 42,
                'name' => 'Portugal',
                'tagline' => 'Negara di Semenanjung Iberia dengan kota pesisir, arsitektur bersejarah, dan warisan maritim.',
                'image' => 'https://flagcdn.com/w640/pt.png',
            ],
            [
                'id' => 43,
                'name' => 'Iceland',
                'tagline' => 'Negara pulau Nordik dengan gunung berapi, geyser, gletser, dan fenomena aurora.',
                'image' => 'https://flagcdn.com/w640/is.png',
            ],
            [
                'id' => 44,
                'name' => 'Norway',
                'tagline' => 'Negara Nordik yang terkenal dengan fjord, pegunungan, dan lanskap alam pesisir.',
                'image' => 'https://flagcdn.com/w640/no.png',
            ],
            [
                'id' => 45,
                'name' => 'Sweden',
                'tagline' => 'Negara Nordik dengan kepulauan, hutan, kota desain, dan warisan budaya Skandinavia.',
                'image' => 'https://flagcdn.com/w640/se.png',
            ],
            [
                'id' => 46,
                'name' => 'Denmark',
                'tagline' => 'Negara Nordik dengan kota pelabuhan, desain modern, kastel, dan budaya bersepeda.',
                'image' => 'https://flagcdn.com/w640/dk.png',
            ],
            [
                'id' => 47,
                'name' => 'Finland',
                'tagline' => 'Negara Nordik yang dikenal dengan danau, hutan, sauna, dan fenomena cahaya utara.',
                'image' => 'https://flagcdn.com/w640/fi.png',
            ],
            [
                'id' => 48,
                'name' => 'Ireland',
                'tagline' => 'Negara di Eropa Barat dengan lanskap hijau, kastel, musik tradisional, dan kota bersejarah.',
                'image' => 'https://flagcdn.com/w640/ie.png',
            ],
            [
                'id' => 49,
                'name' => 'Canada',
                'tagline' => 'Negara Amerika Utara dengan danau, pegunungan, taman nasional, dan kota multikultural.',
                'image' => 'https://flagcdn.com/w640/ca.png',
            ],
            [
                'id' => 50,
                'name' => 'Cuba',
                'tagline' => 'Negara kepulauan Karibia dengan arsitektur kolonial, musik, dan pantai tropis.',
                'image' => 'https://flagcdn.com/w640/cu.png',
            ],
            [
                'id' => 51,
                'name' => 'Jamaica',
                'tagline' => 'Negara pulau Karibia yang dikenal dengan musik reggae, pegunungan, dan pantai tropis.',
                'image' => 'https://flagcdn.com/w640/jm.png',
            ],
            [
                'id' => 52,
                'name' => 'Bahamas',
                'tagline' => 'Negara kepulauan Karibia dengan pantai berpasir putih, perairan jernih, dan terumbu karang.',
                'image' => 'https://flagcdn.com/w640/bs.png',
            ],
            [
                'id' => 53,
                'name' => 'Ecuador',
                'tagline' => 'Negara Amerika Selatan yang mencakup Pegunungan Andes, Amazon, dan Kepulauan Galápagos.',
                'image' => 'https://flagcdn.com/w640/ec.png',
            ],
            [
                'id' => 54,
                'name' => 'Bolivia',
                'tagline' => 'Negara Amerika Selatan dengan dataran tinggi Andes, Salar de Uyuni, dan warisan budaya.',
                'image' => 'https://flagcdn.com/w640/bo.png',
            ],
            [
                'id' => 55,
                'name' => 'Chile',
                'tagline' => 'Negara memanjang di pesisir Pasifik Amerika Selatan dengan gurun Atacama dan Patagonia.',
                'image' => 'https://flagcdn.com/w640/cl.png',
            ],
            [
                'id' => 56,
                'name' => 'Uruguay',
                'tagline' => 'Negara Amerika Selatan dengan pantai Atlantik, kota kolonial, dan budaya gaucho.',
                'image' => 'https://flagcdn.com/w640/uy.png',
            ],
            [
                'id' => 57,
                'name' => 'Costa Rica',
                'tagline' => 'Negara Amerika Tengah yang dikenal dengan hutan hujan, gunung berapi, dan keanekaragaman hayati.',
                'image' => 'https://flagcdn.com/w640/cr.png',
            ],
            [
                'id' => 58,
                'name' => 'Panama',
                'tagline' => 'Negara Amerika Tengah yang menghubungkan dua benua dan terkenal dengan Terusan Panama.',
                'image' => 'https://flagcdn.com/w640/pa.png',
            ],
            [
                'id' => 59,
                'name' => 'Russia',
                'tagline' => 'Negara terbesar di dunia dengan kota bersejarah, hutan luas, dan bentang alam lintas benua.',
                'image' => 'https://flagcdn.com/w640/ru.png',
            ],
        ]);
    }
}
