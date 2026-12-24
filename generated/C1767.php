<?php
namespace AstroPHP\Internal\Generated;
final class C1767 {
public static function f1767($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 16; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 4; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l4 = ($l1 + $l2) & 0xFFFFFFFF;
$t8 = $l3 + 12; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l2 = 0;
$l5 = $l1;
$l6 = 0;
$l7 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l9;
$l10 = $l11;
$l11 = $l6;
$l12 = $l2;
$l2 = $l7;
$l9 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = (int)(($l2 === $l4));
$l7 = ($l6) ? $l2 : $l9;
$l5 = ($l6) ? $l5 : $l9;
do {
do {
$t10 = ($l6 === 0);
if ($t10) { break 1; }
$l5 = $l5;
$l9 = $l7;
break 2;
} while (false);
do {
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l13 = __s8_32(ord($__astroPHP_M[$t11]));
$t12 = (__s32($l13) <= __s32(4294967295));
if ($t12) { break 1; }
$l5 = $l5;
$l9 = $l7;
$l7 = $l13 & 255;
break 2;
} while (false);
$t13 = $l7; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l14 = (ord($__astroPHP_M[$t13])) & 63;
$l15 = $l13 & 31;
do {
$t14 = ($l13 > 4294967263);
if ($t14) { break 1; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l5 = $l7;
$l9 = $l7;
$l7 = (($l15 << (6 & 31)) & 0xFFFFFFFF) | $l14;
break 2;
} while (false);
$t15 = $l7 + 1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l14 = (($l14 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t15])) & 63);
do {
$t16 = ($l13 >= 4294967280);
if ($t16) { break 1; }
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l5 = $l7;
$l9 = $l7;
$l7 = $l14 | (($l15 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = ($l7 + 3) & 0xFFFFFFFF;
$l5 = $l9;
$l9 = $l9;
$t17 = $l7 + 2; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l7 = ((($l14 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t17])) & 63)) | ((($l15 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
$l14 = $l7;
$l7 = $l9;
$l13 = $l5;
do {
do {
$t18 = ($l6 === 0);
if ($t18) { break 1; }
$l5 = $l12;
$l9 = $l11;
$l12 = 4294967295;
break 2;
} while (false);
$l6 = ((($l11 - $l2) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF;
$l5 = $l6;
$l9 = $l6;
$l12 = $l14;
$l6 = $l11;
} while (false);
$l6 = $l6;
$l11 = $l9;
$l14 = $l5;
do {
do {
$l5 = $l12;
$t19 = ($l5 !== 4294967295);
if ($t19) { break 1; }
$l9 = $l10;
$l12 = $l8;
$l8 = 2;
break 2;
} while (false);
$l2 = ($l7 - $l2) & 0xFFFFFFFF;
do {
$t20 = ((($l5 + 4294967287) & 0xFFFFFFFF) < 5);
if ($t20) { break 1; }
$t21 = ($l5 === 32);
if ($t21) { break 1; }
do {
$t22 = ($l5 < 133);
if ($t22) { break 1; }
do {
do {
do {
do {
do {
$l9 = $l5 >> (8 & 31);
$t23 = ($l9 + 4294967274) & 0xFFFFFFFF;
if ($t23 === 0) { break 1; } elseif ($t23 === 1) { break 6; } elseif ($t23 === 2) { break 6; } elseif ($t23 === 3) { break 6; } elseif ($t23 === 4) { break 6; } elseif ($t23 === 5) { break 6; } elseif ($t23 === 6) { break 6; } elseif ($t23 === 7) { break 6; } elseif ($t23 === 8) { break 6; } elseif ($t23 === 9) { break 6; } elseif ($t23 === 10) { break 4; } elseif ($t23 === 11) { break 6; } elseif ($t23 === 12) { break 6; } elseif ($t23 === 13) { break 6; } elseif ($t23 === 14) { break 6; } elseif ($t23 === 15) { break 6; } elseif ($t23 === 16) { break 6; } elseif ($t23 === 17) { break 6; } elseif ($t23 === 18) { break 6; } elseif ($t23 === 19) { break 6; } elseif ($t23 === 20) { break 6; } elseif ($t23 === 21) { break 6; } elseif ($t23 === 22) { break 6; } elseif ($t23 === 23) { break 6; } elseif ($t23 === 24) { break 6; } elseif ($t23 === 25) { break 6; } elseif ($t23 === 26) { break 2; } else { break 3; }
} while (false);
$l5 = (int)(($l5 === 5760));
break 4;
} while (false);
$l5 = (int)(($l5 === 12288));
break 3;
} while (false);
$t24 = $l9;
if ($t24) { break 3; }
$t25 = ($l5 & 255) + 1151721; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l5 = ord($__astroPHP_M[$t25]);
break 2;
} while (false);
$t26 = ($l5 & 255) + 1151721; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l5 = ((ord($__astroPHP_M[$t26])) & 2) >> (1 & 31);
} while (false);
$t27 = $l5 & 1;
if ($t27) { break 2; }
} while (false);
$l9 = $l6;
$l12 = ($l6 + $l2) & 0xFFFFFFFF;
$l8 = 1;
break 2;
} while (false);
$l9 = $l6;
$l12 = ($l6 + $l2) & 0xFFFFFFFF;
$l8 = 0;
} while (false);
$l2 = $l14;
$l5 = $l13;
$l6 = $l11;
$l7 = $l7;
$l10 = $l9;
$l11 = $l10;
$l15 = $l12;
$l9 = $l15;
$l12 = $l8;
$t28 = ($l12 === 0);
if ($t28) { continue 1; }
break;
}
do {
do {
do {
$t29 = ($l12 + 4294967295) & 0xFFFFFFFF;
if ($t29 === 0) { break 2; } elseif ($t29 === 1) { break 1; } else { break 2; }
} while (false);
$l7 = 0;
break 2;
} while (false);
$l2 = $l10;
$l6 = $l15;
$l7 = 1;
} while (false);
$t30 = $l3 + 16; $t31 = $l14; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 8; $t33 = $l13; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C1768::f1768(($l3 + 20) & 0xFFFFFFFF, $l3);
$t34 = $l3 + 28; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l6;
$l6 = $l7;
$t36 = $l3 + 20; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = ($l6) ? $l2 : 0;
$t37 = $l0 + 4; $t38 = (((unpack('V', $__astroPHP_M, $t36)[1]) ? (unpack('V', $__astroPHP_M, $t34)[1]) : (($l6) ? $t35 : 0)) - $l2) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0; $t40 = ($l1 + $l2) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
