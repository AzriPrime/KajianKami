<svg class="serambi" viewBox="0 0 700 570" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <path id="portal" d="M45 572V302 Q45 290 54 284 C46 258 53 236 67 224 C64 198 81 174 104 166 C113 119 151 85 201 78 C255 70 308 88 350 54 C392 88 445 70 499 78 C549 85 587 119 596 166 C619 174 636 198 633 224 C647 236 654 258 646 284 Q655 290 655 302 V572"/>
        <clipPath id="opening"><use href="#portal"/></clipPath>
        <pattern id="inlay" width="36" height="36" patternUnits="userSpaceOnUse">
            <path d="M18 0 23 6H30V13L36 18 30 23V30H23L18 36 13 30H6V23L0 18 6 13V6H13Z M0 0 6 6 18 12 30 6 36 0 M0 36 6 30 18 24 30 30 36 36 M6 6 12 18 6 30 M30 6 24 18 30 30 M18 12 24 18 18 24 12 18Z" fill="none" stroke="currentColor" stroke-width=".9"/>
        </pattern>
        <g id="pier" fill="var(--forest)" stroke="currentColor" stroke-width="1.4">
            <path d="M18 334V549H45V334Z"/>
            <path d="M23 336H40V547H23Z" fill="url(#inlay)" stroke-width=".7"/>
            <path d="M5 307H58V316H5ZM9 316H54L46 330H17ZM13 330H50V336H13ZM12 547H51V554H12ZM7 554H56V562H7ZM2 562H61V571H2Z"/>
            <path d="M16 320H47M10 311H53M12 558H51" opacity=".65"/>
        </g>
        <g id="pendant" fill="none" stroke="currentColor" stroke-width="1.3">
            <path d="M0 -800V78M0 90V100M0 157V172"/>
            <path d="M0 77 4 83 0 89-4 83ZM0 99C-4 108-14 107-14 118H14C14 107 4 108 0 99ZM-14 118-11 150H11L14 118M-15 122H15M-13 146H13M-11 150 0 158 11 150M-6 122-5 146M6 122 5 146"/>
            <path d="M0 126Q1 133 5 134Q1 135 0 142Q-1 135-5 134Q-1 133 0 126M0 167 3 172 0 177-3 172Z" fill="currentColor" stroke="none"/>
        </g>
    </defs>
    <use href="#portal" transform="translate(350 -42) scale(1.11 1.06) translate(-350 0)" fill="none" stroke="currentColor" opacity=".5"/>
    <use href="#portal" transform="translate(350 -32) scale(1.085 1.04) translate(-350 0)" fill="url(#inlay)" stroke="currentColor" stroke-width="1.5"/>
    <use href="#portal" fill="var(--forest)" stroke="var(--forest)" stroke-width="12"/>
    <image href="/images/masjid.webp" x="42" y="54" width="658" height="518" preserveAspectRatio="xMidYMin slice" clip-path="url(#opening)"/>
    <use href="#portal" fill="none" stroke="var(--stone)" stroke-width="4"/>
    <use href="#pier"/>
    <use href="#pier" transform="translate(700) scale(-1 1)"/>
    <g opacity=".85">
        <use href="#pendant" transform="translate(49 0) scale(.81)"/>
        <use href="#pendant" transform="translate(99 0) scale(.49)"/>
        <use href="#pendant" transform="translate(651 0) scale(.81)"/>
        <use href="#pendant" transform="translate(601 0) scale(.49)"/>
    </g>
</svg>
