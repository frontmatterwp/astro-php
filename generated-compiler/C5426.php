<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5426 {
public static function f5426($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l0 + 108; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 320; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$l6 = 84;
$t2 = $l0 + 104; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = C5723::f5723(($l0 + 216) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t2)[1]);
$l7 = $t3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = $l1 & 255;
if ($t4 === 0) { break 21; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 1; } elseif ($t4 === 3) { break 1; } elseif ($t4 === 4) { break 1; } elseif ($t4 === 5) { break 2; } elseif ($t4 === 6) { break 3; } elseif ($t4 === 7) { break 2; } elseif ($t4 === 8) { break 3; } elseif ($t4 === 9) { break 3; } elseif ($t4 === 10) { break 4; } elseif ($t4 === 11) { break 5; } elseif ($t4 === 12) { break 3; } elseif ($t4 === 13) { break 3; } elseif ($t4 === 14) { break 4; } elseif ($t4 === 15) { break 4; } elseif ($t4 === 16) { break 6; } elseif ($t4 === 17) { break 6; } elseif ($t4 === 18) { break 7; } elseif ($t4 === 19) { break 8; } elseif ($t4 === 20) { break 8; } elseif ($t4 === 21) { break 8; } elseif ($t4 === 22) { break 3; } elseif ($t4 === 23) { break 4; } elseif ($t4 === 24) { break 3; } elseif ($t4 === 25) { break 9; } elseif ($t4 === 26) { break 3; } elseif ($t4 === 27) { break 10; } elseif ($t4 === 28) { break 10; } elseif ($t4 === 29) { break 8; } elseif ($t4 === 30) { break 3; } elseif ($t4 === 31) { break 11; } elseif ($t4 === 32) { break 3; } elseif ($t4 === 33) { break 3; } elseif ($t4 === 34) { break 2; } elseif ($t4 === 35) { break 8; } elseif ($t4 === 36) { break 8; } elseif ($t4 === 37) { break 8; } elseif ($t4 === 38) { break 12; } elseif ($t4 === 39) { break 8; } elseif ($t4 === 40) { break 3; } elseif ($t4 === 41) { break 3; } elseif ($t4 === 42) { break 10; } elseif ($t4 === 43) { break 2; } elseif ($t4 === 44) { break 8; } elseif ($t4 === 45) { break 9; } elseif ($t4 === 46) { break 3; } elseif ($t4 === 47) { break 3; } elseif ($t4 === 48) { break 4; } elseif ($t4 === 49) { break 9; } elseif ($t4 === 50) { break 9; } elseif ($t4 === 51) { break 9; } elseif ($t4 === 52) { break 9; } elseif ($t4 === 53) { break 8; } elseif ($t4 === 54) { break 3; } elseif ($t4 === 55) { break 9; } elseif ($t4 === 56) { break 9; } elseif ($t4 === 57) { break 4; } elseif ($t4 === 58) { break 8; } elseif ($t4 === 59) { break 1; } elseif ($t4 === 60) { break 6; } elseif ($t4 === 61) { break 1; } elseif ($t4 === 62) { break 2; } elseif ($t4 === 63) { break 3; } elseif ($t4 === 64) { break 10; } elseif ($t4 === 65) { break 3; } elseif ($t4 === 66) { break 10; } elseif ($t4 === 67) { break 8; } elseif ($t4 === 68) { break 7; } elseif ($t4 === 69) { break 10; } elseif ($t4 === 70) { break 4; } elseif ($t4 === 71) { break 12; } elseif ($t4 === 72) { break 4; } elseif ($t4 === 73) { break 3; } elseif ($t4 === 74) { break 8; } elseif ($t4 === 75) { break 13; } elseif ($t4 === 76) { break 3; } elseif ($t4 === 77) { break 6; } elseif ($t4 === 78) { break 11; } elseif ($t4 === 79) { break 1; } elseif ($t4 === 80) { break 3; } elseif ($t4 === 81) { break 11; } elseif ($t4 === 82) { break 3; } elseif ($t4 === 83) { break 14; } elseif ($t4 === 84) { break 15; } elseif ($t4 === 85) { break 6; } elseif ($t4 === 86) { break 6; } elseif ($t4 === 87) { break 3; } elseif ($t4 === 88) { break 16; } elseif ($t4 === 89) { break 17; } elseif ($t4 === 90) { break 8; } elseif ($t4 === 91) { break 18; } elseif ($t4 === 92) { break 18; } elseif ($t4 === 93) { break 12; } elseif ($t4 === 94) { break 2; } elseif ($t4 === 95) { break 2; } elseif ($t4 === 96) { break 3; } elseif ($t4 === 97) { break 3; } elseif ($t4 === 98) { break 3; } elseif ($t4 === 99) { break 9; } elseif ($t4 === 100) { break 9; } elseif ($t4 === 101) { break 6; } elseif ($t4 === 102) { break 8; } elseif ($t4 === 103) { break 12; } elseif ($t4 === 104) { break 2; } elseif ($t4 === 105) { break 2; } elseif ($t4 === 106) { break 12; } elseif ($t4 === 107) { break 6; } elseif ($t4 === 108) { break 3; } elseif ($t4 === 109) { break 2; } elseif ($t4 === 110) { break 3; } elseif ($t4 === 111) { break 8; } elseif ($t4 === 112) { break 8; } elseif ($t4 === 113) { break 8; } elseif ($t4 === 114) { break 3; } elseif ($t4 === 115) { break 1; } elseif ($t4 === 116) { break 17; } elseif ($t4 === 117) { break 3; } elseif ($t4 === 118) { break 3; } elseif ($t4 === 119) { break 8; } elseif ($t4 === 120) { break 8; } elseif ($t4 === 121) { break 4; } elseif ($t4 === 122) { break 3; } elseif ($t4 === 123) { break 3; } elseif ($t4 === 124) { break 8; } elseif ($t4 === 125) { break 8; } elseif ($t4 === 126) { break 8; } elseif ($t4 === 127) { break 3; } elseif ($t4 === 128) { break 3; } elseif ($t4 === 129) { break 4; } elseif ($t4 === 130) { break 8; } elseif ($t4 === 131) { break 8; } elseif ($t4 === 132) { break 2; } elseif ($t4 === 133) { break 2; } elseif ($t4 === 134) { break 2; } elseif ($t4 === 135) { break 2; } elseif ($t4 === 136) { break 2; } elseif ($t4 === 137) { break 2; } elseif ($t4 === 138) { break 2; } elseif ($t4 === 139) { break 2; } elseif ($t4 === 140) { break 2; } elseif ($t4 === 141) { break 2; } elseif ($t4 === 142) { break 2; } elseif ($t4 === 143) { break 2; } elseif ($t4 === 144) { break 2; } elseif ($t4 === 145) { break 2; } elseif ($t4 === 146) { break 1; } elseif ($t4 === 147) { break 4; } elseif ($t4 === 148) { break 3; } elseif ($t4 === 149) { break 19; } elseif ($t4 === 150) { break 3; } elseif ($t4 === 151) { break 12; } elseif ($t4 === 152) { break 1; } elseif ($t4 === 153) { break 14; } elseif ($t4 === 154) { break 3; } elseif ($t4 === 155) { break 1; } elseif ($t4 === 156) { break 10; } elseif ($t4 === 157) { break 3; } elseif ($t4 === 158) { break 9; } elseif ($t4 === 159) { break 1; } elseif ($t4 === 160) { break 1; } elseif ($t4 === 161) { break 1; } elseif ($t4 === 162) { break 10; } elseif ($t4 === 163) { break 19; } elseif ($t4 === 164) { break 14; } elseif ($t4 === 165) { break 4; } elseif ($t4 === 166) { break 3; } elseif ($t4 === 167) { break 20; } elseif ($t4 === 168) { break 1; } elseif ($t4 === 169) { break 7; } elseif ($t4 === 170) { break 4; } elseif ($t4 === 171) { break 3; } elseif ($t4 === 172) { break 1; } elseif ($t4 === 173) { break 14; } elseif ($t4 === 174) { break 4; } elseif ($t4 === 175) { break 3; } elseif ($t4 === 176) { break 3; } elseif ($t4 === 177) { break 3; } elseif ($t4 === 178) { break 11; } elseif ($t4 === 179) { break 4; } elseif ($t4 === 180) { break 8; } elseif ($t4 === 181) { break 8; } elseif ($t4 === 182) { break 8; } elseif ($t4 === 183) { break 9; } elseif ($t4 === 184) { break 1; } elseif ($t4 === 185) { break 8; } elseif ($t4 === 186) { break 8; } elseif ($t4 === 187) { break 2; } elseif ($t4 === 188) { break 22; } elseif ($t4 === 189) { break 22; } elseif ($t4 === 190) { break 22; } elseif ($t4 === 191) { break 22; } elseif ($t4 === 192) { break 22; } else { break 21; }
} while (false);
$l6 = 20;
break 20;
} while (false);
$l6 = 8;
break 19;
} while (false);
$l6 = 24;
break 18;
} while (false);
$l6 = 40;
break 17;
} while (false);
$l6 = 64;
break 16;
} while (false);
$l6 = 36;
break 15;
} while (false);
$l6 = 56;
break 14;
} while (false);
$l6 = 16;
break 13;
} while (false);
$l6 = 32;
break 12;
} while (false);
$l6 = 28;
break 11;
} while (false);
$l6 = 44;
break 10;
} while (false);
$l6 = 48;
break 9;
} while (false);
$l6 = 88;
break 8;
} while (false);
$l6 = 60;
break 7;
} while (false);
$l6 = 72;
break 6;
} while (false);
$l6 = 76;
break 5;
} while (false);
$l6 = 68;
break 4;
} while (false);
$l6 = 80;
break 3;
} while (false);
$l6 = 52;
break 2;
} while (false);
$l6 = 12;
} while (false);
$t5 = (($l2 + $l6) & 0xFFFFFFFF); $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} while (false);
$t7 = $l3 + 12; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 8; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 4; $t12 = $l1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
C5724::f5724(($l0 + 204) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
C5725::f5725(($l0 + 228) & 0xFFFFFFFF, $l5);
$t13 = $l0 + 104; $t14 = $l7; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
