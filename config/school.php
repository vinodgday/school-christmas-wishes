<?php
declare(strict_types=1);

/**
 * School Christmas Wishes — Central Configuration
 * ---------------------------------------------------------------------------
 * To customise this Christmas greeting experience for another school, simply
 * update the values in the $school array below and drop your logo, photos,
 * and music file into /assets/. No template code needs to be edited.
 */

$school = [
    'name'         => 'Mount Carmel School',
    'subtitle'     => 'Kadaganchi, Kalaburagi',
    'location'     => 'Carmel Giri, Kadaganchi, Kalaburagi, Karnataka',
    'website'      => 'https://mountcarmelkalaburagi.com/',
    'logo'         => 'assets/images/school/logo.png',
    'logoFallback' => 'assets/images/school/school-crest-fallback.svg',
    'year'         => 2026,
    'newYear'      => 2027,

    'pageTitle'    => 'Merry Christmas & Happy New Year! | Mount Carmel School, Kalaburagi',
    'metaDesc'     => 'Warm Christmas Wishes & Happy New Year greetings from Mount Carmel School, Kadaganchi, Kalaburagi to our beloved teachers, students, parents and staff.',

    'eyebrow'      => "Season's Greetings",
    'headline'     => 'Merry Christmas & Happy New Year!',
    'subheadline'  => 'May the quiet wonder of Christmas illuminate every home in our Mount Carmel family.',

    'greetingCard' => [
        'badge'   => 'A Warm School Blessing',
        'message' => 'May this Christmas bring joy, peace, happiness and countless beautiful memories. Wishing all our beloved teachers, students, parents and staff a wonderful Christmas filled with love, laughter and togetherness.',
        'signOff' => 'With prayers, gratitude & festive cheer — Management, Principal & Staff, Mount Carmel School',
    ],

    'community' => [
        [
            'role'  => 'Beloved Teachers',
            'icon'  => 'star',
            'accent'=> 'red',
            'wish'  => 'Thank you for guiding young minds with patience, wisdom, and endless grace throughout the year.',
        ],
        [
            'role'  => 'Dear Students',
            'icon'  => 'sparkle',
            'accent'=> 'green',
            'wish'  => 'May your holidays sparkle with wonder, joyful laughter, curiosity, and dreams that shine bright.',
        ],
        [
            'role'  => 'Cherished Parents',
            'icon'  => 'heart',
            'accent'=> 'white',
            'wish'  => 'We are deeply grateful for your trust, warmth, and partnership in nurturing every child.',
        ],
        [
            'role'  => 'Dedicated Staff',
            'icon'  => 'tree',
            'accent'=> 'red',
            'wish'  => 'Your care, kindness, and tireless spirit make our Carmel campus feel like a second home.',
        ],
    ],

    'gifts' => [
        [
            'id'       => 'gift-peace',
            'theme'    => 'red',
            'recipient'=> 'For Teachers',
            'badge'    => 'Gift of Gratitude',
            'title'    => 'Peace & Joyful Rest',
            'message'  => 'May this festive break reward your devotion with deep serenity, cherished family moments, and renewed inspiration.',
            'blessing' => 'Blessed Christmas',
        ],
        [
            'id'       => 'gift-wonder',
            'theme'    => 'green',
            'recipient'=> 'For Students',
            'badge'    => 'Gift of Wonder',
            'title'    => 'Bright Stars & Big Dreams',
            'message'  => 'Carry the magic of Christmas into every classroom and playground — keep shining, learning, and spreading kindness.',
            'blessing' => 'Stay Magical',
        ],
        [
            'id'       => 'gift-harmony',
            'theme'    => 'white',
            'recipient'=> 'For Parents',
            'badge'    => 'Gift of Togetherness',
            'title'    => 'Warmth Around Every Table',
            'message'  => 'Wishing every Mount Carmel household an abundance of love, good health, and joyful memories this holiday season.',
            'blessing' => 'Family & Love',
        ],
        [
            'id'       => 'gift-hope',
            'theme'    => 'black',
            'recipient'=> 'For Staff & Alumni',
            'badge'    => 'Gift of Hope',
            'title'    => 'A Radiant New Year 2027',
            'message'  => 'May the coming year open doors of grace, good fortune, and shared celebration across our entire school community.',
            'blessing' => 'Happy New Year 2027',
        ],
    ],

    'gallery' => [
        [
            'src'      => 'assets/images/school/drone-view.jpg',
            'fallback' => 'https://mountcarmelkalaburagi.com/gallery/uploads/images/DRONE%20VIEW.png',
            'title'    => 'Mount Carmel Campus From Above',
            'caption'  => 'Our serene Carmel Giri campus standing proud under open skies — home to learning, values, and lifelong friendships.',
            'featured' => true,
        ],
        [
            'src'      => 'assets/images/school/memory-1.jpg',
            'fallback' => 'https://mountcarmelkalaburagi.com/gallery/uploads/images/WhatsApp%20Image%202023-12-14%20at%2011.03.52.jpeg',
            'title'    => 'Moments of Joy & Togetherness',
            'caption'  => 'Celebrating school spirit, shared smiles, and the vibrant camaraderie of our Mount Carmel community.',
            'featured' => false,
        ],
        [
            'src'      => 'assets/images/school/memory-2.jpg',
            'fallback' => 'https://mountcarmelkalaburagi.com/gallery/uploads/images/WhatsApp%20Image%202023-12-14%20at%2010.52.32%20(1).jpeg',
            'title'    => 'Festive Celebrations on Campus',
            'caption'  => 'Heartwarming gatherings where teachers, students, and families create memories that last a lifetime.',
            'featured' => false,
        ],
        [
            'src'      => 'assets/images/school/memory-4.jpg',
            'fallback' => 'https://mountcarmelkalaburagi.com/gallery/uploads/images/WhatsApp%20Image%202023-12-14%20at%2011.18.04.jpeg',
            'title'    => 'Bright Futures & Creative Spirit',
            'caption'  => 'Every child bringing enthusiasm, curiosity, and warmth into the heart of our campus.',
            'featured' => false,
        ],
        [
            'src'      => 'assets/images/school/memory-5.jpg',
            'fallback' => 'https://mountcarmelkalaburagi.com/gallery/uploads/images/WhatsApp%20Image%202023-12-14%20at%2011.18.06.jpeg',
            'title'    => 'Harmony, Care & Community',
            'caption'  => 'Bound together in gratitude and festive cheer as we welcome a bright new year ahead.',
            'featured' => false,
        ],
    ],

    'music' => [
        'src'    => 'assets/audio/christmas-wishes-melody.mp3',
        'title'  => 'Christmas Carol Medley',
        'credit' => 'Public Domain Traditional Arrangement (We Wish You a Merry Christmas & Silent Night)',
    ],

    'finalWishes' => [
        'eyebrow'   => 'Until We Meet Again in the New Term',
        'heading'   => 'Wishing You a Magical Christmas & a Blessed 2027',
        'message'   => 'As snowy stars twinkle above and carols fill the air, may peace dwell in every heart and joy echo in every home connected to Mount Carmel School.',
        'shareTitle'=> 'Merry Christmas & Happy New Year | Mount Carmel School, Kalaburagi',
        'shareText' => 'Warm Christmas Wishes & Happy New Year greetings from Mount Carmel School, Kadaganchi, Kalaburagi! Open our festive card:',
    ],
];

/**
 * Safely escape HTML strings in PHP templates.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Resolve relative asset path cleanly for subdirectories or root hosting.
 */
function asset(string $path): string
{
    return ltrim($path, '/');
}
