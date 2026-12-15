@props(['category'])
{{-- Drawn inside a 160 x 90 box, standing on y = 78. --}}
@switch($category->value)
    @case('produce')
        <ellipse cx="82" cy="79" rx="52" ry="4" fill="#000" opacity=".12"/>
        <path d="M62 34C56 22 48 18 42 18C44 26 49 33 58 38ZM66 33C66 20 70 13 76 10C79 19 76 28 70 36Z" fill="#3c8b3f"/>
        <path d="M54 37C62 30 76 34 77 43C76 56 66 70 57 79C50 70 44 52 54 37Z" fill="#f0802a"/>
        <path d="M69 34C77 36 78 43 76 49C73 61 65 71 57 79C66 64 70 48 69 34Z" fill="#d8641a"/>
        <path d="M52 47h10M51 57h8M66 60h6" stroke="#b64e10" stroke-width="2" stroke-linecap="round"/>
        <path d="M103 42C95 35 82 41 83 56C84 70 93 80 103 77C113 80 123 70 124 56C125 41 111 35 103 42Z" fill="#d63a26"/>
        <path d="M112 39C122 41 125 48 124 56C123 70 113 80 103 77C114 71 119 54 112 39Z" fill="#ad2716"/>
        <path d="M103 43C103 36 105 31 109 28" stroke="#5b3218" stroke-width="3" stroke-linecap="round" fill="none"/>
        <path d="M107 33C112 26 120 26 124 29C120 35 113 37 107 33Z" fill="#3c8b3f"/>
        <ellipse cx="91" cy="52" rx="3" ry="6" fill="#fff" opacity=".45" transform="rotate(14 91 52)"/>
        @break
    @case('bakery')
        <ellipse cx="80" cy="79" rx="54" ry="4" fill="#000" opacity=".12"/>
        <path d="M34 78V56C24 50 28 33 46 33H112C131 33 135 50 125 56V78Z" fill="#c97a2b"/>
        <path d="M112 33C131 33 135 50 125 56V78H110V56C120 50 121 38 104 33Z" fill="#a85f1c"/>
        <path d="M52 37L60 50M71 36L79 50M90 36L98 50" stroke="#f7cf8b" stroke-width="6" stroke-linecap="round"/>
        <path d="M42 62V72M54 64V70" stroke="#a85f1c" stroke-width="3" stroke-linecap="round"/>
        @break
    @case('meals')
        <ellipse cx="80" cy="79" rx="40" ry="4" fill="#000" opacity=".12"/>
        <path d="M66 22C61 16 71 13 66 6M82 20C77 14 87 11 82 4M98 22C93 16 103 13 98 6" stroke="#fff" stroke-width="3.500" stroke-linecap="round" fill="none"/>
        <path d="M44 46C46 28 64 26 80 27C98 26 114 30 116 46Z" fill="#fffaf0"/>
        <circle cx="68" cy="37" r="7" fill="#f5ad05"/><circle cx="68" cy="37" r="7" fill="none" stroke="#fff" stroke-width="3"/>
        <path d="M86 42C88 32 100 31 106 40Z" fill="#b4512a"/>
        <path d="M78 33l8-4M80 39l5 3" stroke="#3c8b3f" stroke-width="3.500" stroke-linecap="round"/>
        <path d="M36 45H124C124 63 111 74 97 78H63C49 74 36 63 36 45Z" fill="#421d4b"/>
        <path d="M104 45H124C124 63 111 74 97 78H82C96 72 104 60 104 45Z" fill="#311338"/>
        <path d="M45 54H96" stroke="#ffc42e" stroke-width="4" stroke-linecap="round"/>
        @break
    @case('pantry')
        <ellipse cx="82" cy="79" rx="46" ry="4" fill="#000" opacity=".12"/>
        <path d="M44 28H88V74C88 81 44 81 44 74Z" fill="#c9d2d6"/>
        <path d="M44 38H88V66C88 72 44 72 44 66Z" fill="#c5341d"/>
        <path d="M76 38H88V66C88 69 82 70 76 70.500Z" fill="#96230f"/>
        <ellipse cx="66" cy="28" rx="22" ry="6" fill="#eef2f3"/><ellipse cx="66" cy="28" rx="16" ry="3.500" fill="#b3bfc4"/>
        <ellipse cx="62" cy="54" rx="10" ry="8" fill="#fff0c2"/>
        <path d="M103 18H115V28C115 34 122 36 122 44V74C122 79 96 79 96 74V44C96 36 103 34 103 28Z" fill="#f5ad05"/>
        <path d="M114 33C116 36 122 38 122 44V74C122 77 117 78 112 78Z" fill="#cf8a00"/>
        <rect x="101" y="12" width="16" height="8" rx="2" fill="#421d4b"/>
        <path d="M96 48H122V64H96Z" fill="#fffaf0"/><path d="M101 56H116" stroke="#421d4b" stroke-width="3" stroke-linecap="round"/>
        @break
    @case('dairy')
        <ellipse cx="82" cy="79" rx="46" ry="4" fill="#000" opacity=".12"/>
        <path d="M46 34L54 18H80L88 34V78H46Z" fill="#fff"/>
        <path d="M80 18L88 34V78H76V34Z" fill="#d9dbe8"/>
        <path d="M54 12H80V20H54Z" fill="#4a63c4"/>
        <path d="M46 50C54 44 62 56 76 49V78H46Z" fill="#4a63c4"/><path d="M76 49C81 46 84 48 88 50V78H76Z" fill="#34499c"/>
        <path d="M104 46C113 46 119 58 119 66C119 74 112 79 104 79S89 74 89 66C89 58 95 46 104 46Z" fill="#f1c9a0"/>
        <path d="M110 49C116 53 119 60 119 66C119 74 112 79 104 79C114 72 115 59 110 49Z" fill="#d9a674"/>
        <path d="M124 56C131 56 135 64 135 70C135 76 130 79 124 79S113 76 113 70C113 64 117 56 124 56Z" fill="#fff4e4"/>
        @break
    @default
        <ellipse cx="80" cy="79" rx="42" ry="4" fill="#000" opacity=".12"/>
        <path d="M96 30C104 16 118 14 122 20C118 30 108 36 98 36Z" fill="#3c8b3f"/>
        <path d="M58 36C52 22 60 10 70 12C76 18 74 30 70 38Z" fill="#f5ad05"/>
        <circle cx="86" cy="30" r="12" fill="#c5341d"/>
        <path d="M46 34L52 38L58 34L64 38L70 34L76 38L82 34L88 38L94 34L100 38L106 34L112 38V78H46Z" fill="#c99a63"/>
        <path d="M112 38V78H98V36.500L100 38L106 34Z" fill="#a87a46"/>
        <path d="M72 66C64 60 61 57 61 53A5 5 0 0 1 72 51A5 5 0 0 1 83 53C83 57 80 60 72 66Z" fill="#421d4b"/>
@endswitch
