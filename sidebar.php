
<?php
$halamanAktif = $halamanAktif ?? '';
?>
<aside class="sidebar">
    <nav class="menu">
        <a class="<?= $halamanAktif === 'kasir' ? 'active' : '' ?>" href="index.php">
            <span class="menu-icon">⌂</span> Kasir
        </a>
        <a class="<?= $halamanAktif === 'transaksi' ? 'active' : '' ?>" href="transaksi.php">
            <span class="menu-icon">▤</span> Transaksi
        </a>
        <a class="<?= $halamanAktif === 'stok' ? 'active' : '' ?>" href="stok.php">
            <span class="menu-icon">♧</span> Stok
        </a>
    </nav>

    <div class="dekorasi-bunga" aria-hidden="true">
        <svg viewBox="0 0 180 260" xmlns="http://www.w3.org/2000/svg">
            <g fill="none" stroke="#b9877e" stroke-width="1.4"
               stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 255 C35 205 50 170 75 135 C95 105 115 70 125 18"/>
                <path d="M43 202 C20 180 13 160 18 142 C42 151 54 173 43 202Z"/>
                <path d="M55 178 C79 170 91 151 88 132 C67 139 54 156 55 178Z"/>
                <path d="M72 147 C48 134 40 116 45 98 C67 109 77 128 72 147Z"/>
                <path d="M90 112 C113 106 127 88 127 71 C105 79 91 94 90 112Z"/>
                <path d="M107 77 C89 59 87 40 97 25 C113 43 118 60 107 77Z"/>
                <path d="M29 232 C51 230 66 218 72 201 C49 202 34 213 29 232Z"/>
                <path d="M80 132 C104 140 121 133 132 116 C110 111 93 117 80 132Z"/>
                <path d="M115 220 C114 200 126 186 142 185 C151 202 140 217 115 220Z"/>
                <path d="M115 220 C100 206 99 190 110 179 C127 192 129 207 115 220Z"/>
                <path d="M18 255 C46 247 66 249 84 260"/>
                <path d="M24 248 C50 242 72 247 89 257"/>
                <g transform="translate(88 217)">
                    <ellipse cx="0" cy="-20" rx="10" ry="17"/>
                    <ellipse cx="19" cy="-7" rx="10" ry="17" transform="rotate(65 19 -7)"/>
                    <ellipse cx="12" cy="14" rx="10" ry="17" transform="rotate(135 12 14)"/>
                    <ellipse cx="-12" cy="14" rx="10" ry="17" transform="rotate(-135 -12 14)"/>
                    <ellipse cx="-19" cy="-7" rx="10" ry="17" transform="rotate(-65 -19 -7)"/>
                    <circle r="8"/>
                </g>
                <g transform="translate(48 165) scale(.55)">
                    <ellipse cx="0" cy="-15" rx="8" ry="13"/>
                    <ellipse cx="14" cy="-4" rx="8" ry="13" transform="rotate(65 14 -4)"/>
                    <ellipse cx="9" cy="12" rx="8" ry="13" transform="rotate(135 9 12)"/>
                    <ellipse cx="-9" cy="12" rx="8" ry="13" transform="rotate(-135 -9 12)"/>
                    <ellipse cx="-14" cy="-4" rx="8" ry="13" transform="rotate(-65 -14 -4)"/>
                    <circle r="6"/>
                </g>
                <circle cx="22" cy="91" r="3"/>
                <circle cx="144" cy="160" r="2"/>
                <circle cx="35" cy="125" r="2"/>
            </g>
        </svg>
    </div>

    <div class="kasir-status">
        <span class="avatar">S</span>
        <span>Kasir<br><small>● Online</small></span>
    </div>
</aside>
