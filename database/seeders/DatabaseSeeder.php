<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Author;
use App\Models\Song;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Users
        $admin = User::create([
            'name' => 'Admin Devotee',
            'email' => 'admin@vaishnavasongs.org',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_approved' => true,
        ]);

        $user = User::create([
            'name' => 'Bhakta Das',
            'email' => 'bhakta@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_approved' => true,
        ]);

        // 2. Create Authors
        $bhaktivinoda = Author::create([
            'name' => 'Srila Bhaktivinoda Thakura',
            'slug' => 'srila-bhaktivinoda-thakura',
            'lifespan' => '1838 – 1914',
            'description' => 'Magistrate, philosopher, and pioneer of the modern Gaudiya Vaishnava revival.',
            'biography' => 'Kedarnath Datta, later known as Srila Bhaktivinoda Thakura, was a pioneering spiritual leader, magistrate, and prolific composer. He wrote over a hundred books in Sanskrit, Bengali, and English. His songs express profound devotion, humility, and the teachings of Sri Chaitanya Mahaprabhu in accessible, poetic language.',
            'image_url' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=300&auto=format&fit=crop',
        ]);

        $narottama = Author::create([
            'name' => 'Srila Narottama Dasa Thakura',
            'slug' => 'srila-narottama-dasa-thakura',
            'lifespan' => '1531 – 1611',
            'description' => 'Siddha Vaishnava saint and composer of deep, emotional prayers of devotion.',
            'biography' => 'Srila Narottama Dasa Thakura was a major acharya of the Gaudiya Vaishnava line, famous for establishing the Raganuga Bhakti path. His songs, compiled in Prarthana and Prema-bhakti-candrika, are revered for their emotional intensity, simplicity, and philosophical depth.',
            'image_url' => 'https://images.unsplash.com/photo-1447069387593-a5de0862481e?q=80&w=300&auto=format&fit=crop',
        ]);

        $visvanatha = Author::create([
            'name' => 'Srila Visvanatha Cakravarti Thakura',
            'slug' => 'srila-visvanatha-cakravarti-thakura',
            'lifespan' => '1638 – 1708',
            'description' => 'Towering scholar and writer of the Sri Gurvastakam.',
            'biography' => 'A towering philosopher and commentator, Srila Visvanatha Cakravarti Thakura protected the Gaudiya sampradaya during times of theological dispute in Vrindavan. He is the author of numerous Sanskrit texts and commentaries on Srimad Bhagavatam and Bhagavad-gita.',
            'image_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=300&auto=format&fit=crop',
        ]);

        $prabhupada = Author::create([
            'name' => 'Srila Prabhupada',
            'slug' => 'srila-prabhupada',
            'lifespan' => '1896 – 1977',
            'description' => 'Founder-Acharya of ISKCON who carried kirtan and devotional songs globally.',
            'biography' => 'The Founder-Acharya of the International Society for Krishna Consciousness (ISKCON). He single-handedly carried the teachings of Sri Chaitanya Mahaprabhu outside of India, translating and commenting on the Bhagavad-gita, Srimad Bhagavatam, and Chaitanya Caritamrta.',
            'image_url' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?q=80&w=300&auto=format&fit=crop',
        ]);

        $traditional = Author::create([
            'name' => 'Traditional / Vedic Scriptures',
            'slug' => 'traditional',
            'lifespan' => 'Eternal',
            'description' => 'Ancient scriptural prayers and traditional congregational chants.',
            'biography' => 'Prayers originating from Vedic Puranas, Upanishads, or ancient compositions whose individual historical composers have merged into the tradition of congregational chanting.',
            'image_url' => 'https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?q=80&w=300&auto=format&fit=crop',
        ]);

        // 3. Create Songs
        // Song 1: Sri Gurvastakam
        Song::create([
            'title' => 'Sri Gurvastakam',
            'slug' => 'sri-gurvastakam',
            'author_id' => $visvanatha->id,
            'description' => 'Eight prayers glorifying the spiritual master, traditionally sung during early morning Mangala Arati.',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
            'youtube_url' => 'https://www.youtube.com/watch?v=F4L7f26n9wM',
            'lyrics_english' => "saṁsāra-dāvānala-līḍha-loka-\ntrāṇāya kāruṇya-ghanāghanatvam\nprāptasya kalyāṇa-guṇārṇavasya\nvande guroḥ śrī-caraṇāravindam (1)\n\nmahāprabhoḥ kīrtana-nṛtya-gīta-\nvāditra-mādyan-manaso rasena\nromāñca-campāśru-taraṅga-bhājo\nvande guroḥ śrī-caraṇāravindam (2)\n\nśrī-vigrahārādhana-nitya-nānā-\nśṛṅgāra-tan-mandira-mārjanādou\nyuktasya bhaktāṁś ca niyuñjato 'pi\nvande guroḥ śrī-caraṇāravindam (3)",
            'lyrics_telugu' => "సంసారదావానలలీఢలోక\nత్రాణాయ కారుణ్యఘనాఘనత్వమ్\nప్రాప్తస్య కల్యాణగుణార్ణవస్య\nవందే గురోః శ్రీచరణారవిందమ్ (1)\n\nమహాప్రభోః కీర్తననృత్యగీత\nవాదిత్రమాద్యన్మనసో రసేన\nరోమాంచకమ్పాశ్రుతరంగభాజో\nవందే గురోః శ్రీచరణారవిందమ్ (2)\n\nశ్రీవిగ్రహారాధననిత్యనానా\nశృంగారతన్మందిరమార్జనాదౌ\nయుక్తస్య భక్తాంశ్ చ నియుంజతోఽపి\nవందే గురోః శ్రీచరణారవిందమ్ (3)",
            'lyrics_translation' => "1) The spiritual master is receiving benediction from the ocean of mercy. Just as a cloud pours water on a forest fire to extinguish it, so the spiritual master delivers the materially afflicted world by extinguishing the blazing fire of material existence. I offer my respectful obeisances unto the lotus feet of such a spiritual master.\n\n2) Chanting the holy name, dancing in ecstasy, singing, and playing musical instruments, the spiritual master is always gladdened by the sankirtana movement of Lord Chaitanya Mahaprabhu. Because he is relishing the mellows of pure devotion within his mind, he sometimes feels bodily symptoms of hair standing on end, quivering, and tears flowing from his eyes.\n\n3) The spiritual master is always engaged in the temple worship of Sri Sri Radha and Krishna. He also associates the disciples in such worship. They dress the Deities, cleanse the temple, and perform other similar worship.",
        ]);

        // Song 2: Sri Damodarashtakam
        Song::create([
            'title' => 'Sri Damodarashtakam',
            'slug' => 'sri-damodarashtakam',
            'author_id' => $traditional->id,
            'description' => 'A beautiful prayer from the Padma Purana, sung during the month of Kartik.',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
            'youtube_url' => 'https://www.youtube.com/watch?v=1F_47Rk14zI',
            'lyrics_english' => "namāmīśvaraṁ sac-cid-ānanda-rūpaṁ\nlasat-kuṇḍalaṁ gokule bhrājamānam\nyaśodā-bhiyolūkhalād dhāvamānaṁ\nparāmṛṣṭam atyantato drutya gopyā (1)\n\nrudantaṁ muhur netra-yugmaṁ mṛjantaṁ\nkarāmbhoja-yugmena sātaṅka-netram\nmuhuḥ śvāsa-kampa-trirekhāṅka-kaṇṭha-\nsthita-graivaṁ dāmodaraṁ bhakti-baddham (2)",
            'lyrics_telugu' => "నమామీశ్వరం సచ్చిదానందరూపం\nలసత్కుండలం గోకులే భ్రాజమానమ్\nయశోదాభియోలూఖలాద్ధావమానం\nపరామృష్టమత్యంతతో దృత్య గోప్యా (1)\n\nరుదంతం ముహుర్నేత్రయుగ్మం మృజంతం\nకరామ్భోజయుగ్మేన సాతంకనేత్రమ్\nముహుః శ్వాసకమ్పత్రిరేఖాంకకంఠ\nస్థితగ్రైవం దామోదరం భక్తిబద్ధమ్ (2)",
            'lyrics_translation' => "1) To the Supreme Lord, whose form is the embodiment of eternal existence, knowledge, and bliss, whose shark-shaped earrings oscillate to and fro, who shines brilliantly in the divine realm of Gokula, who runs away from the grinding mortar in fear of Mother Yasoda, and is caught from behind—to that Supreme Lord, Sri Damodara, I offer my humble obeisances.\n\n2) Seeing the whipping stick in His mother's hand, He is crying and rubbing His eyes again and again with His two lotus hands. His eyes are filled with fear, and the pearl necklace around His neck shakes. To this Lord Damodara, who is bound by His mother's love, I offer my obeisances.",
        ]);

        // Song 3: Gaura Arati
        Song::create([
            'title' => 'Gaura Arati',
            'slug' => 'gaura-arati',
            'author_id' => $bhaktivinoda->id,
            'description' => 'The evening arati song glorifying the beautiful arati ceremony of Lord Chaitanya Mahaprabhu.',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
            'youtube_url' => 'https://www.youtube.com/watch?v=aG_4cR7qT1Q',
            'lyrics_english' => "kiba jaya jaya gorācānder āratiko śobhā\njāhnavī-taṭa-vane jaga-mana-lobhā (1)\n\ndakṣiṇe nityānanda vāme gadādhara\nnikaṭe advaita śrīnivāsa chatra-dhara (2)",
            'lyrics_telugu' => "కిబ జయ జయ గోరాచాందేర్ ఆరతి శోభా\nజాహ్నవీతటవనే జగమనలోభా (1)\n\nదక్షిణే నిత్యానంద వామే గదాధర\nనికటే అద్వైత శ్రీనివాస ఛత్రధర (2)",
            'lyrics_translation' => "1) All glories, all glories to the beautiful arati ceremony of Lord Caitanya (Gorachand)! This arati is taking place in a grove on the banks of the Ganges (Jahnavi) and is attracting the minds of all living entities.\n\n2) On Lord Caitanya's right side is Lord Nityananda, and on His left is Sri Gadadhara. Nearby stands Sri Advaita, and Sri Srinivas Thakura holds the umbrella.",
        ]);

        // Song 4: Sri Guru Vandana
        Song::create([
            'title' => 'Sri Guru Vandana',
            'slug' => 'sri-guru-vandana',
            'author_id' => $narottama->id,
            'description' => 'A prayer honoring the spiritual master, composed by Srila Narottama Dasa Thakura.',
            'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
            'youtube_url' => 'https://www.youtube.com/watch?v=sOryx4U6gM8',
            'lyrics_english' => "śrī-guru-caraṇa-padma, kevala-bhakati-sadma,\nvandoṅ mui sāvadhāna mate\nyāṅhāra prasāde bhāi, e bhava tariyā yāi,\nkṛṣṇa-prāpti haya yāhā haite (1)\n\nguru-mukha-padma-vākya, citte kariyā aikya,\nāra nā kariha mane āśā\nśrī-guru-caraṇe rati, ei se uttamā gati,\nye prasāde pūre sarva āśā (2)",
            'lyrics_telugu' => "శ్రీగురుచరణపద్మ కేవలభకతిసద్మ\nవందోఁ ముయి సావధానమతే\nయాఁహార ప్రసాదే భాయి ఏ భవ తరియా యాయి\nకృష్ణప్రాప్తి హయ యాహా హైతే (1)\n\nగురుముఖపద్మవాక్య చిత్తే కరియా ఐక్య\nఆర నా కరిహ మనే ఆశా\nశ్రీగురుచరణే రతి ఏయి సే ఉత్తమా గతి\nయే ప్రసాదే పూరే సర్వ ఆశా (2)",
            'lyrics_translation' => "1) The lotus feet of the spiritual master are the only abode of pure devotional service. I bow down to those lotus feet with great care and attention. By his grace, O brothers, one can cross over the ocean of material existence and obtain Krishna.\n\n2) Make the teachings from the lotus mouth of the spiritual master one with your heart, and do not desire anything else. Attachment to the lotus feet of the spiritual master is the ultimate goal.",
        ]);
    }
}
